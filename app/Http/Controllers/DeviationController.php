<?php

namespace App\Http\Controllers;

use App\Models\DeviationSecond;
use App\Models\PhlebotomyScreening;
use App\Models\QueueStatus;
use App\Models\ScreeningVisitor;
use Illuminate\Http\Request;
use App\Models\Deviationdetail;
use App\Models\Deviation;
use App\Models\Visitordeviationtask;
use Auth;
use App\Models\Deviationlog;
use App\Models\User;
use DB;

class DeviationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function deviation()
    {
        // echo 'deviation';
        $deviations = Deviation::select('users.first_name','users.last_name',
                                        'deviation.*',
                                        'deviation_detail.deviation_category',
                                        'deviation_detail.errorCode',
                                        'collection_events.name as collectioneventsName',
                                        'collection_exceptions.name as collectionexceptionsName',
                                        DB::raw('(SELECT GROUP_CONCAT(forms.form_name) FROM forms WHERE FIND_IN_SET(forms.id, deviation.forms_id) > 0) as formNames'),
                                        DB::raw('(SELECT GROUP_CONCAT(issue_collection_exception.issue_collection_exception_name) FROM issue_collection_exception WHERE FIND_IN_SET(issue_collection_exception.id, deviation.collectionissue_id) > 0) as CollectionIssueNames')
                                    )
                                    ->leftJoin('collection_events', 'collection_events.id', '=', 'deviation.collection_event_id')
                                    ->leftJoin('users','users.id','deviation.created_by')
                                    ->leftJoin('collection_exceptions', 'collection_exceptions.id', '=', 'deviation.super_soft_collection_exception')
                                    ->leftJoin('deviation_detail', 'deviation_detail.collection_exception_event_id', 'deviation.id')
                                    ->groupBy('deviation.id', 'collection_events.name', 'collection_exceptions.name')
                                    ->orderBy('deviation.id','desc')
                                    ->get();
        // echo "<pre>";print_r($collectionexceptionevents);die;

        return view("deviation.deviationlist",compact('deviations'));
    }

    public function createdeviation()
    {
        $users = User::where('status', '1')->get();
        $visitors = QueueStatus::where('status', '12')->with('donor')->get();
        
        return view('deviation.createdeviation', compact('users', 'visitors'));
    }

    public function storedeviation(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;

        $deviation = new Deviation;
        $deviation->visitId = 'HVST17072921715189';
        $deviation->collection_event_id = '6';
        $deviation->created_by = Auth::id();
        $deviation->super_soft_collection_exception = '17';
        $deviation->forms_id = '103';
        $deviation->collectionissue_id = '12';
        $deviation->save();

        $visitorIssueTask = new Visitordeviationtask();
        $visitorIssueTask->visitId = 'HVST17072921715189';
        $visitorIssueTask->issue_collection_exception_id = '12';
        $visitorIssueTask->task_id = '13';
        $visitorIssueTask->collection_exception_event_id =  $deviation->id;
        $visitorIssueTask->status = 0;  // Assuming status should be set to 0 (Pending) initially
        $visitorIssueTask->save();

        $collectionissuelog = new Deviationlog;
        $collectionissuelog->collection_exception_event_id =  $deviation->id;
        $collectionissuelog->note = 'Deviation created.';
        $collectionissuelog->created_by = Auth::id();
        $collectionissuelog->save();

        $collectionissuelog = new Deviationdetail;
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

        return redirect()->route('deviation')->with('success', 'Deviation added successfully');
    }

    public function visitordeviationtask($id,Request $request)
    {

        $visitordeviationtasks = Visitordeviationtask::select('visitor_deviation_task.*','tasks.name as TaskName','issue_collection_exception.issue_collection_exception_name')
                                    ->leftJoin('tasks', 'tasks.id', 'visitor_deviation_task.task_id')
                                    ->leftJoin('issue_collection_exception', 'issue_collection_exception.id', 'visitor_deviation_task.issue_collection_exception_id')
                                    ->where('visitor_deviation_task.collection_exception_event_id',$id)
                                    ->get()
                                    ->toArray();
        // echo "<pre>";print_r($visitorcollectionissues);die;
        return view('deviation.visitordeviationtaskslist',compact('visitordeviationtasks','id'));
    }

    public function visitordeviationtaskupdate(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $visitId = $request->input('visitId');
        $recordId = $request->input('recordId');
        $status = $request->input('status');
        $note = $request->input('note');
        $collection_exception_event_id = $request->input('collection_exception_event_id');

        // Assuming you have a model for your Visitorcollectionissuetask
        $task = Visitordeviationtask::find($recordId);

        if ($task) {
            // Update the status
            $task->status = $status;
            $task->note = $note;
            $task->save();

            $collectionissuelog = new Deviationlog;
            $collectionissuelog->visitor_collection_issue_task_id = $recordId;
            $collectionissuelog->collection_exception_event_id = $collection_exception_event_id;
            $collectionissuelog->note = 'Visitor deviation task updated successfully.';
            $collectionissuelog->created_by = Auth::id();
            $collectionissuelog->save();

            // die;
            return response()->json(['message' => 'Task status and note updated successfully']);
        } else {
            // die;
            return response()->json(['message' => 'Task not found'], 404);
        }
    }

    public function deviationdetails($id)
    {
        // echo $id;die;
        $deviationdetails = DeviationSecond::select('deviations_second.*','users.first_name','users.last_name')
                                            ->leftJoin('users','users.id','deviations_second.created_by')
                                            ->where('deviations_second.id',$id)
                                            ->first();
        $collectionissuelogs = Deviationlog::select('deviation_log.*','users.first_name','users.last_name')
                                ->leftJoin('users','users.id','deviation_log.created_by')
                                ->where('collection_exception_event_id',$id)
                                ->get();

        $deviationdetail = Deviationdetail::select('*')
                                ->where('collection_exception_event_id',$id)
                                ->first();

         return view('deviation.deviationdetails',compact('id','deviationdetails','collectionissuelogs','deviationdetail'));
    }

    public function deviationdetailssave(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $id = $request->input('id');

        if ($request->has('immediateActionTaken') && $request->immediateActionTaken != "") {
            $immediateActionTaken = $request->input('immediateActionTaken');

            // Retrieve the record based on the ID
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the immediateActionTaken field
                $collectionissuedetailssave->update(['immediateActionTaken' => $immediateActionTaken]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'Immediate Action Taken field Updated.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();

                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } elseif ($request->has('resolutionValidation') && $request->resolutionValidation != "") {
            $resolutionValidation = $request->input('resolutionValidation');

            // Retrieve the record based on the ID
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the resolutionValidation field
                $collectionissuedetailssave->update(['resolutionValidation' => $resolutionValidation]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'Resolution and Validation field Updated.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();


                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } elseif ($request->has('comments') && $request->comments != "") {
            $comments = $request->input('comments');

            // Retrieve the record based on the ID
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the comments field
                $collectionissuedetailssave->update(['comments' => $comments]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'Comments field Updated.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();


                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } elseif ($request->has('qaReview') && $request->qaReview != "") {
            $qaReview = $request->input('qaReview');

            // Retrieve the record based on the ID
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['qaReview' => $qaReview]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'QA Review field Updated.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();

                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } elseif ($request->has('closeIssue')) {
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();
            $status = 0;
            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['status' => $status]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'Collection Issue Details Close.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();

                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } elseif ($request->has('reopenIssue')) {
            $collectionissuedetailssave = Deviationdetail::where('collection_exception_event_id', $id)->first();
            $status = 1;
            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['status' => $status]);

                $collectionissuelog = new Deviationlog;
                $collectionissuelog->collection_exception_event_id = $id;
                $collectionissuelog->note = 'Collection Issue Details Repoen.';
                $collectionissuelog->created_by = Auth::id();
                $collectionissuelog->save();

                return response()->json(['success' => true, 'message' => 'Record successfully updated']);
            } else {
                // Return error message
                return response()->json(['success' => false, 'message' => 'Failed to update record']);
            }
        } 
        else {
            // Return error message if none of the fields are provided
            return response()->json(['success' => false, 'message' => 'Either Immediate Action Taken, Resolution and Validation, Comments, or QA Review is required']);
        }
    }

    public function index()
    {
        //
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
