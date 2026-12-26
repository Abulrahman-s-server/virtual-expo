<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyRequest;
use App\Models\School;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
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

        $data = $request->validated();
        $teacher = $request->user()->teacher;

        abort_unless($teacher, 403);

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
