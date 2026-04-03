<?php

namespace App\Http\Controllers;
use App\Models\Collectionexceptionevent;
use App\Models\Collectionissuedetail;
use App\Models\Collectionissuelog;
use App\Models\ScheduleActivities;
use App\Models\IssueType;
use App\Models\Donor_result_parameters;
use App\Models\Donortestparameter;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Collectionevent;
use App\Models\City;
use App\Models\Donor;
use App\Models\DeferralCodeMatrix;
use App\Models\Country;
use App\Models\ScreeningVisitor;
use App\Models\Currency;
use App\Models\Setting;
use App\Models\State;
use App\Models\formGroup;
use App\Models\FormGroupForm;
use App\Models\Forms;
use App\Models\Donorcollectionissuetasklog;
use App\Models\User;
use App\Models\Role;
use App\Models\TrainingMaster;
use App\Models\TrainingDetail;
use App\Models\CollectionException;
use App\Models\CollectionExceptions;
use App\Models\CollectionEvents;
use App\Models\IssuecollectionException;
use App\Models\Tasks;
use App\Models\Deferrals;
use App\Models\Submition;
use App\Repositories\SettingRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laracasts\Flash\Flash;
use DB;
use DateTime;

class SettingController extends AppBaseController
{
    /**
     * @var SettingRepository
     */
    private $settingRepository;

    /**
     * SettingController constructor.
     *
     * @param  SettingRepository  $SettingRepository
     */
    public function __construct(SettingRepository $SettingRepository)
    {
        $this->settingRepository = $SettingRepository;
    }

    /**
     * @param  Request  $request
     * @return Application|Factory|View
     */

    public function saveAnswer(Request $request) {
        $value = $request->value;
        $id = $request->id;
        $comment = $request->comment;

        if ($value == 1) {
            $storeValue = 'yes';
        } else {
            $storeValue = 'no';
        }
        $submition = Submition::find($id);
        $submition->update([
            'input' => $storeValue,
            'comments' => $comment
        ]);

        $data['statusCode'] = 200;
        $data['message'] = 'Answer changed';
        return $this->sendResponse($data, 'success');
    }

    public function index(Request $request)
    {
        $setting = Setting::pluck('value', 'key')->toArray();
        $sectionName = ($request->get('section') === null) ? 'general' : $request->get('section');
        $states = $cities = [];
        if (isset($setting['country_id'])) {
            $states = getStates($setting['country_id']);
        }
        if (isset($states)) {
            $cities = getCities($states);
        }
        $countries = Country::toBase()->pluck('name', 'id');
        $currencies = Currency::toBase()->pluck('currency_name', 'id');

        return view("setting.$sectionName",
            compact('sectionName', 'setting', 'countries', 'states', 'cities', 'currencies'));
    }

