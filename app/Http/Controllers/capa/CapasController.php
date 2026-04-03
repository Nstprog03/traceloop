<?php

namespace App\Http\Controllers\capa;

use App\Http\Controllers\Controller;
use App\Models\CapaFormsSubmitted;
use App\Models\CapaFormsSubmittedValues;
use App\Models\DeviationSecond;
use App\Models\Setting;
use Illuminate\Http\Request;

class CapasController extends Controller
{
    //View capa list with livewire 
    public function index(){
        return view('deviation.capa.capa_index');
    }

    // View single capa form generated from chatGPT response in deviation section
    public function viewCapaform($id){
        $checkformExist = DeviationSecond::where('id', $id)->first();
        if(!empty($checkformExist)){
            return view('deviation.capa.view_capa_form', compact('checkformExist'));
        }
        else{
            return abort(404);
        }
    }

    // submit form values with deviation id and capa fields for table capa_fields
    public function submitCapaForm(Request $request){
        $checkData = ['deviations_second_id' => $request->deviation_id, 'visit_id' => $request->visit_id];

        $checkData = CapaFormsSubmitted::where($checkData)->first();

        $data = $request->all();

        unset($data['_token']);
        unset($data['deviation_id']);
        unset($data['visit_id']);

        if(empty($checkData)){
            $getId = CapaFormsSubmitted::create(['deviations_second_id' => $request->deviation_id, 'visit_id' => $request->visit_id, 'is_submitted' => 1]);

            foreach($data as $key => $fieldwithValue){
                CapaFormsSubmittedValues::create(['field_id' => $key, 'field_value' => $fieldwithValue, 'capa_forms_submitted_id' => $getId->id]);
            }

            return redirect('admin/capa')->with('success', 'Form submitted successfully!');
        }
    }

    public function defaultSentence(){
        $sentence = Setting::where('key', 'default_sentence')->first();

        if(empty($slots)){
            Setting::insert(['key' => 'default_sentence', 'value' => 'Provide it in a ul li html with small heading start section with div and to provide much more details in cluding the steps to the plan, and we want this in the format where it will look like a CAPA 
            
            INCLUDE MULTIPLE TEXT FIELDS FOR EACH REQUIRED  ITEM,

            Use seperate inputs for 
            Text
            Signature 
            Date 
            Radio 
            Etc. 
            
            Bootstrap 5 form control random names']);
        }
        
        $sentence = Setting::where('key', 'default_sentence')->first();

        return response()->json(['status' => true, 'message' => $sentence->value]);
    }

    public function defaultSentenceSubmit(Request $request){
        $sentence = Setting::where('key', 'default_sentence')->update(['value' => $request->value]);
    
        if($sentence){
            return response()->json(['status' => 'success', 'message' => 'Sentence changed successfully!']);
        }
        else{
            return response()->json(['status' => 'error', 'message' => 'Opps Something went wrong! Please try again later.']);
        }
    }

    public function viewSubmittedCapaform($id){
        $fetchCapaForm = CapaFormsSubmitted::where('id', $id)->first();
        $capaForms = CapaFormsSubmittedValues::where('capa_forms_submitted_id', $id)->pluck('field_value', 'field_id')->toArray();
        $checkformExist = DeviationSecond::where('id', $fetchCapaForm->deviations_second_id)->first();
        return view('deviation.capa.view_submitted_form', compact('capaForms', 'checkformExist'));
    }
}
