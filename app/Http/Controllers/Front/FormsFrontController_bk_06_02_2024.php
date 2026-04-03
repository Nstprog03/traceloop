<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use App\Models\FormSubmissionData;
use App\Models\AssociateForms;
use Illuminate\Http\Request;
use App\Models\Forms;
use App\Repositories\FormsRepository;
use App\Repositories\UserRepository;
use App\Repositories\ScheduleActivitiesRepository;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\Facades\Auth;
use App\Models\ScheduleActivities;
use App\Repositories\AssociateFormsRepository;

class FormsFrontController extends AppBaseController
{
    /* @var FormsRepository */
    private $formsRepository;

    /** @var ScheduleActivitiesRepository */
    private $scheduleActivitiesRepository;

    /** @var EquipmentRepository */
    private $equipmentRepository;

    /** @var UserRepository */
    private $userRepository;

    /** @var AssociateFormsRepository */
    private $associateFormsRepo;

    /**
     * constructor.
     *
     * @param  FormsRepository $formsRepo
     * @param  ScheduleActivitiesRepository $scheduleActivitiesRepo
     * @param  EquipmentRepository $equipmentRepo
     * @param  UserRepository $userRepo
     */
    public function __construct(FormsRepository $formsRepo, ScheduleActivitiesRepository $scheduleActivitiesRepo, EquipmentRepository $equipmentRepo, UserRepository $userRepo, AssociateFormsRepository $associateFormsRepository)
    {
        $this->formsRepository = $formsRepo;
        $this->scheduleActivitiesRepository = $scheduleActivitiesRepo;
        $this->equipmentRepository = $equipmentRepo;
        $this->userRepository = $userRepo;
        $this->associateFormsRepo = $associateFormsRepository;
    }

    public function index(Request $request, $form_id, $activity_id = null, $associate_form_id = null, $visitId = null)
    {
        $form = Forms::where('status', 1)->where('form_id', $form_id)->firstOrFail();
        $associatedForm = AssociateForms::with('collectionExceptions')->find($associate_form_id);
        if($associatedForm !== null) {
            $donor = getDonorId(null, $associatedForm->visitId);
            $donorName = $donor->donor->salution . ' ' . $donor->donor->first_name . ' ' . $donor->donor->middle_name . ' ' .  $donor->donor->last_name;
        } else {
            $donorName = null;
        }
        
        return view('fronts.forms', compact('form', 'activity_id', 'associate_form_id', 'associatedForm', 'donorName', 'visitId'));
    }

    public function submit(Request $request, $form_id)
    {
        // echo "<pre>";print_r($request->all());die;
        $form = Forms::with('scheduleActivities.equipements')->where('form_id', $form_id)->firstOrFail();

        $formSubmission = FormSubmission::create([
            'form_id' => $form->id,
            'user_id' => auth()->check() ? auth()->id() : null,
            'email' => $request->has('email') ? $request['email'] : null
        ]);

        if(!$formSubmission){
            return response()->json([
                'status' => false,
                'message' => __('Sorry, something went wrong.')
            ], 500);
        }

        // Get submitted form data values from request
        $form_data = $request->get('form_data');
        // echo "<pre>";print_r($form_data);
        // Save submitted Form data inputs values
        foreach ($form_data as $field_data){
            if ($field_data['type'] == 'signature' && $field_data['value'] != null) {
                $field_data['value'] = $this->saveBase64Image($field_data['value'], $formSubmission->id.'-'.$field_data['id']);
            }
            if ($field_data['type'] == 'checkbox' && is_array($field_data['value'])) {
                $field_data['value'] = json_encode($field_data['value']);

            }
            // echo $field_data['value'];
            FormSubmissionData::create([
                'form_submissions_id' => $formSubmission->id,
                'form_id' => $form_id,
                'field_id' => $field_data['id'],
                'field_type' => $field_data['type'],
                'field_value' => $field_data['value']
            ]);
        }
        die;
        //update the status of scheduleActivities after the submission of formData
        if($request->activity_id !== null) {
            $activity = ScheduleActivities::find($request->activity_id);

            if($activity) {
                $newValue = now()->format('Y-m-d H:m:s') . ', Schedule activity has been completed';

                $existingValue = $activity->last_completed;
                if($existingValue !== "") {
                    $updatedValue = $existingValue . ";" . $newValue;
                } else {
                    $updatedValue = $newValue;
                }
                
                $inputScheduleActivity = [
                    'checked_status' => 'completed',
                    'last_completed' => $updatedValue ."<br>",
                ];
                $this->scheduleActivitiesRepository->update($inputScheduleActivity, $activity->id);
            }
        }

        //associate form update the form_status and assign_to user
        if($request->associate_form_id !== null) {
            $qaUser = getQAUser();
            $associateForm = AssociateForms::find($request->associate_form_id);
            if($associateForm) {
                $input = [
                    'send_to_qa' => isset($qaUser) ? $qaUser->id : '',
                    'notes_by_nurse' => $request->notes_by_nurse ? $request->notes_by_nurse : '',
                    'form_status' => AssociateForms::SUBMITTED,
                    'notes_by_qa' => $request->notes_by_qa ? $request->notes_by_qa : '',
                ];

                $response = $this->associateFormsRepo->update($input, $associateForm->id);
            }
        }

        return response()->json([
            'status' => true,
            'message' => __('Thank you! The application was successfully submitted.')
        ]);
    }

    public function get($submission_id)
    {
        // echo $submission_id;
        $formSubmission = FormSubmission::with('submissionData')->where('id', $submission_id)->firstOrFail();
        // echo "<pre>";print_r($formSubmission);die;
        $formSubmissionData = $formSubmission->submissionData->groupBy('field_id')->toArray();
        $formData = Forms::where('id', $formSubmission->form_id)->firstOrFail();
        $formSettings = $formData['form_settings'];

        foreach ($formSettings as $key =>  $field){
            if(isset($formSubmissionData[$field['id']])){
                $formSettings[$key]['value'] = $formSubmissionData[$field['id']][0]['field_value'];
            }
            // 
            // && !is_array($formSettings[$key]['value']) && $this->isJson($formSettings[$key]['value'])
            if($field['type'] == 'checkbox'){
                $formSettings[$key]['value'] = json_decode($formSettings[$key]['value']);
            }
        }
        $formData['form_settings'] = $formSettings;
        return response()->json(compact('formData'));
    }

    private function isJson($string) {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
     }

    private function saveBase64Image($base64, $imageName)
    {
        $base64 = str_replace('data:image/png;base64,', '', $base64);
        $base64 = str_replace(' ', '+', $base64);
        $imageName = $imageName.'.'.'png';

        // Check if directory exists
        if (!\File::exists(public_path('storage/forms/signature'))) {
            // Create a directory
            \File::makeDirectory(public_path('storage/forms/signature'), 0775, true);
        }
        // Save file
        \File::put(public_path(). '/storage/forms/signature/' . $imageName, base64_decode($base64));

        //return file absolute URL
        return \URL::asset('storage/forms/signature/'.$imageName);
    }
}
