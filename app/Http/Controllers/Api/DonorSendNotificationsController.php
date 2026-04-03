<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\donorsSuperheroBio;
use App\Models\PhysicalScreening;
use App\Models\QueueStatus;
use App\Models\ScreeningVisitor;
use App\Notifications\AppointmentQuestionnaireNotification;
use App\Services\FcmService;
use App\Services\FirebaseService;
use Carbon\Carbon;
use Notification;

class DonorSendNotificationsController extends Controller
{
    public function checkDonorsQuestionaries(){
        $getAllDonors = donorsSuperheroBio::where('notification_sent', 0)->whereNotNull(['device_id', 'booking_date'])->get();

        foreach($getAllDonors as $singleDonors){
            $findInDonorsTable = Donor::with('fetchSumbitions')->where('email', $singleDonors->email)->first();

            // Email and database notification
            if(empty($findInDonorsTable)){
                $donorID =  strtoupper(Donor::generateDonorUniqueId());
                $getDonorId = Donor::create([
                    'donorID' => $donorID,
                    'status' => 1,
                    'email' => $singleDonors->email,
                    'phone' => $singleDonors->phone_number,
                    'image' => $singleDonors->image,
                    'gender' => 1
                ]);

                $visit_datetime = date('Y-m-d h:i:s');

                $visitId = generateVisitId();

                $stage = QueueStatus::KIOSK_STAGE;
                $stage_text = QueueStatus::PENDING_KIOSK_STAGE;

                ScreeningVisitor::create([
                    'donor_id'          =>  $getDonorId->id,
                    'visitId'           =>  $visitId,
                    'visit_datetime'    =>  $visit_datetime,
                    'status'            =>  1,
                    'current_index'     =>  -1,
                    'slug'              =>  $stage,
                ]);

                QueueStatus::create([
                    'stage'             =>  $stage,
                    'status'            =>  $stage_text,
                    'visitId'           =>  $visitId,
                    'visit_datetime'    =>  $visit_datetime,
                    'donor_id'          =>  $getDonorId->id ? $getDonorId->id : null,
                ]);

                $appointmentDate = Carbon::parse($singleDonors->booking_date)->format('m/d/Y');
                $questionnaireLink = route('front.survey.cjquestions',['slug' => 'kiosk', 'visitId' => $visitId]);

                $firebaseService = new FirebaseService();
                $response = $firebaseService->sendNotification(
                    $singleDonors->device_id,
                    'Complete Your Questionnaire',
                    'Your appointment is scheduled for ' . $appointmentDate . '. Complete your questionnaire now!',
                    [
                        'screen' => 'questionnaire',
                        'url' => route('front.survey.cjquestions',['slug' => 'kiosk', 'visitId' => $visitId]),
                    ]
                );

                Notification::route('mail', $singleDonors->email) // The email you want to send to
                    ->notify(new AppointmentQuestionnaireNotification($appointmentDate, $questionnaireLink));

                donorsSuperheroBio::where('id', $singleDonors)->update(['notification_sent' => 1]);
                
                return $response;
            }
        }
    }
}
