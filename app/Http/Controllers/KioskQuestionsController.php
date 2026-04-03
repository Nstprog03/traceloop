<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kioskquestionlog;
use App\Models\QuestionField;
use App\Models\Forms;
use Illuminate\Support\Facades\Validator;

class KioskQuestionsController extends Controller
{
    public function kioskQuestionsList()
    {
        $fields = QuestionField::select("*")
            ->orderBy("id", "desc")
            ->get();
            // echo "<pre>";print_r($fields);die;
        return view("kioskQuestions.list", compact("fields"));
    }

    public function addKioskQuestions()
    {
        $forms = Forms::select("*")->get();
        $selectedFormId = "";
        $questionfields = QuestionField::select("*")
            ->orderBy("id", "desc")
            ->get();

        return view("kioskQuestions.add",compact("forms", "selectedFormId", "questionfields"));
    }

    public function editKioskQuestions($id)
    {
        $data = QuestionField::select("*")
            ->where("id", $id)
            ->first();
        $forms = Forms::select("*")->get();
        $selectedFormId = $data->form_id;
        $questionfields = QuestionField::select("*")->orderBy("id", "desc")->get();

        $data->form_group = explode(',', $data->form_group);
        // echo "<pre>";print_r($data);die;

        return view("kioskQuestions.add",compact("data", "forms", "selectedFormId", "questionfields")
        );
    }

    public function storeKioskQuestions(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;

        try {
            // Check if an ID is provided for editing
            if ($request->filled("id")) {
                $addFields = QuestionField::find($request->id);
                if (!$addFields) {
                    throw new \Exception("Record not found");
                }
            } else {
                $addFields = new QuestionField();
            }

            // Check if the record was found
            if (!$addFields) {
                throw new \Exception("Record not found");
            }

            $addFields->input = $request->input("input");
            $addFields->type = $request->input("type");
            $addFields->correct_answer = $request->input("correct_answer");
            $addFields->deferral = $request->input("deferral");
            $addFields->form_id = $request->input("form_id");
            $addFields->question_id = '39';
            if ($request->input("form_group")) {
                $addFields->form_group = implode(',', $request->input("form_group"));
            }
            else{
                $addFields->form_group = "";
            }
            $addFields->ask_if_yes = $request->has("ask_if_yes") ? true : false;
            $addFields->ask_if_no = $request->has("ask_if_no") ? true : false;
            $addFields->ask_medication_list = $request->has("ask_medication_list") ? true : false;
            // if ($request->has("ask_if_yes")) {
            //     $addFields->questionYes = $request->input("questionYes");
            // }
            // if ($request->has("ask_if_no")) {
            //     $addFields->questionNo = $request->input("questionNo");
            // }
            if ($request->has("ask_if_yes")) {
                // Check if multiple questions are selected
                if ($request->has("questionYes")) {
                    // Serialize the array of selected question IDs into a comma-separated string before saving
                    $questionYes = implode(',', $request->input("questionYes"));
                } else {
                    // If no question is selected, set it to an empty string or null depending on your database setup
                    $questionYes = ''; // or null
                }
                $addFields->questionYes = $questionYes;
            }
            if ($request->has("ask_if_no")) {
                // Check if multiple questions are selected
                if ($request->has("questionNo")) {
                    // Serialize the array of selected question IDs into a comma-separated string before saving
                    $questionNo = implode(',', $request->input("questionNo"));
                } else {
                    // If no question is selected, set it to an empty string or null depending on your database setup
                    $questionNo = ''; // or null
                }
                $addFields->questionNo = $questionNo;
            }

            $addFields->save();

            // $kioskquestionlog = new Kioskquestionlog();
            // $kioskquestionlog->main_q_id = $addFields->id;
            // $kioskquestionlog->sub_q_id_yes = $questionYes;
            // $kioskquestionlog->sub_q_id_no = $questionNo;
            // $kioskquestionlog->save();

            if ($request->has("ask_if_yes")) {
                foreach ($request->input("questionYes") as $questionId) {
                    $kioskquestionlog = new Kioskquestionlog();
                    $kioskquestionlog->main_q_id = $addFields->id;
                    $kioskquestionlog->sub_q_id_yes = $questionId;
                    $kioskquestionlog->save();
                }
            }

            // Saving each questionNo ID individually
            if ($request->has("ask_if_no")) {
                foreach ($request->input("questionNo") as $questionId) {
                    $kioskquestionlog = new Kioskquestionlog();
                    $kioskquestionlog->main_q_id = $addFields->id;
                    $kioskquestionlog->sub_q_id_no = $questionId;
                    $kioskquestionlog->save();
                }
            }
            // die;
            if ($request->filled("id")) {
                return redirect()->route("kioskQuestions.kioskQuestionsList")->with("success", "Kiosk Question updated successfully");
            } else {
                return redirect()->route("kioskQuestions.kioskQuestionsList")->with("success", "Kiosk Question added successfully");
            }
        } catch (\Exception $e) {
            return response()->json([
                "success" => false,
                "message" => $e->getMessage(),
            ]);
        }

        // echo "CJ";
        // die;

        // if ($request->has('id')) {
        //   return redirect()->route('kioskQuestions.kioskQuestionsList')->with('success', 'Kiosk Question updated successfully');
        // } else {
        //   return redirect()->route('kioskQuestions.kioskQuestionsList')->with('success', 'Kiosk Question added successfully');
        // }
    }
}
