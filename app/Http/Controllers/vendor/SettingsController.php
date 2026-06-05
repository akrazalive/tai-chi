<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Settings::first();
        if (!$settings) {
            $settings = Settings::create([
                'site_name' => 'Indulge Pass',
                'site_email' => 'info@indulgepass.com',
                'support_email' => 'support@indulgepass.com',
            ]);
        }
        $page_heading = 'General Settings';
        return view('vendor.settings.index', compact('settings', 'page_heading'));
    }

    public function store(Request $request)
    {
        $settings = Settings::first();
        if (!$settings) {
            $settings = new Settings();
        }

        $data = $request->except(['_token', 'logo', 'favicon']);

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk(config('global.upload_bucket'))->delete('settings/' . $settings->logo);
            }
            $logo = $request->file('logo');
            $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('settings', $logoName, config('global.upload_bucket'));
            $data['logo'] = $logoName;
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                Storage::disk(config('global.upload_bucket'))->delete('settings/' . $settings->favicon);
            }
            $favicon = $request->file('favicon');
            $faviconName = 'favicon_' . time() . '.' . $favicon->getClientOriginalExtension();
            $favicon->storeAs('settings', $faviconName, config('global.upload_bucket'));
            $data['favicon'] = $faviconName;
        }

        $settings->fill($data);
        $settings->save();

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
