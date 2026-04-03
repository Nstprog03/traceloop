<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IssueType;
use App\Models\FieldsList;
use App\Models\Zipcode;
use App\Models\Street;

class ZipcodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function zipcodeList()
    {
        $zipcodes = Zipcode::select('*')->orderBy('id','desc')->get();
        return view('zipcode.list',compact('zipcodes'));
    }

    public function addzipcode()
    {
        return view('zipcode.addzipcode');
    }

    public function storezipcode(Request $request)
    {
        $input = $request->all();

        $addissue = new Zipcode;
        $addissue->zipcode = $request->input('zipcode');
        $addissue->save();

        return redirect()->route('zipcode.zipcodeList')->with('success', 'ZipCode added successfully');
    }

    public function editzipcode(Request $request,$id)
    {
         $zipcode = Zipcode::find($id);

        // Check if the note type exists
        if ($zipcode) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('zipcode.editzipcode', compact('zipcode'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('issue.issuetype')->with('error', 'Note type not found');
    }

    public function updatezipcode(Request $request)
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

    

    public function deletezipcode(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:fields_list,id',
        ]);

        $zipcode = Zipcode::find($data['id']);

        // Check if the note exists
        if ($zipcode) {
            // Delete the note
            $zipcode->delete();

            return redirect()->route('zipcode.zipcodeList')->with('success', 'ZipCode deleted successfully');
        }

        return redirect()->route('zipcode.zipcodeList')->with('error', 'ZipCode not found');

    }

    public function streetList()
    {
        $streets = Street::select('*')->orderBy('id','desc')->get();
        return view('street.list',compact('streets'));
    }

    public function addstreet()
    {
        return view('street.addstreet');
    }

    public function storestreet(Request $request)
    {
        $input = $request->all();

        $street = new Street;
        $street->street_no = $request->input('street_no');
        $street->street_name = $request->input('street_name');
        $street->street_zipcode = $request->input('street_zipcode');
        $street->save();

        return redirect()->route('street.streetList')->with('success', 'Data added successfully');
        // return redirect()->route('street.streetList')->with('success', 'Street added successfully');
    }

    public function deletestreet(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:street,id',
        ]);

        $street = Street::find($data['id']);

        // Check if the note exists
        if ($street) {
            // Delete the note
            $street->delete();

            return redirect()->route('street.streetList')->with('success', 'Street deleted successfully');
        }

        return redirect()->route('street.streetList')->with('error', 'Street not found');

    }


    public function index()
    {
        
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
