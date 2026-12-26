<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $school = $request->user()->school;

        return view('school.dashboard', [
            'school' => $school,
            'boothSettings' => SiteSetting::boothSettings(),
            'applicationsCount' => $school->applications()->count(),
            'applications' => $school->applications()->latest()->take(5)->get(),
        ]);
    }
}
