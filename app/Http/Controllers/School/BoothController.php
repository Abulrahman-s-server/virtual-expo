<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\UpdateBoothRequest;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Support\WebImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoothController extends Controller
{
    public function edit(Request $request): View
    {
        return view('school.booth', [
            'school' => $request->user()->school,
            'boothSettings' => SiteSetting::boothSettings(),
        ]);
    }

    public function update(UpdateBoothRequest $request): RedirectResponse
    {
        $school = $request->user()->school;
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = WebImage::store($request->file('logo'), 'logos');
        }

        $oldLogo = isset($data['logo_path']) ? $school->logo_path : null;
        $school->update($data);
        WebImage::delete($oldLogo);

        ActivityLogger::log(
            'school.profile_updated',
            "{$school->name} updated their booth profile",
            $school,
            [],
            route('admin.schools.show', $school)
        );

        if ($request->hasFile('logo')) {
            ActivityLogger::log('school.logo_changed', "{$school->name} changed their logo", $school);
        }

        return redirect()->route('school.dashboard')->with('status', 'Your booth is saved.');
    }

    public function publish(Request $request): RedirectResponse
    {
        $school = $request->user()->school;

        if ($reason = $school->publishBlockedReason()) {
            return redirect()->route('school.dashboard')->withErrors(['publish' => $reason]);
        }

        $school->update([
            'is_published' => true,
            'approved_at' => $school->approved_at ?? now(),
        ]);

        ActivityLogger::log(
            'school.published',
            "{$school->name} published their booth",
            $school,
            [],
            route('admin.schools.show', $school)
        );

        return redirect()->route('school.dashboard')->with('status', 'Your booth is now published.');
    }

    public function unpublish(Request $request): RedirectResponse
    {
        $school = $request->user()->school;
        $school->update(['is_published' => false]);

        ActivityLogger::log('school.unpublished', "{$school->name} unpublished their booth", $school);

        return redirect()->route('school.dashboard')->with('status', 'Your booth has been unpublished.');
    }
}
