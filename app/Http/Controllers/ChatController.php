<?php

namespace App\Http\Controllers;

use App\Models\collectionScreeningForm;
use App\Models\DeviationSecond;
use App\Models\Donor;
use App\Models\DonorCollection;
use App\Models\InventoryForDonor;
use App\Models\PhlebotomyScreening;
use App\Models\QueueStatus;
use App\Models\ScreeningVisitor;
use App\Models\Setting;
use App\Services\ChatGPTService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    protected $chatGPTService;

    public function __construct(ChatGPTService $chatGPTService)
    {
        $this->chatGPTService = $chatGPTService;
    }

    public function ask(Request $request)
    {
        $deviation_id = $request->deviation_id;
        $check_content = $request->check_content;

        $deviation = DeviationSecond::where('id', $deviation_id)->first();

        // Check if we found a match and output it
        if (isset($deviation->visitId)) {
            $visitId = trim($deviation->visitId); // Remove any extra whitespace

            $station=["1"=>'Station 1'];
            $medicalScreeningData = ScreeningVisitor::select('users.last_name as userLastName', 'users.first_name as userFirstName','medical_screenings.*','donors.donorID as uniqueDonorID','donors.first_name','donors.last_name','screening_visitors.visit_datetime','donors.donor_status as applicant','donors.donor_status','donors.id as donorId')
                                    ->join('medical_screenings','medical_screenings.visitId','screening_visitors.visitId')
                                    ->leftjoin('users', 'users.id', 'medical_screenings.user_id')
                                    ->join('donors','donors.id','screening_visitors.donor_id')
                                    ->where('screening_visitors.visitId',$visitId)
                                    ->latest()
                                    ->first();
            // echo "<pre>";print_r($medicalScreeningData);die;
            $phlebotomyData = PhlebotomyScreening::select('*')
                ->where('phlebotomy_screenings.visitId', $visitId)
                ->first();

            if ($medicalScreeningData) {
                $donorCollection = DonorCollection::where('donor_id', $medicalScreeningData->donorId)->first();
            } else {
                $phlebotomyData = null;
                $donorCollection = null;
            }

            $phlebotomyData = PhlebotomyScreening::select('*')
                ->where('phlebotomy_screenings.visitId', $visitId)
                ->first();

            if(isset($medicalScreeningData->donorId)) {
                $donorCollection = DonorCollection::where('donor_id', $medicalScreeningData->donorId)->first();
            }
            // echo "<pre>";print_r($phlebotomyData);
            // echo "<pre>";print_r($donorCollection);
            // die;

            // Fetch default sentence to ask chatGPT in the end of content
            $fetchDefaultSentence = Setting::where('key', 'default_sentence')->first();

            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();

            $inventory = InventoryForDonor::where('visitId', $visitId)->first();

            $queueStatus = QueueStatus::where('visitId', $visitId)->first();

            $getAllEvents = collectionScreeningForm::where('visit_id', $visitId)->get();

            $question = '';

            $question .= view('deviation.collection_worksheet_data', compact('medicalScreeningData','visitId','phlebotomyData','donorCollection','station', 'collectionExceptionForms', 'inventory', 'queueStatus', 'getAllEvents'))."\r\n";
            $question .= view('deviation.deviation_simple', compact('deviation'))."\r\n\r\n";
            $question .= $fetchDefaultSentence->value."\r\n";
            $question .= $deviation->capa_prompt_testing;
            //$question .= 'Provide in html format';

            /* 
            $question .= '1) Donor name : '.$donorData->first_name.' '.$donorData->middle_name.' '.$donorData->last_name."\r\n";
            $question .= 'Birth Date : '.$donorData->date_of_birth."\r\n";
            $question .= 'During this phlebotomy:' .$question."\r\n";
            $question .= '2) ' .$phlebotomyData->created_at."\r\n";
            $question .= '3) had this deviation :' .$description."\r\n";
            $question .= 'we need to Create a CAPA'; */
            if(!empty($medicalScreeningData)){

                if($check_content == 'new_response'){
                    DeviationSecond::where('id', $deviation_id)->update(['chatgpt_question' => $question, 'second_response' => '']);
                    $answer = $this->chatGPTService->askQuestion($question, $deviation_id);
                }

                if($check_content == 'add_inputs'){
                    $newquestion = '';
                    $newquestion .= $deviation->chatgpt_response."\r\n";
                    $newquestion .= 'Keep previous capa process in this response'."\r\n";
                    $newquestion .= 'Make sure the CAPA has Fields to Fill for each subpoint in your plan.  i want a detailed plan specific to this issue showing us how we can resolve properly.'."\r\n";
                    $newquestion .= 'with random inputs and input names without submit button.';
                    /* $newquestion .= 'Use fields like 
Text,
Signature  (add signature pad with common class do not add script i have already just add with canvas tag class name called "signature-pad"),
Date ,
Radio ,
Etc.
with random input names
without submit button.'; */
                    $answer = $this->chatGPTService->askQuestion($newquestion, $deviation_id ,'yes');
                }
                return $answer;
            }
            else{
                return response()->json(['error' => 'No medical data found']);
            }
        }
        else {
            return response()->json(['error' => 'Visit id not found']);
        }
    }
}
