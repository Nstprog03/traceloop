<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formsignature;
use Auth;

class EpadsignatureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function epadlink_signature()
    {
        return view('epadlink_signature.epadlink_signature');
    }

    public function signatureDatasave(Request $request)
    {
        // echo "<pre>"   ;print_r($request->all());die;
        $created_by = Auth::user()->id;
        $formsignature = new Formsignature;
        // $formsignature->form_id = "12";
        $formsignature->created_by = $created_by;
        $formsignature->sigImageData = $request->input('sigImageData');
        $formsignature->sigRawData = $request->input('sigRawData');
        $formsignature->form_signature_id = "";
        $formsignature->save();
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
