<?php

namespace App\Http\Controllers;

use App\Models\SensorSetting;
use Illuminate\Http\Request;

class SensorSettingsController extends Controller
{
    public function index()
    {
        $sensors = SensorSetting::all()->keyBy('sensor_slug');
        return view('sensors.index', compact('sensors'));
    }

    public function update(Request $request, $slug)
    {
        $validated = $request->validate([
            'min' => 'required|numeric',
            'max' => 'required|numeric',
            'deviMag' => 'required|numeric',
            'stepPct' => 'required|numeric|between:0,1'
        ]);

        SensorSetting::updateOrCreate(
            ['sensor_slug' => $slug],
            ['config' => $validated]
        );

        return back()->with('success', 'Settings updated!');
    }
}