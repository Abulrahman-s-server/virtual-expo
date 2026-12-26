<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        return view('school.applications.index', [
            'applications' => $request->user()->school->applications()->latest()->paginate(15),
        ]);
    }

    public function downloadCv(Application $application): StreamedResponse
    {
        $this->authorize('view', $application);

        abort_unless(Storage::disk('local')->exists($application->cv_path), 404);

        $application->markViewed();

        return Storage::disk('local')->download($application->cv_path, $application->cv_original_name);
    }
}
