<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Question;
use App\Models\QuestionField;
use App\Models\QuestionCategory;
use App\Models\ScreeningVisitor;
use App\Models\Submition;
use App\Http\Requests\Front\SingleSaveRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Deferrals;
use DateTime;
use App\Models\QueueStatus;
use App\Models\MedicalScreening;
use Carbon\Carbon;

class SurveyController extends AppBaseController
{
    public function getSubQuestionaries(Request $request) {
        $type = $request->type;
        $field_id = $request->field_id;

        if($type == 'yes') {
            $data = DB::select("
                SELECT 
                   qf2.id AS question_id,
                   qf2.input AS question_name
                FROM question_fields AS qf1
                JOIN question_fields AS qf2 ON FIND_IN_SET(qf2.id, qf1.questionYes) > 0
                WHERE qf1.id = '".$field_id."'
            ");
        } else {
            $data = DB::select("
                SELECT 
                   qf2.id AS question_id,
                   qf2.input AS question_name
                FROM question_fields AS qf1
                JOIN question_fields AS qf2 ON FIND_IN_SET(qf2.id, qf1.questionNo) > 0
                WHERE qf1.id = '".$field_id."'
            ");
        }
        
        // Prepare response data
        $response = array();
        $response['data'] = $data;
        
        // Return JSON response with question ID included
        return response()->json($response);
    }


    public function index(Request $request, $categories = '[]')
    {
        $categories = $categories ? json_decode($categories) : [];
        $category = QuestionCategory::whereNotIn('id', $categories)->orderBy('sequence')->first();
        $data = Question::where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();
        $categories = array_merge($categories, [$category->id]);       
        return view('fronts.survey.index', compact('data', 'category', 'categories'));
    }

    public function submit(Request $request)
    {   
        return redirect()->route('front.survey', ['categories' => $request->categories ?? '[]'])->with('success', 'The next proccess has been successfully.');
    }

    public function wizard(Request $request, $slug)
    {
        $category = QuestionCategory::where('slug', $slug)->first();
        return view('fronts.survey.wizard', compact('category', 'slug'));
    }

    public function review(Request $request, $slug, $visitId)
    {
        $screening_visitor = ScreeningVisitor::where('visitId',$visitId)->first();
        
        if($screening_visitor) {
            $category = QuestionCategory::where('slug', $slug)->first();

            
            // $data = Question::with([
            //     'fields.submition' => function($q) use($screening_visitor) {
            //         return $q->where('screening_visitor_id', $screening_visitor->id);
            //     }
            // ])
            // ->whereHas('fields.submition', function($q) use($screening_visitor){
            //     return $q->where('screening_visitor_id', $screening_visitor->id);
            // })
            // ->where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();

            $data = Submition::with([
                'field.question' => function ($q) use ($category) {
                    $q->where('category_id', $category->id)
                      ->where('status', 'active')
                      ->orderBy('sequence');
                }
            ])
            ->where('screening_visitor_id', $screening_visitor->donor_id)
            ->get();

            /* $data = Question::with([
                                        'fields.submition' => function($q) use($screening_visitor) {
                                            return $q->where('screening_visitor_id', $screening_visitor->donor_id);
                                        }
                                    ])
                                    ->join('question_fields', 'questions.id', '=', 'question_fields.question_id')
                                    ->whereHas('fields.submition', function($q) use($screening_visitor){
                                        return $q->where('screening_visitor_id', $screening_visitor->donor_id);
                                    })
                                    ->where('category_id', $category->id)
                                    ->where('status', 'active')
                                    ->orderBy('sequence')
                                    ->get(); */

            // echo "<pre>";print_r($data);die;

            // $questionFieldData = QuestionField::select('*')->get();
            
            return view('fronts.survey.review', compact('data', 'category', 'slug', 'visitId', 'screening_visitor'));    
        }
        return redirect('/')->with('error', 'fail to retrive review.');
    }

    public function single(Request $request, $slug, $visitId)
    {
        $category = QuestionCategory::where('slug', $slug)->first();
        $data = Question::where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();

        $screening_visitor = ScreeningVisitor::where('slug', $slug)
        ->where('visitId', $visitId)
        // ->whereDate('visit_datetime', date('Y-m-d'))
        ->first(); 

        if($queueStatus = getQueueStatus($visitId)) {
            $queueStatus->stage = $slug;
            $queueStatus->status = queuePendingStage( $slug ); //Pending
            $queueStatus->save();
        }
        
        // if(!$screening_visitor) {
        //     $screening_visitor = ScreeningVisitor::create([
        //         'donor_id'  =>  $donorId,
        //         'visitId'   =>  generateVisitId(),
        //         'visit_datetime'    =>  date('Y-m-d h:i:s'),
        //         'status'            =>  1,
        //         'current_index'     =>  null,
        //         'slug'              =>  $slug,
        //     ]);
        // }

        return view('fronts.survey.single', compact('slug', 'visitId', 'data', 'category', 'screening_visitor'));
    }

    public function singleSave(SingleSaveRequest $request, $slug, $visitId)
    {   
        $input = $request->all();

        if(isset($input['answers']) && $input['answers']) {
            foreach($input['answers'] as $answer) {
                $submition = Submition::updateOrCreate([
                    'question_id'           =>  isset($answer['question_id']) ? $answer['question_id'] : null,
                    'field_id'              =>  isset($answer['field_id']) ? $answer['field_id'] : null,
                    'screening_visitor_id'  =>  isset($answer['screening_visitor_id']) ? $answer['screening_visitor_id'] : null,
                ], [
                    'input'         =>  isset($answer['input']) ? $answer['input'] : null,
                    'form_content'  =>  isset($answer['form_content']) ? $answer['form_content'] : null,
                ]);
            }
        }

        if($queueStatus = getQueueStatus($visitId)) {
            $queueStatus->stage = $slug;
            $queueStatus->status = queueCompleteStage( $slug ); //Complete
            $queueStatus->save();
        }

        return redirect()->route('front.survey.single',['slug' => $slug, 'visitId' => $visitId])->with('success', 'The submit has been successfully.');
    }

    public function cjquestions(Request $request, $slug,$visitId)
    {
        // echo $visitId;die;
        //return $slug;
        $category = QuestionCategory::where('slug', $slug)->first();  
        // $questionfields = QuestionField::select('*')->first();
        // $questions = Question::select('*')->first();
        $questionFields = QuestionField::orderBy('id', 'desc')->get();

        // foreach($questionFields as $row)
        // {
        //     if(empty($row->question_id))
        //     {
        //         QuestionField::where("id",$row->id)->update(array('question_id'=>"1"));
        //     }
        // }
        // return "done";
        $questions = Question::orderBy('id', 'asc')->get();

        // $visitId = $formData['visitId'];
        $donorID = ScreeningVisitor::select('donor_id')->where('visitId',$visitId)->first();

        $donorIDCount = ScreeningVisitor::select('donor_id')->where('donor_id',$donorID->donor_id)->count();

        $donorLastVisit = ScreeningVisitor::select('visit_datetime')->where('donor_id',$donorID->donor_id)->orderBy('id','desc')->first();

        $visitDateTime = new DateTime($donorLastVisit->visit_datetime);
        $currentDateTime = new DateTime(); // Current date/time

        // Calculate the difference between the two dates
        $interval = $currentDateTime->diff($visitDateTime);

        // Get the difference in days
        $daysDifference = $interval->days;

        // echo "Days since last visit: " . $daysDifference;
// 
        // echo $donorLastVisit->visit_datetime;die;


        $givenDate = Carbon::parse($donorLastVisit->visit_datetime); // Replace '2023-01-01' with your actual date

        // Get today's date
        $today = Carbon::now();

        // Calculate the difference in months
        $monthsDifference = $givenDate->diffInMonths($today);


        $formgroupDonor = Donor::select('gender','kiosk_form_group','first_name','last_name')->where('id',$donorID->donor_id)->first();

        $getmediticationdata = ScreeningVisitor::select('donors.id','screening_visitors.visitId','physical_medication_details.medication','physical_medication_details.dosage','physical_medication_details.frequency','physical_medication_details.start_date','physical_medication_details.end_date','physical_medication_details.followup_date','physical_medication_details.deferral_type','physical_medication_details.comments','physical_medication_details.question_id')
                                ->join('donors','donors.id','screening_visitors.donor_id')
                                ->join('physical_medication_details','physical_medication_details.visitId','screening_visitors.visitId')
                                ->where('screening_visitors.donor_id',$donorID->donor_id)
                                ->get();

        // echo "<pre>";
        // print_r($donorIDCount);
        // print_r($daysDifference);
        // print_r($questionFields);
        // die;

        //return $questionFields;          
        //return $questions;                        

        /*            
        foreach($questions as $question)
        {
            foreach($questionFields as $questionField)
            {
                // if($questionField->question_id == $question->id)
                // {
                    // first step
                    if($donorIDCount == 1)
                    {
                        // doner gender
                        if($formgroupDonor->gender == 1 )
                        {
                            if($questionField->form_group == 1)
                            {
                                echo $questionField->input;
                            }
                        }   
                        else
                        {
                            if($questionField->form_group == 2)
                            {
                                echo $questionField->input;
                            }
                        }
                    }
                    else
                    {
                        if($monthsDifference > 4) {
                           
                            // doner gender
                            if($formgroupDonor->gender == 1 )
                            {
                                if($questionField->form_group == 5)
                                {
                                    echo $questionField->input;
                                }
                            }   
                            else
                            {
                                if($questionField->form_group == 6)
                                {
                                    echo $questionField->input;
                                }
                            }
                        }
                        else
                        {
                            // doner gender
                            if($formgroupDonor->gender == 1 )
                            {
                                if($questionField->form_group == 3)
                                {
                                    echo $questionField->input;
                                }
                            }   
                            else
                            {
                                if($questionField->form_group == 4)
                                {
                                    echo $questionField->input;
                                }
                            }
                        }
                    }
                // }
            }

        }  

        return "done"; */
        return view('fronts.survey.cjquestions', compact('category', 'slug','questions','questionFields','visitId','formgroupDonor','donorID','getmediticationdata','donorIDCount','daysDifference','monthsDifference'));
    }

    public function cjquestionssave(Request $request)
    {
        // Retrieve all the data submitted in the form
        $formData = $request->all();
        // echo "<pre>";print_r($formData);die;
        $visitId = $formData['visitId'];
        $slug = "medical-screening";

        $donorID = ScreeningVisitor::select('donor_id')->where('visitId',$visitId)->first();
        Submition::where('screening_visitor_id', $donorID->donor_id)->delete();
        // echo $donorID;die;

        // Process and store the form data
        // Example: Loop through each question and its corresponding answer and store them in the database
        foreach ($formData as $inputName => $answer) {
            // Check if the input name is related to an answer
            if (strpos($inputName, 'answer_') === 0) {
                // Extract question ID and field ID from the input name
                $inputParts = explode('_', $inputName);
                $questionId = $inputParts[1]; // Extract question ID
                $fieldId = null; // Initialize field ID

                // Check if field ID is present in the input name
                if (count($inputParts) > 2) {
                    $fieldId = end($inputParts); // Extract field ID
                }

                // Save the data to the database
                $surveyResponse = new Submition();
                $surveyResponse->question_id = $questionId;
                $surveyResponse->field_id = $fieldId;
                $surveyResponse->input = $answer;
                $surveyResponse->screening_visitor_id = $donorID->donor_id;
                // Additional processing if needed
                $surveyResponse->save();
                \Log::info('question save');
            }
        }
        // echo "<pre>";print_r($surveyResponse);
        // die;

        $surveyResponse = new MedicalScreening();
        $surveyResponse->visitId = $visitId;
        $surveyResponse->save();

        // $surveyResponse = new QueueStatus();
        // $surveyResponse->stage = 'medical-screening';
        // $surveyResponse->status = QueueStatus::COMPLETED_KIOSK_STAGE;
        // $surveyResponse->visitId = $visitId;
        // $surveyResponse->donor_id = $donorID->donor_id;
        // $surveyResponse->save();

         QueueStatus::updateOrCreate(
            ['visitId' => $visitId],
            [
                'stage' => 'medical-screening',
                'status' => QueueStatus::COMPLETED_KIOSK_STAGE,
                'donor_id' => $donorID->donor_id,
            ]
        );


        // Optionally, you can redirect the user to a success page or back to the form
        // return redirect()->route('queue.index')->with('success', 'Survey responses saved successfully!');
        return redirect()->route('donor.screening', ['slug' => $slug, 'visitId' => $visitId])->with('success', 'Survey responses saved successfully!');

    }

    public function surveydeferralsave(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $donorId = $request->input('donorId');
        if ($request->input('deferType') == 1) {
            Donor::where('id', $donorId)->update(['deferral_temporary' => 0, 'deferral_permanent' => 1]);
        } elseif ($request->input('deferType') == 2) {
            Donor::where('id', $donorId)->update(['deferral_temporary' => 1, 'deferral_permanent' => 0]);
            
            // Create a new DateTime object for the current date
            $currentDateTime = new DateTime();
            
            // Add deferralDays to the current date
            $deferralDays = $request->input('tempValue'); // Assuming you're using 'tempValue' for temporary deferral days
            $currentDateTime->modify('+' . $deferralDays . ' days');

            // Now use the modified date for your database operation
            $deferral = new Deferrals();            
            $deferral->donor_id = $donorId;
            $deferral->deferral_start = date("Y-m-d H:i:s");
            $deferral->deferral_end = $currentDateTime->format('Y-m-d H:i:s');
            $deferral->deferral_days = $deferralDays;
            $deferral->form_id = $request->form_id;
            $deferral->status = '0';
            $deferral->save();
        }
    }

}
