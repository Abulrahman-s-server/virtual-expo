<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoothSettingsRequest;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Support\WebImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BoothSettingsController extends Controller
{
    private const KEYS = [
        'booth_template_path', 'booth_logo_x',
        'booth_logo_y', 'booth_logo_width', 'booth_logo_max_height',
        'booth_name_curve', 'booth_name_x', 'booth_name_y',
        'booth_grid_columns', 'booth_grid_gap',
    ];

    public function edit(): View
    {
        return view('admin.booth-settings', [
            'settings' => SiteSetting::getMany(self::KEYS),
        ]);
    }

    public function update(BoothSettingsRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('booth_template');

        $replaced = []; // deleted only once the new pictures are in place

        if ($request->hasFile('booth_template')) {
            $replaced[] = SiteSetting::get('booth_template_path');
            $data['booth_template_path'] = WebImage::store($request->file('booth_template'), 'site');
        }

        SiteSetting::setMany($data);
        WebImage::delete($replaced);

        ActivityLogger::log('admin.booth_settings_updated', 'Admin updated booth template settings');

        return back()->with('status', 'Booth settings updated.');
    }
}
