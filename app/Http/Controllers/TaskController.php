<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deferrals;
use App\Models\NoteType;
use App\Models\Tasks;
use App\Models\Forms;
use App\Models\Visitorcollectionissuetask;
use App\Models\IssueType;
use Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function tasklist()
    {
        $tasks = Tasks::select('tasks.*','forms.form_name as formName')
                ->leftJoin('forms','forms.id','tasks.form_id')
                ->orderBy('id','desc')
                ->get();
        // $notetypes = NoteType::select('*')->orderBy('id','desc')->get();
        return view('task.tasklist',compact('tasks'));
    }

    public function addtask()
    {
        $forms = Forms::all();
        $issueTypes = IssueType::all();
        return view('task.addtask',compact('forms','issueTypes'));
    }

    public function storetask(Request $request)
    {
        $input = $request->all();

        $addNote = new Tasks;
        $addNote->name = $request->input('name');
        $addNote->description = $request->input('description');
        $addNote->due_days = $request->input('due_days');
        $addNote->form_id = $request->input('form_id');
        $addNote->issue_type = $request->input('issue_type');
        $addNote->save();

        return redirect()->route('task.tasklist')->with('success', 'Task added successfully');
    }

    public function edittask(Request $request,$id)
    {
         $task = Tasks::find($id);
         $forms = Forms::all();
         $issueTypes = IssueType::all();
        // Check if the note type exists
        if ($task) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('task.edittask', compact('task','forms','issueTypes'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('note.notetype')->with('error', 'Note type not found');
    }

    public function updatetask(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $data = $request->all();

        try {
            // Find the note type by ID
            $task = Tasks::find($request->id);

            // Check if the note type exists
            if ($task) {
                // Update the note type data
                $task->update([
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'due_days' => $data['due_days'],
                    'form_id' => $data['form_id'],
                    'issue_type' => $data['issue_type'],
                ]);

                return redirect()->route('task.tasklist')->with('success', 'Task updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('task.tasklist')->with('error', 'Task not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('task.tasklist')->with('error', 'Error updating task: ' . $e->getMessage());
        }
    }

    

    public function deletetask(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
       $data = $request->validate([
            'id' => 'required|exists:tasks,id',
        ]);

       // echo $data['id'];die;
        $task = Tasks::find($data['id']);

        // Check if the note exists
        if ($task) {
            // Delete the note
            $task->delete();

            return redirect()->route('task.tasklist')->with('success', 'Task deleted successfully');
        }

        return redirect()->route('task.tasklist')->with('error', 'Task not found');

    }

    public function mytasklist()
    {
        $userRole = Auth::user()->type;

        $mytasks = Visitorcollectionissuetask::select('visitor_collection_issue_task.*','tasks.name as taskName','tasks.description as taskDescription','tasks.due_days as taskDueDays')
                ->leftJoin('tasks','tasks.id','visitor_collection_issue_task.task_id')
                ->whereRaw('FIND_IN_SET(?, visitor_collection_issue_task.role_id_for_task)', [$userRole])
                ->get();

        $deferrals = Deferrals::select('deferrals.*','donors.first_name','donors.last_name')
                    ->leftJoin('donors','donors.id','deferrals.donor_id')
                    ->get();

        // echo "<pre>";print_r($deferral);die;
        return view('task.mytasks',compact('mytasks','deferrals'));                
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
