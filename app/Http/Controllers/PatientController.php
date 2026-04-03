<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patientfiles;
use App\Models\PatientNote;
use Auth;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function patientnotes(Request $request)
    {
        $notes = PatientNote::select('*')
                ->orderBy('id','desc')
                ->get();
        return view('patient.patientnotes',compact('notes'));
    }

    public function patientnoteadd(Request $request)
    {
        return view('patient.patientnoteadd');
    }

    public function patientnotestore(Request $request)
    {
        $input = $request->all();

        $addNote = new PatientNote;
        $addNote->note = $request->input('note');
        $addNote->save();

        return redirect()->route('patientnotes.index')->with('success', 'Note added successfully');
    }

    public function patientfiles(Request $request)
    {
        $patientfiles = Patientfiles::select('*')
                ->orderBy('id','desc')
                ->get();
        return view('patient.patientfiles',compact('patientfiles'));
    }

    public function patientfileadd(Request $request)
    {
        return view('patient.patientfileadd');
    }

    public function patientfilestore(Request $request)
    {
        $input = $request->all();
        // echo "<pre>";print_r($request->all());die;

        if ($request->hasFile('file')) {
            // echo "CJIF";die;
            $file = $request->file('file');
            $fileName = 'patient_file_' . time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/patientfile/'); // Adjust destination folder as needed
            $file->move($destinationPath, $fileName);

            $addNote = new Patientfiles;
            $addNote->file = $fileName;
            $addNote->save();

            return redirect()->route('patientfiles.index')->with('success', 'File uploaded successfully');
        } else {
            // echo "CJelse";die;

            // Redirect back with error message if file is not present
            return redirect()->back()->with('error', 'File not found');
        }

        // return redirect()->route('patientfiles.index')->with('success', 'File upload successfully');
    }

    public function patientprofile(Request $request)
    {
        // $donorId = $request->input('donor_id');
        // $donorId = Auth::user()->id;
        $donorId = 87;
        return redirect()->route('donor.show', ['donor' => $donorId]);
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
