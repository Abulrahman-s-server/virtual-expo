<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyRequest;
use App\Models\School;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Services\ActivityLogger;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ApplyController extends Controller
{
    public function store(ApplyRequest $request, School $school): JsonResponse
    {
        if (! $school->isVisible()) {
            abort(404);
        }

        if (! SiteSetting::get('allow_applications', true)) {
            return response()->json([
                'message' => __('Applications are currently closed.'),
            ], 403);
        }

        $teacher = $request->user()->teacher;
        abort_unless($teacher, 403);

        // One at a time per teacher: a double tap, or two open tabs, would
        // otherwise each replace the CV the other one is still storing.
        try {
            return Cache::lock("apply:{$teacher->id}", 60)
                ->block(15, fn () => $this->send($request, $school, $teacher));
        } catch (LockTimeoutException) {
            return response()->json([
                'message' => __('Something went wrong. Please try again.'),
            ], 503);
        }
    }

    private function send(ApplyRequest $request, School $school, Teacher $teacher): JsonResponse
    {
        $data = $request->validated();

        $existing = $school->applications()->where('teacher_id', $teacher->id)->first();
        $previousCv = $existing?->cv_path;

        $file = $request->file('cv');
        $lastCv = $file ? null : $teacher->lastCv();

        if (! $file && ! $lastCv) {
            throw ValidationException::withMessages(['cv' => __('Please choose your CV file first.')]);
        }

        $extension = $file ? $file->extension() : pathinfo($lastCv->cv_path, PATHINFO_EXTENSION);
        $path = "cvs/{$school->id}/".Str::uuid()->toString().'.'.$extension;

        // Each school keeps its own copy, so deleting one never affects another.
        $stored = $file
            ? $file->storeAs(dirname($path), basename($path), 'local')
            : Storage::disk('local')->copy($lastCv->cv_path, $path);

        abort_unless($stored, 500, __('Something went wrong. Please try again.'));

        // Safe against a double submit: if a parallel request has just created
        // the row, this updates it instead of tripping the unique index.
        $application = $school->applications()->updateOrCreate(['teacher_id' => $teacher->id], [
            'applicant_name' => $request->user()->name,
            'applicant_email' => $request->user()->email,
            'applicant_phone' => $teacher->phone,
            'message' => $data['message'] ?? null,
            'cv_path' => $path,
            'cv_original_name' => $file ? $file->getClientOriginalName() : $lastCv->cv_original_name,
            'viewed_at' => null,
        ]);

        // Only once the new CV is on record is the old one disposable.
        if ($previousCv) {
            Storage::disk('local')->delete($previousCv);
        }

        ActivityLogger::log(
            $existing ? 'application.updated' : 'application.submitted',
            ($existing ? 'Updated application from ' : 'New application from ')."{$application->applicant_name} for {$school->name}",
            $school,
            ['application_id' => $application->id],
            route('admin.applications.index', ['school' => $school->id])
        );

        return response()->json([
            'message' => $existing
                ? __('Your application has been updated successfully.')
                : __('Your application has been submitted successfully.'),
            'cv_name' => $application->cv_original_name,
        ]);
    }
}
