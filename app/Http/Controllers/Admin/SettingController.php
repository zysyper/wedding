<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = settings::first() ?? new settings();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'website_name' => 'required|max:256',
            'phone_number1' => 'required|max:15',
            'phone_number2' => 'nullable|max:15',
            'email1' => 'required|email|max:80',
            'email2' => 'nullable|email|max:80',
            'address' => 'required',
            'maps' => 'nullable',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'facebook_url' => 'nullable|url|max:256',
            'instagram_url' => 'nullable|url|max:256',
            'youtube_url' => 'nullable|url|max:256',
            'header_business_hour' => 'required|max:160',
            'time_business_hour' => 'required',
        ]);

        $setting = settings::first() ?? new settings();
        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($setting->exists) {
            $setting->update($data);
        } else {
            settings::create($data);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan');
    }
}
