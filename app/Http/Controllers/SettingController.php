<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'attendance_method' => Setting::get('attendance_method', 'manual'),
            'biometric_enabled' => Setting::get('biometric_enabled', false),
            'biometric_device_name' => Setting::get('biometric_device_name', 'secureya'),
            'biometric_device_ip' => Setting::get('biometric_device_ip', ''),
            'wifi_tracking_enabled' => Setting::get('wifi_tracking_enabled', true),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'attendance_method' => 'required|in:manual,biometric,both',
            'biometric_enabled' => 'boolean',
            'biometric_device_name' => 'nullable|string',
            'biometric_device_ip' => 'nullable|ip',
            'wifi_tracking_enabled' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            $type = is_bool($value) ? 'boolean' : 'text';
            Setting::set($key, $value, $type);
        }

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully!');
    }
}
