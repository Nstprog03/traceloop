<?php

namespace App\Http\Controllers;
use App\Models\EquipmentType;
use App\Models\ScheduleActivities;
use App\Models\Tasks;
use Flash;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Http\Request;
use vendor\autoload;
use phpseclib3\Net\SFTP;

class EquipmentTypeController extends AppBaseController {
    public function equipmentTypeDelete(Request $request) {
        $data = $request->validate([
            'id' => 'required',
        ]);
        $id = $request->id;

        $deferral = EquipmentType::find($id);
        $deferral->is_active = '0';
        $deferral->save();
        return response()->json([], 200);
    }

    public function equipmentTypeEdit($id) {
        $equipmentType = EquipmentType::find($id);
        $activities = ScheduleActivities::latest()->get();
        return view('equipments.equipment-type.edit', compact('equipmentType', 'activities'));
    }

    public function index(Request $request) {
        $equipmentTypes = EquipmentType::where('is_active', '1')
                        ->latest()
                        ->get();

        $activities = ScheduleActivities::all()->keyBy('id');

        $data = $equipmentTypes->map(function ($equipmentType) use ($activities) {
            $schedule_activities_ids = explode(',', $equipmentType->schedule_activities_ids);

            $relatedactivities = collect($schedule_activities_ids)
                ->map(function ($id) use ($activities) {
                    return $activities->get($id);
                })
                ->filter();
            $equipmentType->relatedactivities = $relatedactivities;

            return $equipmentType;
        });
        return view('equipments.equipment-type.list', compact('data'));
    }

    public function equipmentTypeAdd(Request $request) {
        $activities = ScheduleActivities::latest()->get();
        return view('equipments.equipment-type.add', compact('activities'));
    }

    public function equipmentTypeStore(Request $request) {
        $editId = $request->editId;
        $ids = '';
        $request->validate([
            'name' => 'required|string|max:255',
            // 'schedule_activities_ids' => 'required|array',
        ]);

        if(!empty($request->schedule_activities_ids)) {
            $ids = implode(',', $request->schedule_activities_ids);
        }

        EquipmentType::updateOrCreate([
            'id' => $editId
        ],[
            'name' => $request->name,
            'is_active' => '1',
            'schedule_activities_ids' => $ids,
        ]);
        return redirect()->route('equipmentType')->with('success', 'Data saved successfully');
    }
}