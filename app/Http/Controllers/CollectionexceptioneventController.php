<?php

namespace App\Http\Controllers;

use App\Models\Donorcollectionissuetasklog;
use App\Models\IssuecollectionException;
use App\Models\Tasks;
use Illuminate\Http\Request;
use App\Models\Collectionissuedetail;
use App\Models\Collectionexceptionevent;
use App\Models\Visitorcollectionissuetask;
use Auth;
use App\Models\Collectionissuelog;
use DB;

use App\Models\Issue_v2;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class CollectionexceptioneventController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function collectionexceptionevent()
    {
//         $users = [
//             [
//                 'first_name' => 'Test Janitor',
//                 'last_name' => 'Last Name',
//                 'contact' => '5132124567',
//                 'gender' => User::MALE,
//                 'type' => User::Janitor,
//                 'email' => 'janitor@superherobio.com',
//                 'email_verified_at' => Carbon::now(),
//                 'password' => Hash::make('123456'),
//                 'region_code' => '91',
//             ],
//         ];

//         foreach ($users as $key => $user) {
//             $user = User::create($user);
//         }

//         $adminRole = Role::whereName('super_admin')->first();

//         $allPermission = Permission::pluck('name', 'id');
//         $adminRole->givePermissionTo($allPermission);
//         if ($user) {
//             $user->assignRole($adminRole);
//         }
// die;

// nurse@ecg-hq.com / 123456
// physician@ecg-hq.com/ 123456


        // $collectionexceptionevents = Collectionexceptionevent::select('collection_exception_event.*','collection_events.name as collectioneventsName','collection_exceptions.name as collectionexceptionsName','forms.form_name as formName')
        //                             ->leftjoin('collection_events','collection_events.id','collection_exception_event.collection_event_id')
        //                             ->leftjoin('collection_exceptions','collection_exceptions.id','collection_exception_event.super_soft_collection_exception')
        //                             ->leftjoin('forms','forms.id','collection_exception_event.forms_id')
        //                             ->get();

        $collectionexceptionevents = Collectionexceptionevent::select('users.first_name','users.last_name',
                                        'collection_exception_event.*',
                                        'collection_events.name as collectioneventsName',
                                        'collection_exceptions.name as collectionexceptionsName',
                                        DB::raw('(SELECT GROUP_CONCAT(forms.form_name) FROM forms WHERE FIND_IN_SET(forms.id, collection_exception_event.forms_id) > 0) as formNames'),
                                        DB::raw('(SELECT GROUP_CONCAT(issue_collection_exception.issue_collection_exception_name) FROM issue_collection_exception WHERE FIND_IN_SET(issue_collection_exception.id, collection_exception_event.collectionissue_id) > 0) as CollectionIssueNames')
                                    )
                                    ->leftJoin('collection_events', 'collection_events.id', '=', 'collection_exception_event.collection_event_id')
                                    ->leftJoin('users','users.id','collection_exception_event.created_by')
                                    ->leftJoin('collection_exceptions', 'collection_exceptions.id', '=', 'collection_exception_event.super_soft_collection_exception')
                                    ->groupBy('collection_exception_event.id', 'collection_events.name', 'collection_exceptions.name')
                                    ->orderBy('collection_exception_event.id','desc')
                                    ->whereNotNull('collection_events.name')
                                    ->get();
        // echo "<pre>";print_r($collectionexceptionevents);die;

        return view("collectionexceptionevent.collectionexceptioneventlist",compact('collectionexceptionevents'));
    }

    public function visitorcollectionissuetask($id,Request $request)
    {
        // $visitorcollectionissues = Collectionexceptionevent::select('collection_exception_event.*','issue_collection_exception.issue_collection_exception_name','issue_collection_exception.task_id')
        //                             ->leftJoin('issue_collection_exception','issue_collection_exception.id','collection_exception_event.collectionissue_id')
        //                             ->where('collection_exception_event.id',$id)
        //                             ->first()
        //                             ->toArray();

        // echo $id;die;

        // $visitorcollectionissues = Collectionexceptionevent::select('collection_exception_event.*', 'issue_collection_exception.issue_collection_exception_name', DB::raw('(SELECT GROUP_CONCAT(tasks.name) FROM tasks WHERE FIND_IN_SET(tasks.id, issue_collection_exception.task_id)) as TaskNames'))
        //                         ->leftJoin('issue_collection_exception', 'issue_collection_exception.id', 'collection_exception_event.collectionissue_id')
        //                         ->leftJoin('tasks', 'tasks.id', 'issue_collection_exception.task_id')
        //                         ->where('collection_exception_event.id', $id)
        //                         ->first()
        //                         ->toArray();

        $visitorcollectionissues = Visitorcollectionissuetask::select('visitor_collection_issue_task.*','tasks.name as TaskName','issue_collection_exception.issue_collection_exception_name')
                                    ->leftJoin('tasks', 'tasks.id', 'visitor_collection_issue_task.task_id')
                                    ->leftJoin('issue_collection_exception', 'issue_collection_exception.id', 'visitor_collection_issue_task.issue_collection_exception_id')
                                    ->where('visitor_collection_issue_task.collection_exception_event_id',$id)
                                    ->get()
                                    ->toArray();
        // echo "<pre>";print_r($visitorcollectionissues);die;
        return view('collectionexceptionevent.visitorcollectionissuetasklist',compact('visitorcollectionissues','id'));
    }

    public function visitorcollectionissuetaskupdate(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $visitId = $request->input('visitId');
        $recordId = $request->input('recordId');
        $status = $request->input('status');
        $note = $request->input('note');
        $collection_exception_event_id = $request->input('collection_exception_event_id');

        // Assuming you have a model for your Visitorcollectionissuetask
        $task = Visitorcollectionissuetask::find($recordId);

        if ($task) {
            // Update the status
            $task->status = $status;
            $task->note = $note;
            $task->save();

            $collectionissuelog = new Collectionissuelog;
            $collectionissuelog->visitor_collection_issue_task_id = $recordId;
            $collectionissuelog->collection_exception_event_id = $collection_exception_event_id;
            $collectionissuelog->note = 'Visitor issue collection task updated successfully.';
            $collectionissuelog->created_by = Auth::id();
            $collectionissuelog->save();

            // die;
            return response()->json(['message' => 'Task status and note updated successfully']);
        } else {
            // die;
            return response()->json(['message' => 'Task not found'], 404);
        }
    }

    public function collectionexceptionissuedetails($id)
    {
        // echo $id;die;
        $collectionissuelogs = Collectionissuelog::select('collection_issue_log.*','users.first_name','users.last_name')
                                ->leftJoin('users','users.id','collection_issue_log.created_by')
                                ->where('collection_exception_event_id',$id)
                                ->get();

        $collectionissuedetail = Collectionissuedetail::select('*')
                                ->where('collection_exception_event_id',$id)
                                ->first();

        $doonorInfo = Collectionexceptionevent::select('collection_exception_event.*','screening_visitors.donor_id','donors.first_name','donors.last_name','collection_events.name as collectionEventsName','collection_exceptions.name as collectionExceptionsName','issue_collection_exception.issue_collection_exception_name')
                    ->leftJoin('screening_visitors','screening_visitors.visitId','collection_exception_event.visitId')
                    ->leftJoin('donors','donors.id','screening_visitors.donor_id')
                    ->leftJoin('collection_events','collection_events.id','collection_exception_event.collection_event_id')
                    ->leftJoin('collection_exceptions','collection_exceptions.id','collection_exception_event.super_soft_collection_exception')
                    ->leftJoin('issue_collection_exception','issue_collection_exception.id','collection_exception_event.collectionissue_id')
                    ->where('collection_exception_event.id',$id)
                    ->first();

        $collectionexceptionissuedetails = Collectionexceptionevent::select('collection_exception_event.*','users.first_name','users.last_name')
                                            ->leftJoin('users','users.id','collection_exception_event.created_by')
                                            ->where('collection_exception_event.visitId', $doonorInfo->visitId)
                                            ->first();
        // echo "<pre>";print_r($doonorInfo);die;

        $tasks = Tasks::all();

        $visit_id = $doonorInfo->visitId;
        foreach($tasks as $task ) {
            $mapping = Donorcollectionissuetasklog::where(['task_id' => $task->id, 'visit_id' => $visit_id])->first();
            //$query = "SELECT * FROM form_submissions WHERE issue_id = '".$task->id."' and training_id = '".$id."' order by id desc limit 1";
            //$mapping = DB::select($query);
            $task->mapping = isset($mapping) ? $mapping : null;
        }

        $donorcollectionAll = Donorcollectionissuetasklog::select('donor_collection_issue_task_log.*','issue_collection_exception.issue_collection_exception_name','tasks.name as taskName','donors.first_name','donors.last_name')
        ->leftjoin('issue_collection_exception','issue_collection_exception.id','donor_collection_issue_task_log.collection_issue_id')
        ->leftjoin('tasks','tasks.id','donor_collection_issue_task_log.task_id')
        ->leftjoin('donors','donors.id','donor_collection_issue_task_log.donor_id')
        ->where('donor_collection_issue_task_log.visit_id', $visit_id)
        ->get()->toArray();

        $issueCollectionException = IssuecollectionException::select('issue_collection_exception.*','collection_exception.collection_exception_name','collection_event.name as collection_event_name','collection_exception.form_id')
                                    ->leftJoin('collection_exception','collection_exception.id','issue_collection_exception.issueCollectionException')
                                    ->leftJoin('collection_event','collection_event.id','issue_collection_exception.collection_event_id')
                                    ->whereIn('issue_collection_exception.id',array_column($donorcollectionAll, 'collection_issue_id'))
                                    ->first();

         return view('collectionexceptionevent.collectionexceptionissuedetails',compact('id',
         'collectionexceptionissuedetails','collectionissuelogs','collectionissuedetail','doonorInfo',
         'issueCollectionException', 'tasks', 'donorcollectionAll'));
    }

    public function collectionissuedetailssave(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $id = $request->input('id');

        if ($request->has('immediateActionTaken') && $request->immediateActionTaken != "") {
            $immediateActionTaken = $request->input('immediateActionTaken');

            // Retrieve the record based on the ID
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the immediateActionTaken field
                $collectionissuedetailssave->update(['immediateActionTaken' => $immediateActionTaken]);

                $collectionissuelog = new Collectionissuelog;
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
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the resolutionValidation field
                $collectionissuedetailssave->update(['resolutionValidation' => $resolutionValidation]);

                $collectionissuelog = new Collectionissuelog;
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
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the comments field
                $collectionissuedetailssave->update(['comments' => $comments]);

                $collectionissuelog = new Collectionissuelog;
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
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();

            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['qaReview' => $qaReview]);

                $collectionissuelog = new Collectionissuelog;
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
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();
            $status = 0;
            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['status' => $status]);

                $collectionissuelog = new Collectionissuelog;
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
            $collectionissuedetailssave = Collectionissuedetail::where('collection_exception_event_id', $id)->first();
            $status = 1;
            if ($collectionissuedetailssave) {
                // Update the qaReview field
                $collectionissuedetailssave->update(['status' => $status]);

                $collectionissuelog = new Collectionissuelog;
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

    public function allissuelist()
    {
        $allissuelists = Issue_v2::select('*')->get();
        return view("issuelist_v2.allissuelist",compact('allissuelists'));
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