    /**
     * @param  UpdateSettingRequest  $request
     * @return RedirectResponse
     */
    public function update(UpdateSettingRequest $request)
    {

        $id = Auth::id();
        $this->settingRepository->update($request->all(), $id);

        Flash::success(__('messages.flash.setting_update'));

        return Redirect::back();
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function getStates(Request $request)
    {
        $countryId = $request->get('settingCountryId');
        $data['state_id'] = getSettingValue('state_id');
        $data['states'] = State::where('country_id', $countryId)->toBase()->pluck('name', 'id')->toArray();

        return $this->sendResponse($data, __('messages.flash.states_retrieve'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function getCities(Request $request)
    {
        $state_id = $request->get('stateId');
        $data['city_id'] = getSettingValue('city_id');
        $data['cities'] = City::where('state_id', $state_id)->toBase()->pluck('name', 'id')->toArray();

        return $this->sendResponse($data, __('messages.flash.cities_retrieve'));
    }

    public function formgrouplist(Request $request)
    {
        $formgroups = formGroup::select('*')->orderBy('id','desc')->get();
        return view('form_group.formgrouplist',compact('formgroups'));
    }

    public function addformgroup()
    {
        $forms = Forms::select('form_name','id')->get();
        // echo "<pre>";print_r($forms);die;
        return view('form_group.addformgroup',compact('forms'));
    }

    // public function storeformgroup(Request $request)
    // {
    //     $input = $request->all();
    //     // echo "<pre>";print_r($input);die;
    //     $formgroup = new formGroup;
    //     $formgroup->form_group_name = $request->input('form_group_name');
    //     $formgroup->save();

    //     $formGroupId = $formgroup->id;

    //     // Loop through the forms and save records in the form_group_form table
    //     foreach ($request->input('forms') as $formId) {
    //         $formGroupForm = new FormGroupForm;
    //         $formGroupForm->form_group_id = $formGroupId;
    //         $formGroupForm->form_id = $formId;
    //         $formGroupForm->save();
    //     }
    //     // die;
    //     return redirect()->route('setting.formgrouplist')->with('success', 'Form Group added successfully');
    // }

    public function storeformgroup(Request $request)
    {
        $input = $request->all();

        $formgroup = new formGroup;
        $formgroup->form_group_name = $request->input('form_group_name');
        $formgroup->save();

        $formGroupId = $formgroup->id;

        // Loop through the forms and save records in the form_group_form table
        foreach ($request->input('forms') as $formId => $data) {
            // Check if 'id' key is set in the $data array
            $formId = isset($data['id']) ? $data['id'] : null;

            // Check if 'order' key is set in the $data array
            $order = isset($data['order']) ? $data['order'] : null;

            if ($formId !== null && $order !== null) {
                $formGroupForm = new FormGroupForm;
                $formGroupForm->form_group_id = $formGroupId;
                $formGroupForm->form_id = $formId;
                $formGroupForm->order = $order;
                $formGroupForm->save();
            }
        }


        return redirect()->route('setting.formgrouplist')->with('success', 'Form Group added successfully');
    }


    // public function editformgroup(Request $request,$id)
    // {
    //     $formgroup = FormGroup::find($id);

    //     // Check if the form group exists
    //     if (!$formgroup) {
    //         return redirect()->route('setting.formgrouplist')->with('error', 'Form group not found');
    //     }

    //     // Retrieve associated form IDs for the form group
    //     $formIdsInGroup = FormGroupForm::where('form_group_id', $id)->pluck('form_id')->toArray();

    //     // Retrieve all forms
    //     $forms = Forms::all(); // Assuming you have a "Form" model

    //     // Pass the data to the view
    //     return view('form_group.editformgroup', compact('formgroup', 'forms', 'formIdsInGroup'));
    // }

    public function editformgroup(Request $request, $id)
    {
        $formgroup = FormGroup::find($id);

        // Check if the form group exists
        if (!$formgroup) {
            return redirect()->route('setting.formgrouplist')->with('error', 'Form group not found');
        }

        // Retrieve associated form IDs and orders for the form group
        $formGroupForms = FormGroupForm::where('form_group_id', $id)->get();
        $formIdsInGroup = $formGroupForms->pluck('form_id')->toArray();
        $formOrders = $formGroupForms->pluck('order', 'form_id')->toArray();

        // Retrieve all forms
        $forms = Forms::all(); 

        // Pass the data to the view
        return view('form_group.editformgroup', compact('formgroup', 'forms', 'formIdsInGroup', 'formOrders'));
    }


    // public function updateformgroup(Request $request)
    // {
    //     $formGroupId = $request->input('id');
    //     $formIds = $request->input('forms');

    //     // Delete existing associations for the form group
    //     FormGroupForm::where('form_group_id', $formGroupId)->delete();

    //     // Insert new associations for the form group
    //     foreach ($formIds as $formId) {
    //         // echo $formId;
    //         FormGroupForm::create([
    //             'form_group_id' => $formGroupId,
    //             'form_id' => $formId,
    //         ]);
    //     }
    //     // die;
    //     // Update other attributes of the form group as needed
    //     $formGroup = FormGroup::find($formGroupId);
    //     $formGroup->form_group_name = $request->input('form_group_name');
    //     $formGroup->save();
    //     // die;
    //     return redirect()->route('setting.formgrouplist')->with('success', 'Form Group updated successfully');
    // }

    public function updateformgroup(Request $request)
    {
        // echo "<pre>";
        // print_r($request->all());
        $formGroupId = $request->input('id');
        $formData = $request->input('forms');
        
        // print_r($formData);

        // Delete only the existing associations that are not present in the updated form data
        $existingFormIds = FormGroupForm::where('form_group_id', $formGroupId)->pluck('form_id')->toArray();
        $formIdsToDelete = array_diff($existingFormIds, array_keys($formData));

        FormGroupForm::where('form_group_id', $formGroupId)
            ->whereIn('form_id', $formIdsToDelete)
            ->delete();

        // Insert new or update existing associations for the form group with order
        foreach ($formData as $data) {
            // Check if 'id' and 'order' are set
            if (isset($data['id']) && filled($data['order'])) {
                FormGroupForm::updateOrCreate(
                    ['form_group_id' => $formGroupId, 'form_id' => $data['id']], 
                    ['order' => $data['order']]
                );
            }
        }

        // die;
        // Update other attributes of the form group as needed
        $formGroup = FormGroup::find($formGroupId);
        $formGroup->form_group_name = $request->input('form_group_name');
        $formGroup->save();

        return redirect()->route('setting.formgrouplist')->with('success', 'Form Group updated successfully');
    }



    public function deleteformgroup(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:form_group,id',
        ]);

        $formgroup = formGroup::find($data['id']);

        // Check if the note exists
        if ($formgroup) {
            // Delete the note
            $formgroup->delete();

            return redirect()->route('setting.formgrouplist')->with('success', 'Form Group deleted successfully');
        }

        return redirect()->route('setting.formgrouplist')->with('error', 'Form Group not found');

    }

    public function traininglist(Request $request)
    {
        // echo "traininglist";die;
        $staffLists = User::select('*')->get();
        $formGroups = formGroup::select('*')->get();
        $trainingDatas = TrainingMaster::select('training_master.*','users.id as userId','users.first_name as userFname','users.last_name as userLname','createUser.first_name as createFname','createUser.last_name as createLname','form_group.form_group_name')
                        ->leftjoin('users','users.id','training_master.user_id')
                        ->leftjoin('users as createUser','createUser.id','training_master.created_by')
                        ->leftjoin('form_group','form_group.id','training_master.form_group_id')
                        ->orderBy('id','desc')
                        ->get();
        // echo "<pre>";print_r($trainingDatas);die;
        return view('training.traininglist',compact('staffLists','formGroups','trainingDatas'));
    }

    public function addtraining()
    {
        $staffLists = User::select('*')->get();
        $formGroups = formGroup::select('*')->get();
        return view('training.addtraining',compact('staffLists','formGroups'));
    }

    public function trainingstore(Request $request)
    {
        // echo "<pre>";print_r($request->all()); die;
        $request->validate([
            'staff_id' => 'required|integer',
            'form_group_id' => 'required|integer',
        ]);

        // Create a new instance of the TrainingMaster model
        $trainingMaster = new TrainingMaster();

        // Assign values to the model properties
        $trainingMaster->user_id = $request->input('staff_id');
        $trainingMaster->form_group_id = $request->input('form_group_id');
        $trainingMaster->created_by = Auth::id(); // Assuming you want to store the currently authenticated user's ID
        $trainingMaster->save();

        return redirect()->route('setting.traininglist')->with('success', 'Training added successfully');
        // You can add a success message or handle the response as needed
        // return response()->json(['message' => 'Training record stored successfully']);
    }
    
    public function showtraningdetails(Request $request, $id,$userId)
    {
        $trainingData = TrainingMaster::select('training_master.*',
            'training_detail.traning_status',
            'training_detail.qa_management_review',
            'training_detail.qa_review',
            'training_detail.id as trainingDetailId'
        )
        ->leftjoin('training_detail','training_detail.training_id','training_master.id')
        ->where('training_master.id', $id)
        ->orderBy('id','desc')
        ->get();

        $formGroupId = $trainingData[0]->form_group_id;
        $formGroupForms = FormGroupForm::distinct()->select('form_group_form.*', 'forms.form_name')
                        ->leftjoin('forms','forms.id','form_group_form.form_id')
                        ->where('form_group_id', $formGroupId)
                        ->get()
                        ->toArray();

        foreach($formGroupForms as $key => &$form) {
            $formId = $form['form_id'];
            $detail = TrainingDetail::where('form_id', $formId)->where('training_id', $id)->first();
            $arrayData = json_decode($detail, true);
            $form['status'] = empty($detail) ? 0 : $arrayData['traning_status'];
            $form['form_submission_id'] = empty($detail) ? 0 : $arrayData['form_submission_id'];
        }

        $userSubmissions = FormGroupForm::distinct()
            ->select('form_group_form.id',
                'form_submissions.user_id',
                'form_submissions.id as form_submissions_id')
            ->leftjoin('forms','forms.id','form_group_form.form_id')
            ->leftjoin('form_submissions', 'form_submissions.form_id', 'forms.id')
            ->where('form_group_id', $formGroupId)
            ->where('form_submissions.user_id', $userId)
            ->get()
            ->toArray();

        $formGroupForms = mergeArraysByCommonKey($formGroupForms, $userSubmissions, 'id');
        return view('training.showtraningdetails', compact('formGroupForms','id','userId','trainingData'));
    }


    public function trainingCred(Request $request,$type)
    {
        $userId = Auth::id();
        $title = 'Trainee Credentials';
        if($type == 1){
            $title = 'Trainee Completed Credentials';
        }
        $data = FormGroupForm::select('training_master.*',
            'training_detail.traning_status',
            'training_detail.qa_management_review',
            'training_detail.qa_review',
            'training_detail.id as trainingDetailId',
            // 'training_detail.traning_status as status',
            'training_detail.form_submission_id as form_submission_id',
            'form_group.form_group_name as form_group_name',
            'form_group_form.form_id',
             'forms.form_name')
                    ->leftjoin('forms','forms.id','form_group_form.form_id')
                    ->leftjoin('training_master','form_group_form.form_group_id','training_master.form_group_id')
                    ->leftjoin('training_detail', function($join) {
                        $join->on('training_detail.training_id', '=', 'training_master.id')
                             ->on('training_detail.form_id', '=','form_group_form.form_id');  // Another example condition
                    })
                    ->leftjoin('form_group','form_group.id','training_master.form_group_id')
                    // ->where('form_group_id', $formGroupId)
                    ->where('training_master.user_id', $userId)
                    ->get()
                    ->toArray();
                        $formGroupForms = [];
        foreach ($data as $item) {
            if($type == 1 && $item['traning_status'] !=1){
                continue;
            }
            $formGroupId = $item['form_group_id'];
        
            if (!isset($formGroupForms[$formGroupId])) {
                $formGroupForms[$formGroupId] = [
                    'form_group_id' => $formGroupId,
                    'data' => [],
                    'form_group_name' => $item['form_group_name'],
                ];
            }
        
            $formGroupForms[$formGroupId]['data'][] = $item;
        }
        return view('training.showtraningCreddetails', compact('formGroupForms','userId','title','type'));
    }
    
    public function showtraningdetailscompleted(Request $request, $id,$userId)
    {
        $trainingData = TrainingMaster::select('training_master.*',
            'training_detail.traning_status',
            'training_detail.qa_management_review',
            'training_detail.qa_review',
            'training_detail.id as trainingDetailId'
        )
        ->leftjoin('training_detail','training_detail.training_id','training_master.id')
        ->where('training_master.id', $id)
        ->orderBy('id','desc')
        ->get();

        $formGroupId = $trainingData[0]->form_group_id;
        $formGroupForms = FormGroupForm::distinct()->select('form_group_form.*', 'forms.form_name')
                        ->leftjoin('forms','forms.id','form_group_form.form_id')
                        ->where('form_group_id', $formGroupId)
                        ->get()
                        ->toArray();

        foreach($formGroupForms as $key => &$form) {
            $formId = $form['form_id'];
            $detail = TrainingDetail::where('form_id', $formId)->where('training_id', $id)->first();
            $arrayData = json_decode($detail, true);
            $form['status'] = empty($detail) ? 0 : $arrayData['traning_status'];
            $form['form_submission_id'] = empty($detail) ? 0 : $arrayData['form_submission_id'];
        }

        $userSubmissions = FormGroupForm::distinct()
            ->select('form_group_form.id',
                'form_submissions.user_id',
                'form_submissions.id as form_submissions_id')
            ->leftjoin('forms','forms.id','form_group_form.form_id')
            ->leftjoin('form_submissions', 'form_submissions.form_id', 'forms.id')
            ->where('form_group_id', $formGroupId)
            ->where('form_submissions.user_id', $userId)
            ->get()
            ->toArray();

        $formGroupForms = mergeArraysByCommonKey($formGroupForms, $userSubmissions, 'id');
        return view('training.showtraningdetailscompleted', compact('formGroupForms','id','userId','trainingData'));
    }

    // public function traningdetailsstore(Request $request)
    // {
    //     // echo "<pre>";
    //     // print_r($request->all());
    //     // die;

    //     $request->validate([
    //         'selectedForms' => 'required|array',
    //         'selectedForms.*' => 'integer',
    //         'training_id' => 'required|integer',
    //     ]);

    //     // Process the selected form IDs
    //     $selectedForms = $request->input('selectedForms');
    //     $trainingId = $request->input('training_id');

    //     // Your logic to process the selected forms and $trainingId goes here...

    //     // Example: Store the selected form IDs into your table
    //     foreach ($selectedForms as $formId) {
    //         TrainingDetail::create([
    //             'form_id' => $formId,
    //             'training_id' => $trainingId,
    //         ]);
    //     }
    //     return redirect()->route('setting.traininglist')->with('success', 'Data added successfully');
    // }

    public function traningdetailsstore(Request $request)
    {
        // echo "<pre>";
        // print_r($request->all());
        // die;
        // Debug: Uncomment the following line to see the submitted data
        // dd($request->all());

        $request->validate([
            'selectedForms' => 'required|array',
            'selectedForms.*' => 'integer',
            'training_id' => 'required|integer',
            'user_training_status' => 'required|array',  // Remove 'required' if the field is optional
            'qa_management_review' => 'required|array',
            'qa_review' => 'required|array',
        ]);

        // Process the selected form IDs and related values
        $selectedForms = $request->input('selectedForms');
        // print_r($selectedForms);
        $userTrainingStatus = $request->input('user_training_status', []);
        // print_r($userTrainingStatus);
        $qaManagementReview = $request->input('qa_management_review', []);
        $qaReview = $request->input('qa_review', []);
        // print_r($qaManagementReview);die;
        $trainingId = $request->input('training_id');
        $userId = $request->input('userId');

        // Debug: Uncomment the following lines to check the values
        // dd($selectedForms, $userTrainingStatus, $qaManagementReview, $trainingId);

        // Your logic to process the selected forms, user training status, and QA/Management review goes here...

        $allCompleted = collect($userTrainingStatus)->every(fn($value) => $value == 1);
        $allApproved = collect($qaManagementReview)->every(fn($value) => $value == 1);
        $qaAllApproved = collect($qaReview)->every(fn($value) => $value == 1);

        // If all are 1, perform a single query
        // Example: Store the selected form IDs along with user training status and QA/Management review

        foreach ($selectedForms as $index => $formId) {
            $data = [
                'form_id' => $formId,
                'training_id' => $trainingId,
                'user_id' => $userId,
                // If needed, you can add other fields here
            ];

            // Check if user_training_status and qa_management_review are provided for the current form
            if (isset($userTrainingStatus[$index])) {
                $data['traning_status'] = $userTrainingStatus[$index];
            }

            if (isset($qaManagementReview[$index])) {
                $data['qa_management_review'] = $qaManagementReview[$index];
            }

            if (isset($qaReview[$index])) {
                $data['qa_review'] = $qaReview[$index];
            }

            // Debug: Uncomment the following line to check the data before storing
            // dd($data);
            // echo "<pre>";print_r($data);die;
            TrainingDetail::create($data);
        }

        if ($allCompleted && $allApproved) {
            $user_training_status = User::find($userId);

            // Check if the note type exists
            if ($user_training_status) {
                // echo "CJCJCJCJif";die;
                $user_training_status->update([
                    'training_status' => '1',
                ]);
            }
            return redirect()->route('setting.traininglist')->with('success', 'User Traning Completed successfully');    
        }

        return redirect()->route('setting.traininglist')->with('success', 'Data added successfully');
    }

    public function collectionexception(Request $request)
    {
        // $collectionExceptions = CollectionException::select('*')->orderBy('id','desc')->get();
        $collectionExceptions = CollectionException::select(
                                    'collection_exception.id',
                                    'collection_exception.collection_exception_name',
                                    // 'collection_exception.collection_exception_rule',
                                    DB::raw('GROUP_CONCAT(forms.form_name) as form_names')
                                )
                                ->leftJoin('forms', function($join) {
                                    $join->on(DB::raw('FIND_IN_SET(forms.id, collection_exception.form_id)'), '>', DB::raw('0'));
                                })
                                ->groupBy('collection_exception.id')
                                ->orderBy('collection_exception.id', 'desc')
                                ->get();


        return view('setting.collection_exception.collection_exception',compact('collectionExceptions'));
    }

    public function addcollectionexception()
    {
        $forms = Forms::all();
        $roles = Role::select('*')->get();
        $collectionException = CollectionExceptions::select('*')->get();
        $collectionEvents = CollectionEvents::select('*')->get();
        $collection_Events = CollectionEvent::select('*')->get();
        $collectionissues = IssuecollectionException::select('*')->get();
        return view('setting.collection_exception.addcollectionexception',compact('forms','roles','collectionException','collectionEvents','collectionissues','collection_Events'));
    }

    public function getCollectionExceptions(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $eventId = $request->input('event_id');

        // Fetch collection exceptions based on the selected collection event
        $collectionExceptions = CollectionExceptions::where('collection_event_id', $eventId)->get();

        return response()->json(['data' => $collectionExceptions]);
    }


    public function storecollectionexception(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $request->validate([
            'collection_exception_name' => 'required|string|max:255',
            'forms' => 'array',
            'collectionissue_id' => 'array',
            'deferrals' => 'nullable|integer|in:0,1',
            'create_issue' => 'nullable|integer|in:0,1',
            'role_id_for_form_1' => 'nullable|integer',
            'role_id_for_form_2' => 'nullable|integer',
            'role_id_for_form_3' => 'nullable|integer',
            'role_id_for_form_4' => 'nullable|integer',
            'role_id_for_form_5' => 'nullable|integer',
            'role_id_for_issue' => 'nullable|integer',
            'collection_event_id' => 'nullable|integer',
            'super_soft_collection_exception_id' => 'nullable|integer',
        ], [
            'collection_exception_name.required' => 'The collection exception name is required.',
            'forms.required' => 'The forms field is required.',
            // 'collectionissue_id.required' => 'The issue field is required.',
            // Add more custom messages for each validation rule as needed
        ]);

        try {

            $deferral = null;
            
            if ($request->input('additionalType') == 2) {
                
                $deferral = new Deferrals();            
                
                $deferral->deferral_start = date("Y-m-d H:i:s");
                // $deferral->note_id = $addNote->id;

                // Add deferralDays to the current date
                $deferralDays = 10;
                // $deferralDays = $request->input('deferralDays');
                $currentDateTime = new DateTime();
                $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                $deferral->deferral_days = $deferralDays;
                $deferral->status = '0';
                $deferral->save();


            }
            elseif ($request->input('additionalType') == 3) {
                
                $deferral = new Deferrals();            
                $deferral->deferral_start = date("Y-m-d H:i:s");
                // $deferral->note_id = $addNote->id;
                
                $currentDateTime = new DateTime();
                $tomorrowDateTime = $currentDateTime->modify('+1000 day');
                $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');
                
                $deferral->deferral_days = '1000';
                $deferral->status = '0';
                $deferral->save();
            }

            // Create a new CollectionException instance
            $collectionException = new CollectionException();
            $collectionException->collection_exception_name = $request->input('collection_exception_name');
            $collectionException->associatedEvent = $request->input('associatedEvent');

            if($request->input('forms') != "" && $request->input('forms') != NULL){
                $formIds = implode(',', $request->input('forms'));
                $collectionException->form_id = $formIds;
            }

            if($request->input('forms') != "" && $request->input('forms') != NULL){
                $collectionissueIds = implode(',', $request->input('collectionissue_id'));
                $collectionException->collectionissue_id = $collectionissueIds;
            }

            $collectionException->role_id_for_form_1 = $request->input('role_id_for_form_1');
            $collectionException->role_id_for_form_2 = $request->input('role_id_for_form_2');
            $collectionException->role_id_for_form_3 = $request->input('role_id_for_form_3');
            $collectionException->role_id_for_form_4 = $request->input('role_id_for_form_4');
            $collectionException->role_id_for_form_5 = $request->input('role_id_for_form_5');
            $collectionException->role_id_for_issue = $request->input('role_id_for_issue');
            $collectionException->collection_event_id = $request->input('collection_event_id');
            $collectionException->super_soft_collection_exception_id = $request->input('super_soft_collection_exception_id');
            $collectionException->additionalType = $request->input('additionalType');
            $collectionException->description = $request->input('description');
            $collectionException->deferrals = $request->input('deferrals', 0);
            $collectionException->create_issue = $request->input('create_issue', 0);
            
            if ($deferral) {
                $collectionException->deferralId = $deferral->id;
            }

            // Save the CollectionException
            $collectionException->save();


            return redirect()->route('setting.collectionexception')->with('success', 'Collection Exception added successfully');
        } catch (\Exception $e) {
            session()->flash('error', 'Error adding Collection Exception: ' . $e->getMessage());
            return redirect()->route('setting.collectionexception')->with('error', 'Error adding Collection Exception: ' . $e->getMessage());
            // Redirect to a specific route where you want to display the error
            // return redirect()->route('error.route');
        }

        // return redirect()->route('setting.collectionexception')->with('success', 'Collection Exception added successfully');
    }

    public function editcollectionexception(Request $request,$id)
    {
        $collectionException = CollectionException::find($id);
        $forms = Forms::select('id','form_name')->get();
        $roles = Role::select('*')->get();
        $collectionExceptions = CollectionExceptions::select('*')->get();
        $collectionEvents = CollectionEvents::select('*')->get();
        $collectionissues = IssuecollectionException::select('*')->get();
        $collection_Events = CollectionEvent::select('*')->get();
        // echo "<pre>";print_r($collectionException);
        // echo "<pre>";print_r($collectionissues);
        // die;
        // Check if the note type exists
        if ($collectionException) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('setting.collection_exception.editcollectionexception', compact('collectionException','forms','roles','collectionExceptions','collectionEvents','collectionissues','collection_Events'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('setting.collectionexception')->with('error', 'Note type not found');
    }

    public function updatecollectionexception(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $request->validate([
            'collection_exception_name' => 'required|string|max:255',
            'forms' => 'array',
            // 'collection_exception_rule' => 'required|string|max:255',
            'deferrals' => 'nullable|integer|in:0,1',
        ]);

        try {

            if ($request->input('additionalTypevalue') != $request->input('additionalType')) {
                if ($request->input('additionalType') == 2) {
                    // Retrieve the existing deferral record
                    $deferral = Deferrals::find($request->input('deferralId'));
                    
                    // Check if a deferral record exists
                    if ($deferral) {
                        // Update deferral_start
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        
                        // Update deferral_end based on deferralDays
                        $deferralDays = 10;
                        $currentDateTime = new DateTime();
                        $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                        $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                        // Update deferral_days
                        $deferral->deferral_days = $deferralDays;
                        
                        // Save the updated record
                        $deferral->save();
                    }
                } elseif ($request->input('additionalType') == 3) {
                    // Retrieve the existing deferral record
                    $deferral = Deferrals::find($request->input('deferralId'));
                    
                    // Check if a deferral record exists
                    if ($deferral) {
                        // Update deferral_start
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        
                        // Update deferral_end to tomorrow's date
                        $currentDateTime = new DateTime();
                        $tomorrowDateTime = $currentDateTime->modify('+1000 day');
                        $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');
                        
                        // Update deferral_days
                        $deferral->deferral_days = '1000';
                        
                        // Save the updated record
                        $deferral->save();
                    }
                }
            }


            // Find the CollectionException by ID
            $collectionException = CollectionException::find($request->input('id'));

            // Check if the collection exception exists
            if (!$collectionException) {
                return redirect()->route('setting.collectionexception')->with('error', 'Collection Exception not found');
            }

            // Update the collection exception fields
            $updates = [
                'collection_exception_name' => $request->input('collection_exception_name'),
                'deferrals' => $request->has('deferrals') ? 1 : 0,
            ];

            //if ($request->input('forms') != "" && $request->input('forms') != NULL) {
                $updates['form_id'] = (is_array($request->input('forms'))) ? implode(',', $request->input('forms')) : '';
                $updates['collectionissue_id'] = (is_array($request->input('collectionissue_id'))) ? implode(',', $request->input('collectionissue_id')) : '';
            //}

            $collectionException->update($updates);

            $collectionException->associatedEvent = $request->input('associatedEvent');
            $collectionException->role_id_for_form_1 = $request->input('role_id_for_form_1');
            $collectionException->role_id_for_form_2 = $request->input('role_id_for_form_2');
            $collectionException->role_id_for_form_3 = $request->input('role_id_for_form_3');
            $collectionException->role_id_for_form_4 = $request->input('role_id_for_form_4');
            $collectionException->role_id_for_form_5 = $request->input('role_id_for_form_5');
            $collectionException->role_id_for_issue = $request->input('role_id_for_issue');
            $collectionException->collection_event_id = $request->input('collection_event_id');
            $collectionException->super_soft_collection_exception_id = $request->input('super_soft_collection_exception_id');
            $collectionException->additionalType = $request->input('additionalType');
            $collectionException->description = $request->input('description');
            $collectionException->create_issue = $request->has('create_issue') ? 1 : 0;
            $collectionException->save();
            
            return redirect()->route('setting.collectionexception')->with('success', 'Collection Exception updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('setting.collectionexception')->with('error', 'Error updating Collection Exception: ' . $e->getMessage());
        }
    }

    public function deletecollectionexception(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:collection_exception,id',
        ]);

        $collection_exception = CollectionException::find($data['id']);

        // Check if the note exists
        if ($collection_exception) {
            // Delete the note
            $collection_exception->delete();

            return redirect()->route('setting.collectionexception')->with('success', 'Collection exception deleted successfully');
        }

        return redirect()->route('setting.collectionexception')->with('error', 'Collection exception not found');

    }

    public function collectionissue(Request $request)
    {
        // $collectionissues = IssuecollectionException::select('*')->orderBy('id','desc')->get();
        // $collectionissues = IssuecollectionException::select(
        //                         'issue_collection_exception.id',
        //                         'issue_collection_exception.issue_collection_exception_name',
        //                         'issue_collection_exception.collection_event_id',
        //                         'issue_collection_exception.super_soft_collection_exception_id',
        //                         'issue_collection_exception.task_id',
        //                         'issue_collection_exception.role_id_for_task',
        //                         'issue_collection_exception.first_deviation',
        //                         'issue_collection_exception.second_deviation',
        //                         'roles.display_name as roleName'
        //                     )
        //                     ->addSelect(DB::raw('(SELECT GROUP_CONCAT(name) FROM tasks WHERE FIND_IN_SET(tasks.id, issue_collection_exception.task_id) > 0) as task_names'))
        //                     ->leftjoin('roles','roles.id','issue_collection_exception.role_id_for_task')
        //                     ->orderBy('issue_collection_exception.id', 'desc')
        //                     ->get();

        $collectionissues = IssuecollectionException::select(
                                'issue_collection_exception.id',
                                'issue_collection_exception.issue_collection_exception_name',
                                'issue_collection_exception.collection_event_id',
                                'issue_collection_exception.super_soft_collection_exception_id',
                                'issue_collection_exception.first_deviation',
                                'issue_collection_exception.second_deviation',
                            )
                            ->orderBy('issue_collection_exception.id', 'desc')
                            ->get();
        return view('setting.collectionissue.collectionissuelist',compact('collectionissues'));
    }

    public function addcollectionissue()
    {
        $tasks = Tasks::all();
        $roles = Role::select('*')->get();
        $collectionException = CollectionExceptions::select('*')->get();
        $collectionEvents = CollectionEvents::select('*')->get();
        $issueCollectionExceptions = CollectionException::select('*')->get();
        $collection_Events = CollectionEvent::select('*')->get();
        return view('setting.collectionissue.addcollectionissue',compact('tasks','roles','collectionException','collectionEvents','issueCollectionExceptions','collection_Events'));
    }

    public function storecollectionissue(Request $request)
    {
        //echo "<pre>";print_r($request->all());die;
        try {
            // Validate the incoming request data
            $request->validate([
                'issue_collection_exception_name' => 'required|string|max:255',
                // 'collection_event_id' => 'nullable|numeric',
                // 'super_soft_collection_exception_id' => 'nullable|numeric',
                // 'task_id' => 'required|array',
                // 'role_id_for_task' => 'required|numeric',
                'first_deviation' => 'required|numeric|min:0',
                //'second_deviation' => 'required|numeric|min:0',
            ]);

            $deferral = null;
            
            if ($request->input('additionalType') == 2) {
                
                $deferral = new Deferrals();            
                
                $deferral->deferral_start = date("Y-m-d H:i:s");
                // $deferral->note_id = $addNote->id;

                // Add deferralDays to the current date
                $deferralDays = 10;
                // $deferralDays = $request->input('deferralDays');
                $currentDateTime = new DateTime();
                $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                $deferral->deferral_days = $deferralDays;
                $deferral->status = '0';
                $deferral->save();


            }
            elseif ($request->input('additionalType') == 3) {
                
                $deferral = new Deferrals();            
                $deferral->deferral_start = date("Y-m-d H:i:s");
                // $deferral->note_id = $addNote->id;
                
                $currentDateTime = new DateTime();
                $tomorrowDateTime = $currentDateTime->modify('+1000 day');
                $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');
                
                $deferral->deferral_days = '1000';
                $deferral->status = '0';
                $deferral->save();
            }

            // Create a new IssuecollectionException instance and fill it with the validated data
            $issueCollectionException = new IssuecollectionException();
            $issueCollectionException->issue_collection_exception_name = $request->input('issue_collection_exception_name');
            $issueCollectionException->issue_collection_exception_type = $request->input('issue_collection_exception_type');
            $issueCollectionException->collection_event_id = $request->input('collection_event_id');
            // $issueCollectionException->super_soft_collection_exception_id = $request->input('super_soft_collection_exception_id');

            $issueCollectionException->issueCollectionException = $request->input('issueCollectionException');

            $issueCollectionException->additionalType = $request->input('additionalType');
            $issueCollectionException->description = $request->input('description');
            $issueCollectionException->additional_checkbox = $request->input('additional_checkbox', 0);

            //$taskIds = implode(',', $request->input('task_id'));
            $issueCollectionException->task_id = '';

            //$taskIds = implode(',', $request->input('role_id_for_task'));
            $issueCollectionException->role_id_for_task = '';
            
            $issueCollectionException->task_id_1 = $request->input('task_id_1');
            $issueCollectionException->task_id_2 = $request->input('task_id_2');
            $issueCollectionException->task_id_3 = $request->input('task_id_3');
            $issueCollectionException->task_id_4 = $request->input('task_id_4');
            $issueCollectionException->task_id_5 = $request->input('task_id_5');
            $issueCollectionException->task_id_6 = $request->input('task_id_6');
            $issueCollectionException->task_id_7 = $request->input('task_id_7');
            $issueCollectionException->task_id_8 = $request->input('task_id_8');
            $issueCollectionException->task_id_9 = $request->input('task_id_9');
            $issueCollectionException->task_id_10 = $request->input('task_id_10');
            $issueCollectionException->task_id_11 = $request->input('task_id_11');
            $issueCollectionException->task_id_12 = $request->input('task_id_12');
            $issueCollectionException->task_id_13 = $request->input('task_id_13');
            $issueCollectionException->task_id_14 = $request->input('task_id_14');
            $issueCollectionException->task_id_15 = $request->input('task_id_15');
            $issueCollectionException->task_id_16 = $request->input('task_id_16');
            $issueCollectionException->task_id_17 = $request->input('task_id_17');
            $issueCollectionException->task_id_18 = $request->input('task_id_18');
            $issueCollectionException->task_id_19 = $request->input('task_id_19');
            $issueCollectionException->task_id_20 = $request->input('task_id_20');          
            
            $issueCollectionException->role_id_for_task_1 = $request->input('role_id_for_task_1');
            $issueCollectionException->role_id_for_task_2 = $request->input('role_id_for_task_2');
            $issueCollectionException->role_id_for_task_3 = $request->input('role_id_for_task_3');
            $issueCollectionException->role_id_for_task_4 = $request->input('role_id_for_task_4');
            $issueCollectionException->role_id_for_task_5 = $request->input('role_id_for_task_5');
            $issueCollectionException->role_id_for_task_6 = $request->input('role_id_for_task_6');
            $issueCollectionException->role_id_for_task_7 = $request->input('role_id_for_task_7');
            $issueCollectionException->role_id_for_task_8 = $request->input('role_id_for_task_8');
            $issueCollectionException->role_id_for_task_9 = $request->input('role_id_for_task_9');
            $issueCollectionException->role_id_for_task_10 = $request->input('role_id_for_task_10');
            $issueCollectionException->role_id_for_task_11 = $request->input('role_id_for_task_11');
            $issueCollectionException->role_id_for_task_12 = $request->input('role_id_for_task_12');
            $issueCollectionException->role_id_for_task_13 = $request->input('role_id_for_task_13');
            $issueCollectionException->role_id_for_task_14 = $request->input('role_id_for_task_14');
            $issueCollectionException->role_id_for_task_15 = $request->input('role_id_for_task_15');
            $issueCollectionException->role_id_for_task_16 = $request->input('role_id_for_task_16');
            $issueCollectionException->role_id_for_task_17 = $request->input('role_id_for_task_17');
            $issueCollectionException->role_id_for_task_18 = $request->input('role_id_for_task_18');
            $issueCollectionException->role_id_for_task_19 = $request->input('role_id_for_task_19');
            $issueCollectionException->role_id_for_task_20 = $request->input('role_id_for_task_20');
            

            $issueCollectionException->first_deviation = $request->input('first_deviation');
            //$issueCollectionException->second_deviation = $request->input('second_deviation');
            $issueCollectionException->save();
            // die;
            return redirect()->route('setting.collectionissue')->with('success', 'Issue Collection Exception added successfully');
        } catch (\Exception $e) {
            $errorMessage = 'Error adding Issue Collection Exception: ' . $e->getMessage();
            session()->flash('error', $errorMessage);
            return redirect()->route('setting.collectionissue')->with('error', $errorMessage);
            // You can also log the exception for further analysis
            // Log::error($errorMessage);
        }
    }

    public function editcollectionissue(Request $request,$id)
    {
        $issueCollectionException = IssuecollectionException::find($id);
        $tasks = Tasks::select('*')->get();
        $forms = Forms::select('*')->get();
        
        $roles = Role::select('*')->get();
        $collectionExceptions = CollectionExceptions::select('*')->get();
        $collectionEvents = CollectionEvents::select('*')->get();
        $issue_Collection_Exceptions = CollectionException::select('*')->get();
        $collection_Events = CollectionEvent::select('*')->get();   
        // echo "<pre>";print_r($issueCollectionException);
        // echo "<pre>";print_r($issue_Collection_Exceptions);
        // die;

        // Check if the note type exists
        if ($issueCollectionException) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('setting.collectionissue.editcollectionissue', compact('forms', 'issueCollectionException','tasks','roles','collectionExceptions','collectionEvents','issue_Collection_Exceptions','collection_Events'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('setting.collectionissue')->with('error', 'Issue Collection not found');
    }

    public function updatecollectionissue(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $request->validate([
            'issue_collection_exception_name' => 'required|string|max:255',
            // 'task_id' => 'required|array',
        ]);

        try {

            if ($request->input('additionalTypevalue') != $request->input('additionalType')) {
                if ($request->input('additionalType') == 2) {
                    // Retrieve the existing deferral record
                    $deferral = Deferrals::find($request->input('deferralId'));
                    
                    // Check if a deferral record exists
                    if ($deferral) {
                        // Update deferral_start
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        
                        // Update deferral_end based on deferralDays
                        $deferralDays = 10;
                        $currentDateTime = new DateTime();
                        $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                        $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                        // Update deferral_days
                        $deferral->deferral_days = $deferralDays;
                        
                        // Save the updated record
                        $deferral->save();
                    }
                } elseif ($request->input('additionalType') == 3) {
                    // Retrieve the existing deferral record
                    $deferral = Deferrals::find($request->input('deferralId'));
                    
                    // Check if a deferral record exists
                    if ($deferral) {
                        // Update deferral_start
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        
                        // Update deferral_end to tomorrow's date
                        $currentDateTime = new DateTime();
                        $tomorrowDateTime = $currentDateTime->modify('+1000 day');
                        $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');
                        
                        // Update deferral_days
                        $deferral->deferral_days = '1000';
                        
                        // Save the updated record
                        $deferral->save();
                    }
                }
            }

            // Find the CollectionException by ID
            $issueCollectionException = IssuecollectionException::find($request->input('id'));

            // Check if the collection exception exists
            if (!$issueCollectionException) {
                return redirect()->route('setting.collectionissue')->with('error', 'Issue Collection Exception not found');
            }

            $additionalCheckboxValue = $request->has('additional_checkbox') ? 1 : 0;
            // echo $additionalCheckboxValue;die;
            // Update the collection exception fields
            $issueCollectionException->update([
                'issue_collection_exception_name' => $request->input('issue_collection_exception_name'),
                // 'task_id' => implode(',', $request->input('task_id')),
                // 'additional_checkbox' => $request->has('additional_checkbox') ? 1 : 0,
                // 'additional_checkbox' => $additionalCheckboxValue,
            ]);
            $issueCollectionException->additional_checkbox = $additionalCheckboxValue;
            if ($additionalCheckboxValue == 1) {
                $issueCollectionException->additionalType = $request->input('additionalType');
                $issueCollectionException->description = $request->input('description');
            } else {
                // If additional_checkbox is not checked, set additionalType and description fields to null or empty
                $issueCollectionException->additionalType = 0; // or ''
                $issueCollectionException->description = null; // or ''
            }
            // $issueCollectionException->additionalType = $request->input('additionalType');
            // $issueCollectionException->description = $request->input('description');
            $issueCollectionException->task_id_1 = $request->input('task_id_1');
            $issueCollectionException->task_id_2 = $request->input('task_id_2');
            $issueCollectionException->task_id_3 = $request->input('task_id_3');
            $issueCollectionException->task_id_4 = $request->input('task_id_4');
            $issueCollectionException->task_id_5 = $request->input('task_id_5');
            $issueCollectionException->task_id_6 = $request->input('task_id_6');
            $issueCollectionException->task_id_7 = $request->input('task_id_7');
            $issueCollectionException->task_id_8 = $request->input('task_id_8');
            $issueCollectionException->task_id_9 = $request->input('task_id_9');
            $issueCollectionException->task_id_10 = $request->input('task_id_10');
            $issueCollectionException->task_id_11 = $request->input('task_id_11');
            $issueCollectionException->task_id_12 = $request->input('task_id_12');
            $issueCollectionException->task_id_13 = $request->input('task_id_13');
            $issueCollectionException->task_id_14 = $request->input('task_id_14');
            $issueCollectionException->task_id_15 = $request->input('task_id_15');
            $issueCollectionException->task_id_16 = $request->input('task_id_16');
            $issueCollectionException->task_id_17 = $request->input('task_id_17');
            $issueCollectionException->task_id_18 = $request->input('task_id_18');
            $issueCollectionException->task_id_19 = $request->input('task_id_19');
            $issueCollectionException->task_id_20 = $request->input('task_id_20');          
            
            $issueCollectionException->role_id_for_task_1 = $request->input('role_id_for_task_1');
            $issueCollectionException->role_id_for_task_2 = $request->input('role_id_for_task_2');
            $issueCollectionException->role_id_for_task_3 = $request->input('role_id_for_task_3');
            $issueCollectionException->role_id_for_task_4 = $request->input('role_id_for_task_4');
            $issueCollectionException->role_id_for_task_5 = $request->input('role_id_for_task_5');
            $issueCollectionException->role_id_for_task_6 = $request->input('role_id_for_task_6');
            $issueCollectionException->role_id_for_task_7 = $request->input('role_id_for_task_7');
            $issueCollectionException->role_id_for_task_8 = $request->input('role_id_for_task_8');
            $issueCollectionException->role_id_for_task_9 = $request->input('role_id_for_task_9');
            $issueCollectionException->role_id_for_task_10 = $request->input('role_id_for_task_10');
            $issueCollectionException->role_id_for_task_11 = $request->input('role_id_for_task_11');
            $issueCollectionException->role_id_for_task_12 = $request->input('role_id_for_task_12');
            $issueCollectionException->role_id_for_task_13 = $request->input('role_id_for_task_13');
            $issueCollectionException->role_id_for_task_14 = $request->input('role_id_for_task_14');
            $issueCollectionException->role_id_for_task_15 = $request->input('role_id_for_task_15');
            $issueCollectionException->role_id_for_task_16 = $request->input('role_id_for_task_16');
            $issueCollectionException->role_id_for_task_17 = $request->input('role_id_for_task_17');
            $issueCollectionException->role_id_for_task_18 = $request->input('role_id_for_task_18');
            $issueCollectionException->role_id_for_task_19 = $request->input('role_id_for_task_19');
            $issueCollectionException->role_id_for_task_20 = $request->input('role_id_for_task_20');
            
            $issueCollectionException->issue_collection_exception_type = $request->input('issue_collection_exception_type');

            // $issueCollectionException->collection_event_id = $request->input('collection_event_id');
            // $issueCollectionException->super_soft_collection_exception_id = $request->input('super_soft_collection_exception_id');

            $issueCollectionException->issueCollectionException = $request->input('issueCollectionException');
            $issueCollectionException->collection_event_id = $request->input('collection_event_id');
            $issueCollectionException->first_deviation = $request->input('first_deviation');

            //$issueCollectionException->second_deviation = $request->input('second_deviation');
            
            $issueCollectionException->save();
            
            return redirect()->route('setting.collectionissue')->with('success', 'Issue Collection Exception updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('setting.collectionissue')->with('error', 'Error updating Collection Exception: ' . $e->getMessage());
        }
    }

    public function deletecollectionissue(Request $request,$id)
    {
       // $data = $request->validate([
       //      'id' => 'required|exists:issue_collection_exception,id',
       //  ]);

        $issueCollectionException = IssuecollectionException::find($id);

        // Check if the note exists
        if ($issueCollectionException) {
            // Delete the note
            $issueCollectionException->delete();

            return redirect()->route('setting.collectionissue')->with('success', 'Issue collection exception deleted successfully');
        }

        return redirect()->route('setting.collectionissue')->with('error', 'Issue collection exception not found');

    }

    public function collectionevent(Request $request)
    {
        $collectionevents = Collectionevent::select('*')->orderBy('id','desc')->get();
        return view('setting.collectionevent.list',compact('collectionevents'));
    }

    public function addcollectionevent(Request $request)
    {
        return view('setting.collectionevent.addcollectionevent');
    }

    public function storecollectionevent(Request $request)
    {
        $input = $request->all();

        $addCollectionevent = new Collectionevent;
        $addCollectionevent->name = $request->input('name');
        $addCollectionevent->save();

        return redirect()->route('setting.collectionevent')->with('success', 'Collection event added successfully');
    }

    public function editcollectionevent(Request $request,$id)
    {
        $collectionevent = Collectionevent::find($id);

        // Check if the note type exists
        if ($collectionevent) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('setting.collectionevent.editcollectionevent', compact('collectionevent'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('setting.collectionevent')->with('error', 'Note type not found');
    }

    public function updatecollectionevent(Request $request)
    {
        $data = $request->all();

        try {
            // Find the note type by ID
            $collectionevent = Collectionevent::find($request->id);

            // Check if the note type exists
            if ($collectionevent) {
                // Update the note type data
                $collectionevent->update([
                    'name' => $data['name'],
                    // Add other fields as needed
                ]);

                return redirect()->route('setting.collectionevent')->with('success', 'Collection event updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('setting.collectionevent')->with('error', 'Collection event not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('setting.collectionevent')->with('error', 'Error updating Collection event: ' . $e->getMessage());
        }
    }

    public function deletecollectionevent(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:collection_event,id',
        ]);

        $collectionevent = Collectionevent::find($data['id']);

        // Check if the note exists
        if ($collectionevent) {
            // Delete the note
            $collectionevent->delete();

            return redirect()->route('setting.collectionevent')->with('success', 'Collection event deleted successfully');
        }

        return redirect()->route('setting.collectionevent')->with('error', 'Collection event not found');
    }

    public function donortasklog(Request $request, $id, $visit_id, $task_log_id = '') {
        $donorcollection = Donorcollectionissuetasklog::select('donor_collection_issue_task_log.*','issue_collection_exception.issue_collection_exception_name','tasks.name as taskName','donors.first_name','donors.last_name')
        ->leftjoin('issue_collection_exception','issue_collection_exception.id','donor_collection_issue_task_log.collection_issue_id')
        ->leftjoin('tasks','tasks.id','donor_collection_issue_task_log.task_id')
        ->leftjoin('donors','donors.id','donor_collection_issue_task_log.donor_id')
        ->where('donor_collection_issue_task_log.id', $id)
        ->groupBy('donor_collection_issue_task_log.visit_id')
        ->orderby('donor_collection_issue_task_log.id','desc')
        ->first();

        $donorcollectionAll = Donorcollectionissuetasklog::select('donor_collection_issue_task_log.*','issue_collection_exception.issue_collection_exception_name','tasks.name as taskName','donors.first_name','donors.last_name')
        ->leftjoin('issue_collection_exception','issue_collection_exception.id','donor_collection_issue_task_log.collection_issue_id')
        ->leftjoin('tasks','tasks.id','donor_collection_issue_task_log.task_id')
        ->leftjoin('donors','donors.id','donor_collection_issue_task_log.donor_id')
        ->where('donor_collection_issue_task_log.visit_id', $visit_id)
        //->groupBy('donor_collection_issue_task_log.visit_id')
        //->orderby('donor_collection_issue_task_log.id','desc')
        ->get()->toArray();
        //dd($donorcollectionAll);

        $issueCollectionException = IssuecollectionException::select('issue_collection_exception.*','collection_exception.collection_exception_name','collection_event.name as collection_event_name','collection_exception.form_id')
                                    ->leftJoin('collection_exception','collection_exception.id','issue_collection_exception.issueCollectionException')
                                    ->leftJoin('collection_event','collection_event.id','issue_collection_exception.collection_event_id')
                                    ->whereIn('issue_collection_exception.id',array_column($donorcollectionAll, 'collection_issue_id'))
                                    ->first();
                                    //dd($issueCollectionException);

        if(!empty($donorcollection)){
            $donor = ScreeningVisitor::select('medical_screenings.*','donors.donorID as uniqueDonorID','donors.first_name','donors.last_name','screening_visitors.visit_datetime','donors.donor_status as applicant','donors.donor_status','donors.id as donorId')
                ->join('medical_screenings','medical_screenings.visitId','screening_visitors.visitId')
                ->join('donors','donors.id','screening_visitors.donor_id')
                ->where('screening_visitors.donor_id',$donorcollection->donor_id)
                ->latest()
                ->first();

            $tasks = Tasks::all();
            foreach($tasks as $task ) {
                $mapping = Donorcollectionissuetasklog::where(['task_id' => $task->id, 'visit_id' => $visit_id])->first();
                //$query = "SELECT * FROM form_submissions WHERE issue_id = '".$task->id."' and training_id = '".$id."' order by id desc limit 1";
                //$mapping = DB::select($query);
                $task->mapping = isset($mapping) ? $mapping : null;
            }

            $collectionexceptionissuedetails = Collectionexceptionevent::select('collection_exception_event.*','users.first_name','users.last_name')
                                            ->leftJoin('users','users.id','collection_exception_event.created_by')
                                            ->where('collection_exception_event.visitId',$visit_id)
                                            ->first();

            // fetch all logs
            $collectionexceptionissuedetailsall = Collectionexceptionevent::select('collection_exception_event.*','users.first_name','users.last_name')
                                            ->leftJoin('users','users.id','collection_exception_event.created_by')
                                            ->where('collection_exception_event.visitId',$visit_id)
                                            ->pluck('id')->toArray();

            $collectionissuelogs = Collectionissuelog::select('collection_issue_log.*','users.first_name','users.last_name')
                                    ->leftJoin('users','users.id','collection_issue_log.created_by')
                                    ->whereIn('collection_exception_event_id',$collectionexceptionissuedetailsall)
                                    ->get();

            $collectionissuedetail = Collectionissuedetail::select('*')
                                    ->where('collection_exception_event_id',$id)
                                    ->first();

            $doonorInfo = Collectionexceptionevent::select('collection_exception_event.*','screening_visitors.donor_id','donors.first_name','donors.last_name','collection_events.name as collectionEventsName','collection_exceptions.name as collectionExceptionsName','issue_collection_exception.issue_collection_exception_name')
                        ->leftJoin('screening_visitors','screening_visitors.visitId','collection_exception_event.visitId')
                        ->leftJoin('donors','donors.id','screening_visitors.donor_id')
                        ->leftJoin('collection_events','collection_events.id','collection_exception_event.collection_event_id')
                        ->leftJoin('collection_exceptions','collection_exceptions.id','collection_exception_event.super_soft_collection_exception')
                        ->leftJoin('issue_collection_exception','issue_collection_exception.id','collection_exception_event.collectionissue_id')
                        ->where('collection_exception_event.id',$id)
                        ->first();

            return view("setting.collectionissue.donortasklog", compact('issueCollectionException','tasks',
             'donor', 'collectionexceptionissuedetails', 'collectionissuelogs', 'collectionissuedetail', 'doonorInfo', 'id', 'donorcollectionAll'));
        }
        else{
            return abort('404');
        }
    }

    public function viewcollectionissue(Request $request,$id)
    {
        // echo $id;
        $issueCollectionException = IssuecollectionException::select('issue_collection_exception.*','collection_exception.collection_exception_name','collection_event.name as collection_event_name','collection_exception.form_id')
                                    ->leftJoin('collection_exception','collection_exception.id','issue_collection_exception.issueCollectionException')
                                    ->leftJoin('collection_event','collection_event.id','issue_collection_exception.collection_event_id')
                                    ->where('issue_collection_exception.id',$id)
                                    ->first();

        $tasks = Tasks::all();

        // echo "<pre>";print_r($issueCollectionException);
        // echo "<pre>";print_r($tasks);
        // die;
        return view("setting.collectionissue.viewcollectionissue",compact('issueCollectionException','tasks'));
    }

    public function body_parameters_list_ajax(Request $request)
    {
        $body_parameters_lists = Donortestparameter::select('*')
                                // ->orderBy('id','desc')
                                ->get();
        // return view('setting.bodyparameters.body_parameters_list',compact('body_parameters_lists'));
        return response()->json($body_parameters_lists);
    }

    public function body_parameters_list(Request $request)
    {
        $body_parameters_lists = Donortestparameter::select('*')->orderBy('id','desc')->get();
        return view('setting.bodyparameters.body_parameters_list',compact('body_parameters_lists'));
    }

    public function deferral_code_matrix(Request $request) {
        $data = DeferralCodeMatrix::where('is_active', '1')->latest()->get();
        return view('setting.deferral_code_matrix.list',compact('data'));
    }

    public function deferral_code_matrix_add(Request $request) {
        return view('setting.deferral_code_matrix.add');
    }

    public function deferral_code_matrix_edit($id, Request $request) {
        $code = DeferralCodeMatrix::find($id);
        return view('setting.deferral_code_matrix.edit', compact('code'));
    }

    public function deferral_code_matrix_update(Request $request) {
        $data = $request->validate([
            'deferral_code_name' => 'required',
            'deferral_type' => 'required',
            'lookback_period_in_days' => 'required',
            'sex_partner' => 'required',
            'cohabitants' => 'required',
            'hazardous' => 'required',
            'editId' => 'required',
        ]);

        DeferralCodeMatrix::where('id', $request->editId)->update([
            'deferral_code_name' => $request->deferral_code_name,
            'deferral_type' => $request->deferral_type,
            'lookback_period_in_days' => $request->lookback_period_in_days,
            'sex_partner' => $request->sex_partner,
            'cohabitants' => $request->cohabitants,
            'hazardous' => $request->hazardous, 
            'temporary_deferral_days' => $request->temporary_deferral_days, 
        ]);
        return redirect()->route('setting.deferral_code_matrix')->with('success', 'Deferral Code Matrix Updated Successfully');
    }

    public function deferral_code_matrix_store(Request $request) {
        $data = $request->validate([
            'deferral_code_name' => 'required',
            'deferral_type' => 'required',
            'lookback_period_in_days' => 'required',
            'sex_partner' => 'required',
            'cohabitants' => 'required',
            'hazardous' => 'required',
        ]);

        DeferralCodeMatrix::create($request->all());
        return redirect()->route('setting.deferral_code_matrix')->with('success', 'Deferral Code Matrix Added Successfully');
    }

    public function deferral_code_matrix_delete(Request $request) {
        $data = $request->validate([
            'id' => 'required',
        ]);
        $id = $request->id;

        $deferral = DeferralCodeMatrix::find($id);
        $deferral->is_active = '0';
        $deferral->save();
    }

    

    public function addbody_parameters(Request $request)
    {
        $scheduleActivities = ScheduleActivities::all();
        $roles = Role::all();
        $issueTypes = IssueType::all();
        $collectionissues = IssuecollectionException::select(
                                'issue_collection_exception.id',
                                'issue_collection_exception.issue_collection_exception_name',
                                'issue_collection_exception.collection_event_id',
                                'issue_collection_exception.super_soft_collection_exception_id',
                                'issue_collection_exception.first_deviation',
                                'issue_collection_exception.second_deviation',
                            )
                            ->orderBy('issue_collection_exception.id', 'desc')
                            ->get();
        return view('setting.bodyparameters.addbody_parameters',compact('scheduleActivities','roles','issueTypes','collectionissues'));
    }
    public function storebody_parameters(Request $request)
    {
        $input = $request->all();

        $body_parameter = new Donortestparameter;
        $body_parameter->parameter_name = $request->input('parameter_name');
        $body_parameter->min_value = $request->input('min_value');
        $body_parameter->max_value = $request->input('max_value');
        $body_parameter->expiry_day_duration = $request->input('expiry_day_duration');
        $body_parameter->deferral_type = $request->input('deferral_type');
        $body_parameter->temporary_deferral_duration = $request->input('temporary_deferral_duration');
        $body_parameter->scheduled_activity = $request->input('scheduled_activity');
        $body_parameter->scheduled_activity_role = $request->input('scheduled_activity_role');
        $body_parameter->issue_type = $request->input('issue_type');
        $body_parameter->result_type = $request->input('result_type');
        $body_parameter->save();

        if ($request->input('deferral_type') == 2) {
            // Retrieve the existing deferral record
            $deferral = Deferrals::find($request->input('deferralId'));
            
            // Check if a deferral record exists
            if ($deferral) {
                // Update deferral_start
                $deferral->deferral_start = date("Y-m-d H:i:s");
                
                // Update deferral_end based on deferralDays
                $deferralDays = $body_parameter->temporary_deferral_duration;
                $currentDateTime = new DateTime();
                $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                // Update deferral_days
                $deferral->deferral_days = $deferralDays;
                
                // Save the updated record
                $deferral->save();
            }
        }

        return redirect()->route('setting.body_parameters_list')->with('success', 'Body Parameters Added Successfully');
    }
    public function editbody_parameters(Request $request,$id)
    {
        $body_parameter = Donortestparameter::find($id);
        $scheduleActivities = ScheduleActivities::all();
        $roles = Role::all();
        $issueTypes = IssueType::all();
        $collectionissues = IssuecollectionException::select(
                                'issue_collection_exception.id',
                                'issue_collection_exception.issue_collection_exception_name',
                                'issue_collection_exception.collection_event_id',
                                'issue_collection_exception.super_soft_collection_exception_id',
                                'issue_collection_exception.first_deviation',
                                'issue_collection_exception.second_deviation',
                            )
                            ->orderBy('issue_collection_exception.id', 'desc')
                            ->get();
        // Check if the note type exists
        if ($body_parameter) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('setting.bodyparameters.editbody_parameters', compact('body_parameter','scheduleActivities','roles','issueTypes','collectionissues'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('setting.body_parameters_list')->with('error', 'Body Parameter not found');
    }
    public function updatebody_parameters(Request $request)
    {
        try {
            // Find the body parameter by ID
            $body_parameter = Donortestparameter::find($request->id);

            // Check if the body parameter exists
            if ($body_parameter) {
                // Update the body parameter data
                $body_parameter->parameter_name = $request->input('parameter_name');
                $body_parameter->min_value = $request->input('min_value');
                $body_parameter->max_value = $request->input('max_value');
                $body_parameter->expiry_day_duration = $request->input('expiry_day_duration');
                $body_parameter->deferral_type = $request->input('deferral_type');
                $body_parameter->temporary_deferral_duration = $request->input('temporary_deferral_duration');
                $body_parameter->scheduled_activity = $request->input('scheduled_activity');
                $body_parameter->scheduled_activity_role = $request->input('scheduled_activity_role');
                $body_parameter->issue_type = $request->input('issue_type');
                $body_parameter->result_type = $request->input('result_type');

                // Save the updated body parameter
                $body_parameter->save();

                if ($request->input('deferral_type') == 2) {
                    // Retrieve the existing deferral record
                    $deferral = Deferrals::find($request->input('deferralId'));
                    
                    // Check if a deferral record exists
                    if ($deferral) {
                        // Update deferral_start
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        
                        // Update deferral_end based on deferralDays
                        $deferralDays = $body_parameter->temporary_deferral_duration;
                        $currentDateTime = new DateTime();
                        $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                        $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                        // Update deferral_days
                        $deferral->deferral_days = $deferralDays;
                        
                        // Save the updated record
                        $deferral->save();
                    }
                }
                
                return redirect()->route('setting.body_parameters_list')->with('success', 'Body Parameter Updated Successfully');
            } else {
                // Handle the case where the body parameter is not found
                return redirect()->route('setting.body_parameters_list')->with('error', 'Body Parameter Not Found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('setting.body_parameters_list')->with('error', 'Error updating Body Parameter: ' . $e->getMessage());
        }
    }



    public function deletebody_parameters(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:donor_test_parameter,id',
        ]);

        $body_parameter = Donortestparameter::find($data['id']);

        // Check if the note exists
        if ($body_parameter) {
            // Delete the note
            $body_parameter->delete();

            return redirect()->route('setting.body_parameters_list')->with('success', 'Body Parameter Deleted Successfully');
        }

        return redirect()->route('setting.body_parameters_list')->with('error', 'Body Parameter Not Found');
    }

    public function donor_result_parameters_list(Request $request)
    {
        $donor_result_parameters_lists = Donor_result_parameters::select('*')->orderBy('id','desc')->get();
        return view('setting.donor_result_parameters.donor_result_parameters_list',compact('donor_result_parameters_lists'));
    }
    public function adddonor_result_parameters(Request $request)
    {
        return view('setting.donor_result_parameters.adddonor_result_parameters');
    }
    public function storedonor_result_parameters(Request $request)
    {
        $input = $request->all();

        $body_parameter = new Donor_result_parameters;
        $body_parameter->test_type = $request->input('test_type');
        $body_parameter->min_value = $request->input('min_value');
        $body_parameter->max_value = $request->input('max_value');
        $body_parameter->expected_result = $request->input('expected_result');
        $body_parameter->save();

        return redirect()->route('setting.donor_result_parameters_list')->with('success', 'Donor Result Parameters Added Successfully');
    }

}
