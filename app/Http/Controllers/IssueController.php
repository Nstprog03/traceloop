<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IssueType;
use App\Models\FieldsList;
use App\Models\Issue;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function issuetype()
    {
        $issuetypes = FieldsList::select('*')->where('type','issue_type')->orderBy('id','desc')->get();
        return view('issue.issuetypelist',compact('issuetypes'));
    }

    public function addissuetype()
    {
        return view('issue.addissuetype');
    }

    public function showissuedetails(Request $request,$id)
    {
        // echo $id;
        $issues = Issue::select('issue.*','equipments.name as equipmentsName')
                    ->join('equipments','equipments.id','issue.equipment_id')
                    ->where('issue.id',$id)
                    ->first();
        // echo "<pre>";print_r($issues);die;
        return view('issue.showissuedetails',compact('issues'));
    }

    public function storeissuetype(Request $request)
    {
        $input = $request->all();

        $addissue = new FieldsList;
        $addissue->name = $request->input('name');
        $addissue->type = 'issue_type';
        $addissue->save();

        return redirect()->route('issue.issuetype')->with('success', 'Issue type added successfully');
    }

    public function editissuetype(Request $request,$id)
    {
         $issuetype = FieldsList::find($id);

        // Check if the note type exists
        if ($issuetype) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('issue.editissuetype', compact('issuetype'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('issue.issuetype')->with('error', 'Note type not found');
    }

    public function updateissuetype(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $data = $request->all();

        try {
            // Find the note type by ID
            $issuetype = FieldsList::find($request->id);

            // Check if the note type exists
            if ($issuetype) {
                // Update the note type data
                $issuetype->update([
                    'name' => $data['name'],
                    // Add other fields as needed
                ]);

                return redirect()->route('issue.issuetype')->with('success', 'Issue type updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('issue.issuetype')->with('error', 'Issue type not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('issue.issuetype')->with('error', 'Error updating Issue type: ' . $e->getMessage());
        }
    }

    

    public function deleteissuetype(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:fields_list,id',
        ]);

        $issueType = FieldsList::find($data['id']);

        // Check if the note exists
        if ($issueType) {
            // Delete the note
            $issueType->delete();

            return redirect()->route('issue.issuetype')->with('success', 'Issue type deleted successfully');
        }

        return redirect()->route('issue.issuetype')->with('error', 'Issue type not found');

    }

    public function showallissue()
    {
        $issues = Issue::all();
        // echo "<pre>";print_r($issues);die;
        return view('issue.issues.allissue',compact('issues'));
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
