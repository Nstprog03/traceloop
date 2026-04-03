<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NurseComm;
use App\Models\NurseCommLog;
use Auth;

class NursecommlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function nursecommlist()
    {
        $nursecommlists = NurseComm::select('nurse_comm_bb.*','users.first_name','users.last_name')
                        ->leftjoin('users','users.id','nurse_comm_bb.createdBy')
                        ->orderBy('nurse_comm_bb.id','desc')
                        ->get();
        return view('nurse.comm.nursecommlist',compact('nursecommlists'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function addnursecomm()
    {
        return view('nurse.comm.addnursecomm');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storenursecomm(Request $request)
    {
        $input = $request->all();

        $currantUser = Auth::user()->id;

        $storenursecomm = new NurseComm;
        $storenursecomm->createdBy = $currantUser;
        $storenursecomm->description = $request->input('description');
        $storenursecomm->save();

        $storenursecommlog = new NurseCommLog;
        $storenursecommlog->createdBy = $currantUser;
        $storenursecommlog->description = $request->input('description');
        $storenursecommlog->nurse_comm_id = $storenursecomm->id;
        $storenursecommlog->save();

        return redirect()->route('nurse.comm.list')->with('success', 'CommLog added successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function viewnursecomm($commId)
    {
        $viewnursecommlogs = NurseCommLog::select('nurse_comm_log_bb.*','users.first_name','users.last_name','users.type')
                            ->leftjoin('users','users.id','nurse_comm_log_bb.createdBy')
                            ->where('nurse_comm_log_bb.nurse_comm_id',$commId)
                            ->get();

        // echo "<pre>";print_r($viewnursecommlogs);die;
        return view('nurse.commlog.viewnursecommlog',compact('viewnursecommlogs','commId'));
    }

    public function addnursecommLog($commId)
    {
        return view('nurse.commlog.addnursecommlog',compact('commId'));
    }

    public function storenursecommlog(Request $request)
    {
        $input = $request->all();

        $currantUser = Auth::user()->id;

        $commId = $request->input('commId');

        // $storenursecommlog = new NurseCommLog;
        // $storenursecommlog->createdBy = $currantUser;
        // $storenursecommlog->description = $request->input('description');
        // $storenursecommlog->nurse_comm_id = $request->input('commId');
        // $storenursecommlog->save();

        try {
            // Attempt to store the nurse communication log
            $storenursecommlog = new NurseCommLog;
            $storenursecommlog->createdBy = $currantUser;
            $storenursecommlog->description = $request->input('description');
            $storenursecommlog->nurse_comm_id = $commId;
            $storenursecommlog->save();

            // Return success response
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Return error response
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }

        // return redirect()->route('nurse.comm.view',['commId' => $commId])->with('success', 'Communication added successfully');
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
