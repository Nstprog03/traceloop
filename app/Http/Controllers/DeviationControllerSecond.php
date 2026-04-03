<?php

namespace App\Http\Controllers;

use App\Models\Collectionexceptionevent;
use App\Models\Collectionissuedetail;
use App\Models\Collectionissuelog;
use App\Models\Deviationdetail;
use App\Models\Deviationlog;
use App\Models\DeviationSecond;
use App\Models\Donorcollectionissuetasklog;
use App\Models\IssuecollectionException;
use App\Models\ScreeningVisitor;
use App\Models\Tasks;
use App\Models\User;
use App\Models\Visitordeviationtask;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class DeviationControllerSecond extends Controller
{
    public function store(Request $request, $id = '')
    {
        $request->validate([
            //'deviation_category' => 'required',
            //'clia_task' => 'required',
            'error_code' => 'required',
            'major_deviation' => 'nullable|boolean',
            /* 'investigation_detail' => 'nullable|string',
            'employee_error' => 'required|in:yes,no',
            'product_discrepancy' => 'required|in:yes,no',
            'equipment_discrepancy' => 'required|in:yes,no',
            'procedural_discrepancy' => 'required|in:yes,no',
            'root_cause' => 'nullable|string',
            'final_product_status' => 'nullable|string',
            'donor_status' => 'nullable|string',
            'equipment_status' => 'nullable|string',
            'capa_requirement' => 'required|in:yes,no',
            'signoff' => 'required|in:work_in_process,data_complete',
            'launch_approval_management' => 'nullable|in:approve,reject_with_notes',
            'launch_approval_lp_clia' => 'nullable|in:approve,reject_with_notes',
            'launch_approval_quality' => 'nullable|in:approve,close_deviation', */
        ], [
            'clia_task' => 'Clia Impact is required!'
        ]);

        $data = [
            'deviation_category' => !empty($request->root_cause) ? 'Major' : 'Minor',
            'error_code' => $request->error_code,
            'deviation_date' => Carbon::parse($request->deviation_date)->format('Y-m-d'),
            'created_by' => Auth::user()->id,
            'major_deviation' => $request->has('major_deviation'),
            'investigation_detail' => $request->investigation_detail,
            'employee_error' => $request->employee_error,
            'product_discrepancy' => $request->product_discrepancy,
            'equipment_discrepancy' => $request->equipment_discrepancy,
            'procedural_discrepancy' => $request->procedural_discrepancy,
            'root_cause' => $request->root_cause,
            'final_product_status' => $request->final_product_status,
            'donor_status' => $request->donor_status,
            'equipment_status' => $request->equipment_status,
            'capa_requirement' => $request->capa_requirement,
            'signoff' => $request->signoff,
            'launch_approval_management' => $request->launch_approval_management,
            'launch_approval_lp_clia' => $request->launch_approval_lp_clia,
            'launch_approval_quality' => $request->launch_approval_quality,
            'clia_task' => $request->clia_task,
            'other_investigation_detail' => $request->other_investigation_detail,
            'procedural_discrepancy_details' =>  $request->procedural_discrepancy_details,
            'employee_error_details' => $request->employee_error_details,
            'product_discrepancy_details' => $request->product_discrepancy_details,
            'equipment_discrepancy_details' => $request->equipment_discrepancy_details,
            'other_explaination_details' => $request->other_explaination_details,
            'capa_prompt_testing' => $request->capa_prompt_testing,
        ];
        
        if(empty($id)){

            $rootCause = $request->input('root_cause');
            $error_code = $request->error_code;

            $previousCapa = DeviationSecond::where(['root_cause' => $rootCause, 'error_code' => $error_code])->first();

            $data_create = [
                'visitId' => $request->visitId,
                'collection_event_id' => 9,
                'super_soft_collection_event_id' => 51,
                'chatgpt_response' => !empty($previousCapa->chatgpt_response) ? $previousCapa->chatgpt_response: ''
            ];
            $deviation = DeviationSecond::create(array_merge($data, $data_create));
        }
        else{
            $deviation = DeviationSecond::where('id', $id)->find($id);
            $data['deviation_date'] = $deviation['deviation_date'];
            $deviation->update($data);
        }

        $visitorIssueTask = new Visitordeviationtask();
        $visitorIssueTask->visitId = 'HVST17072921715189';
        $visitorIssueTask->issue_collection_exception_id = '12';
        $visitorIssueTask->task_id = '48';
        $visitorIssueTask->collection_exception_event_id =  $deviation->id;
        $visitorIssueTask->status = 0;  // Assuming status should be set to 0 (Pending) initially
        $visitorIssueTask->save();

        $collectionissuelog = new Deviationlog();
        $collectionissuelog->collection_exception_event_id =  $deviation->id;
        $collectionissuelog->note = 'Deviation created.';
        $collectionissuelog->created_by = Auth::id();
        $collectionissuelog->save();

        $collectionissuelog = new Deviationdetail();
        $collectionissuelog->collection_exception_event_id =  $deviation->id;
        $collectionissuelog->immediateActionTaken =  $request->immediate_action_taken;
        $collectionissuelog->resolutionValidation =  $request->resolution_and_validation;
        $collectionissuelog->comments =  $request->comments;
        $collectionissuelog->qaReview =  $request->qa_review;
        $collectionissuelog->productImpacted =  $request->product_impacted;
        $collectionissuelog->equipmentImpacted =  $request->equipment_impacted;
        $collectionissuelog->productSuitability =  $request->product_suitability;
        $collectionissuelog->productSafety =  $request->product_safety;
        $collectionissuelog->supersoftRecords =  $request->supersoft_records;
        $collectionissuelog->userId =  $request->employee_id;
        $collectionissuelog->errorCode =  $request->error_code;
        $collectionissuelog->ucn =  $request->ucn;
        $collectionissuelog->aliasId =  $request->aliasId;
        $collectionissuelog->physcSub =  $request->physcSub;
        $collectionissuelog->finalReview =  $request->finalReview;
        $collectionissuelog->status = '1';
        $collectionissuelog->clia_impact = $request->clia_impact;
        $collectionissuelog->deviation_category = $request->deviation_category;
        $collectionissuelog->save();

        if(empty($id)){
            return redirect('deviation')->with('success', 'Deviation created successfully!');
        }
        else{
            return response()->json(['success' =>'Deviation updated successfully!']);
        }
    }

    public function editDeviations($id){
        $deviation = DeviationSecond::with('getUser', 'fetchSubmittedForm')->where('id', $id)->first();

        $donorcollection = Donorcollectionissuetasklog::select('donor_collection_issue_task_log.*','issue_collection_exception.issue_collection_exception_name','tasks.name as taskName','donors.first_name','donors.last_name')
        ->leftjoin('issue_collection_exception','issue_collection_exception.id','donor_collection_issue_task_log.collection_issue_id')
        ->leftjoin('tasks','tasks.id','donor_collection_issue_task_log.task_id')
        ->leftjoin('donors','donors.id','donor_collection_issue_task_log.donor_id')
        ->where('donor_collection_issue_task_log.visit_id', $deviation->visitId)
        ->groupBy('donor_collection_issue_task_log.visit_id')
        ->orderby('donor_collection_issue_task_log.visit_id','desc')
        ->first();

        $issueCollectionException = $tasks = $donor = $collectionexceptionissuedetails = $collectionissuelogs = $collectionissuedetail = $doonorInfo = '';
        if(!empty($donorcollection)){
            $donor = ScreeningVisitor::select('medical_screenings.*','donors.donorID as uniqueDonorID','donors.first_name','donors.last_name','screening_visitors.visit_datetime','donors.donor_status as applicant','donors.donor_status','donors.id as donorId')
                ->join('medical_screenings','medical_screenings.visitId','screening_visitors.visitId')
                ->join('donors','donors.id','screening_visitors.donor_id')
                ->where('screening_visitors.donor_id',$donorcollection->donor_id)
                ->latest()
                ->first();

            $tasks = Tasks::all();
            foreach($tasks as $task ) {
                $query = "SELECT * FROM donor_collection_issue_task_log_mapping WHERE tasks_id = '".$task->id."' and forms_id = '".$task['form_id']."' order by id desc limit 1";
                $mapping = DB::select($query);
                $task->mapping = isset($mapping[0]) ? $mapping[0] : null;
            }

            $collectionexceptionissuedetails = Collectionexceptionevent::select('collection_exception_event.*','users.first_name','users.last_name')
            ->leftJoin('users','users.id','collection_exception_event.created_by')
            ->where('collection_exception_event.visitId',$deviation->visitId)
            ->where('collection_event_id', $deviation->collection_event_id)
            ->where('super_soft_collection_exception', $deviation->super_soft_collection_event_id)
            ->first();

            $collectionissuelogs = Collectionissuelog::select('collection_issue_log.*','users.first_name','users.last_name')
            ->leftJoin('users','users.id','collection_issue_log.created_by')
            ->where('collection_exception_event_id',$deviation->collection_event_id)
            ->get();

            $collectionissuedetail = Collectionissuedetail::select('*')
            ->where('collection_exception_event_id',$deviation->collection_event_id)
            ->first();

            $doonorInfo = Collectionexceptionevent::select('collection_exception_event.*','screening_visitors.donor_id','donors.first_name','donors.last_name','collection_events.name as collectionEventsName','collection_exceptions.name as collectionExceptionsName','issue_collection_exception.issue_collection_exception_name')
            ->leftJoin('screening_visitors','screening_visitors.visitId','collection_exception_event.visitId')
            ->leftJoin('donors','donors.id','screening_visitors.donor_id')
            ->leftJoin('collection_events','collection_events.id','collection_exception_event.collection_event_id')
            ->leftJoin('collection_exceptions','collection_exceptions.id','collection_exception_event.super_soft_collection_exception')
            ->leftJoin('issue_collection_exception','issue_collection_exception.id','collection_exception_event.collectionissue_id')
            ->where('collection_exception_event.id',$deviation->collection_event_id)
            ->first();

            $issueCollectionException = IssuecollectionException::select('issue_collection_exception.*','collection_exception.collection_exception_name','collection_event.name as collection_event_name','collection_exception.form_id')
            ->leftJoin('collection_exception','collection_exception.id','issue_collection_exception.issueCollectionException')
            ->leftJoin('collection_event','collection_event.id','issue_collection_exception.collection_event_id')
            ->where('issue_collection_exception.collection_event_id',$deviation->collection_event_id)
            ->where('issue_collection_exception.issueCollectionException',$deviation->super_soft_collection_event_id)
            ->first();
        }

        $checkformExist = DeviationSecond::where('id', $id)->first();

        $users = User::all();
        return view('deviation.editdeveation', compact('deviation', 'users', 'issueCollectionException','tasks',
             'donor', 'collectionexceptionissuedetails', 'collectionissuelogs', 'collectionissuedetail', 'doonorInfo', 'donorcollection', 'checkformExist'));
    }

    public function checkPreviousCAPA(Request $request)
    {
        $rootCause = $request->input('root_cause');
        $error_code = $request->error_code;

        $previousCapa = DeviationSecond::where(['root_cause' => $rootCause, 'error_code' => $error_code])->first();

        if ($previousCapa) {
            $deviationLink = route('editDeviations', $previousCapa->id); // Generate link to the Deviation
            $capaLink = "{$previousCapa->chatgpt_response}";
            
            return response()->json(['exists' => true, 'capa_link' => $capaLink]);
        }
        
        return response()->json(['exists' => false]);
    }
}
