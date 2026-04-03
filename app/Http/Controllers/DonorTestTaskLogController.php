<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donortesttasklog;
use App\Models\Donorcollectionissuetasklog;
use App\Models\EquipmentIssueTaskMappingLogs;

class DonorTestTaskLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function donortasktestloglist()
    {
        $donortasktestlogs = Donortesttasklog::select('donor_test_task_log.*','tasks.name as taskName')
                            ->leftjoin('tasks','tasks.id','donor_test_task_log.task_id')
                            ->get();
        return view('donor.donortasklog.list', compact('donortasktestlogs'));
    }

    public function donortasktestlogstatuschange(Request $request, $id)
    {
        $donorTaskTestLog = Donortesttasklog::findOrFail($id);
        
        // Validate the status value
        $request->validate([
            'status' => 'required|in:1,2', // Accepts only 1 (complete) or 2 (not complete)
        ]);
        
        // Update the status based on the submitted value
        $donorTaskTestLog->status = $request->status;
        $donorTaskTestLog->save();

        // Redirect back or to any desired page
        return redirect()->back()->with('status', 'Status updated successfully');
    }

    public function donorcollectionissueloglist()
    {
        $donorcollectionissuelogs = Donorcollectionissuetasklog::select('donor_collection_issue_task_log.*','issue_collection_exception.issue_collection_exception_name','tasks.name as taskName','donors.first_name','donors.last_name')
                            ->leftjoin('issue_collection_exception','issue_collection_exception.id','donor_collection_issue_task_log.collection_issue_id')
                            ->leftjoin('tasks','tasks.id','donor_collection_issue_task_log.task_id')
                            ->leftjoin('donors','donors.id','donor_collection_issue_task_log.donor_id')
                            ->whereNotNull('donor_collection_issue_task_log.issue_id')
                            ->whereNotNull('donor_collection_issue_task_log.manifest_id')
                            ->groupBy('donor_collection_issue_task_log.visit_id')
                            ->orderby('donor_collection_issue_task_log.id','desc')
                            ->get();
        $logs = EquipmentIssueTaskMappingLogs::select(
                    'equipment_issue_task_mapping_log.*',
                    'forms.*',
                    'tasks.name as task_name',
                    'equipments.name as equipmentsName'
                )
                ->leftJoin('tasks', 'tasks.id', '=', 'equipment_issue_task_mapping_log.tasks_id')
                ->leftJoin('forms', 'forms.id', '=', 'equipment_issue_task_mapping_log.forms_id')
                ->leftJoin('equipments', 'equipments.id', '=', 'equipment_issue_task_mapping_log.equipment_id')
                ->orderBy('equipment_issue_task_mapping_log.created_at', 'DESC')   
                ->get();
        $combinedData = $donorcollectionissuelogs->merge($logs);
        // echo "<pre>";print_r($donorcollectionissuelogs);die;
        return view('donor.donortasklog.donorcollectionissueloglist', compact('donorcollectionissuelogs','combinedData'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
