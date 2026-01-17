<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->whereDate('date', today())->paginate(15);
        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        return view('attendances.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'clock_in' => 'required',
            'clock_out' => 'nullable',
            'method' => 'nullable|in:manual,biometric',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'present';

        // Determine method
        $validated['method'] = $request->method ?? 'manual';

        // Capture WiFi IP if manual method
        if ($validated['method'] === 'manual' && \App\Models\Setting::get('wifi_tracking_enabled', true)) {
            $validated['wifi_ip'] = $request->ip();
        }

        // For biometric, device_id would come from external device
        if ($validated['method'] === 'biometric' && $request->has('device_id')) {
            $validated['device_id'] = $request->device_id;
        }

        Attendance::create($validated);
        return redirect()->route('attendances.index')->with('success', 'Attendance marked successfully!');
    }
}
