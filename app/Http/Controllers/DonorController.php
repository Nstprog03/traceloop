<?php

namespace App\Http\Controllers;

use App\Models\Collectionexceptionevent;
use App\Models\Deviation;
use App\Models\Deviationdetail;
use App\Models\Deviationlog;
use App\Models\DonorSampleMaster;
use App\Models\donorsProfileLog;
use App\Models\Forms;
use App\Models\Formsignature;
use App\Models\FormSubmission;
use App\Models\FormSubmissionData;
use App\Models\PhysicalScreening;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\QuestionField;
use App\Models\SampleInventory;
use App\Models\Submition;
use Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Http\Requests\CreateDonorRequest;
use App\Http\Requests\UpdateServicesRequest;
use App\Models\Donortesttasklog;
use App\Models\Tasks;
use App\Models\Donor_lab_result_log;
use App\Models\SsnSearchbugResults;
use App\Models\Appointment;
use App\Models\Donor;
use App\Models\PhysicalNotes;
use App\Models\PhysicalNotesType;
use App\Repositories\DonorRepository;
use App\Models\AssociateForms;
use App\Models\Media;
use App\Models\DonorNote;
use App\Models\InventoryForDonor;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Laracasts\Flash\Flash;
use App\Models\MedicalScreening;
use App\Models\Issue;
use App\Models\NoteType;
use App\Models\IssueType;
use App\Models\FieldsList;
use App\Models\CheckIn;
use App\Models\Deferrals;
use App\Models\ScreeningVisitor;
use App\Models\QueueStatus;
use DateTime;
use App\Models\Zipcode;
use App\Models\Street;
use App\Models\NddrCdcsViolation;
use App\Models\PanelTesting;
use App\Models\PhysicalMedicationDetails;
use phpseclib3\Net\SFTP;
use App\Models\Manifestresultssftp;
use App\Models\DonorResultParameter;
use App\Models\PhlebotomyScreening;
use App\Models\Donortestparameter;
use App\Models\ScheduleActivities;
use App\Models\Donorcollectionissuetasklog;
use App\Models\IssuecollectionException;
use App\Models\DeferralCodeMatrix;
use App\Models\DonorActiveForm;

class DonorController extends AppBaseController {
    private $servicesRepository;

    public function random_create_donor(Request $request)
    {
        $stages = $request->stage??[];
        $donorid = $request->donor;
        // echo "random_create_donor";
        $this->servicesRepository->random_create_donor($stages, $donorid);
    }

    public function __construct(DonorRepository $servicesRepo) {
        $this->servicesRepository = $servicesRepo;
    }

    public function index() {
        return view('donor.index');
    }

    public function list() {
        return view('donor.indexlist');
    }

    public function create() {
        // echo "CJ";die;
        // $checkNDDRStatus = [
        //     "DonorIdNumber"=>'46512346513245456132',
        //     "DonorIdTypeInd"=> "SSN",
        //     "SiteCode"=> "1663"
        // ];
        // $NDDRCheck = app("restapi")->http()->post("/api/v1/nddr/inquiry/id",$checkNDDRStatus);
        // $NDDRChecks = $NDDRCheck->json();
        // if($NDDRCheck->successful()){
        //     // $input['nddr_status'] = $NDDRCheck['inquiryResult'];
        //     // $input['nddr_data'] = json_encode($NDDRChecks);
        //     // $this->servicesRepository->store($input);
        // } else {
        //     echo $NDDRChecks['errors']['donorIdNumber'][0];exit;
        //     dd($NDDRChecks['errors']['donorIdNumber']);
        // }
        $getEthnicity = $this->servicesRepository->getEthnicity();
        $getLanguage = $this->servicesRepository->getLanguage();
        $getDonorprogram = $this->servicesRepository->getDonorprogram();
        $getSaluation = $this->servicesRepository->getSaluation();
        $getAllergies = $this->servicesRepository->getAllergies();
        $getdocumentType = $this->servicesRepository->getdocumentType();
        $zipcodes = Zipcode::select('*')->orderBy('id','desc')->get();
        $blacklistedZipcodes = Zipcode::pluck('zipcode')->toArray();

        $blacklistedStreetNumbers = Street::pluck('street_no')->toArray();
        $blacklistedStreetNames = Street::pluck('street_name')->toArray();
        $blacklistedStreetZipcode = Street::pluck('street_zipcode')->toArray();
        // echo "<pre>";print_r($blacklistedStreetNumbers);
        // echo "<pre>";print_r($blacklistedStreetNames);
        // die;

        return view('donor.createdonor', compact('getdocumentType','getLanguage','getDonorprogram','getEthnicity','getSaluation','getAllergies','zipcodes','blacklistedZipcodes','blacklistedStreetNumbers','blacklistedStreetNames','blacklistedStreetZipcode'));
    }

    public function donorLogin(Request $request) {
        $donorId = $request->donorId;
        $user = Donor::find($donorId);

        if ($user) {
            Auth::guard('donors')->login($user);
            return response()->json(['user' => 1], 200);
            //select('forms.*', 'donor_active_form.id')->leftJoin('forms', 'forms.id', 'donor_active_form.form_id')
            //$form = Donor::where('donor_active_form.donor_id', Auth::guard('donors')->user()->id)->where('donor_active_form.isActive', 'Yes')->first();
            /*if(!empty($form)) {
                return response()->json(['user' => 1], 200);
            } else {
                return response()->json(['user' => 0], 200);
            }*/
        } else {
            return response()->json(['user' => 0], 200);
        }
    }

    public function store(CreateDonorRequest $request) {
        $input = $request->all();
        $validatedData = $request->validate([
            'ssn_passport_number' => [
                'required',
                'regex:/^\d{3}-\d{2}-\d{4}$/',
                'unique:donors,ssn_passport_number'
            ],
            'ssn_passport_number_confirmation' => [
                'required',
                'regex:/^\d{3}-\d{2}-\d{4}$/',
                'same:ssn_passport_number'
            ],
            'date_of_birth' => 'required|date|before:today',
        ], [
            'ssn_passport_number.required' => 'Document number is required.',
            'ssn_passport_number.regex' => 'Document number must be in the format XXX-XX-XXXX.',
            'ssn_passport_number_confirmation.required' => 'Confirmation document number is required.',
            'ssn_passport_number_confirmation.regex' => 'Confirmation document number must be in the format XXX-XX-XXXX.',
            'ssn_passport_number_confirmation.same' => 'Confirmation document number must match the document number.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.date' => 'Date of birth must be a valid date.',
            'date_of_birth.before' => 'Date of birth must be before today.',
        ]);
        // echo "<pre>";print_r($input);die;
        $blacklistedZipcodes = Zipcode::pluck('zipcode')->toArray();
        $blacklistedStreetNumbers = Street::pluck('street_no')->toArray();
        $blacklistedStreetNames = Street::pluck('street_name')->toArray();
        $blacklistedStreetZipcode = Street::pluck('street_zipcode')->toArray();

        $streetNoInBlacklist = in_array($input['street_no'], $blacklistedStreetNumbers);
        $streetNameInBlacklist = in_array($input['street_name'], $blacklistedStreetNames);

        if ($streetNoInBlacklist && $streetNameInBlacklist) {
            Flash::error('This Street No. and Street Name are not allowable.');
            return back()->withInput();
        }

        if (!in_array($input['zip'], $blacklistedZipcodes)) {
            // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
            Flash::error('This zipcode is not allowable.');
            return back()->withInput();
        }

        // if (!in_array($input['zip'], $blacklistedStreetZipcode)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This zipcode is not allowable.');
        //     return back()->withInput();
        // }


        // if (in_array($input['street_no'], $blacklistedStreetNumbers)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This Street No is not allowable.');
        //     return back()->withInput();
        // }

        // if (in_array($input['street_name'], $blacklistedStreetNames)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This Street Name is not allowable.');
        //     return back()->withInput();
        // }
        // Print the date of birth for debugging
        // echo 'Date of Birth: ' . $validatedData['date_of_birth'] . '<br>';

        // Get the current date for comparison
        $currentDate = Carbon::now();
        // echo 'Current Date: ' . $currentDate->toDateString() . '<br>';

        // Calculate the age
        $dateOfBirth = Carbon::parse($validatedData['date_of_birth']);
        $age = $dateOfBirth->diffInYears($currentDate);

        // Print the age for debugging
        // echo 'Calculated Age: ' . $age;
        // die;

        if ($age < 18 || $age > 72) {
            $input['deferral_permanent'] = 1;
        }
        else {
            $input['deferral_permanent'] = 0;
        }
        $this->servicesRepository->store($input);
        // die;
        // $checkNDDRStatus = [
        //     "DonorIdNumber"=>$input["ssn_passport_number"],
        //     "DonorIdTypeInd"=> "SSN",
        //     "SiteCode"=> "1663"
        // ];
        // $NDDRCheck = app("restapi")->http()->post("/api/v1/nddr/inquiry/id",$checkNDDRStatus);
        // $NDDRChecks = $NDDRCheck->json();
        // if($NDDRCheck->successful()){
        //     $input['nddr_status'] = $NDDRCheck['inquiryResult'];
        //     $input['nddr_data'] = json_encode($NDDRChecks);
        //     $this->servicesRepository->store($input);
        //     Flash::success(__('messages.flash.donor_create'));
        // } else {
        //     if(isset($NDDRChecks['errors']['donorIdNumber'][0])){
        //         Flash::error($NDDRChecks['errors']['donorIdNumber'][0]);
        //     }
        //     if(isset($NDDRChecks['errors']['DonorIdTypeInd'][0])){
        //         Flash::error($NDDRChecks['errors']['DonorIdTypeInd'][0]);
        //     }
        //     if(isset($NDDRChecks['errors']['SiteCode'][0])){
        //         Flash::error($NDDRChecks['errors']['SiteCode'][0]);
        //     }
        //     return back()->withInput();
        // }

        // $apiEndpoint = "/search.aspx";
        // $queryParams = [
        //     'CO_CODE' => '3453167',
        //     'PASS' => 'H4z865i3$1',
        //     'TYPE' => 'api_ssnn',
        //     'SSN' => '123-45-6789',
        //     'LANME' => 'Baker',
        //     'FORMAT' => 'JSON',
        // ];

        // $response = app("restapi")->http()->get($apiEndpoint, $queryParams);

        // // Define the API endpoint and parameters
        // $apiBaseUrl = "https://data.searchbug.com/api";
        // $apiEndpoint = "/search.aspx";
        // $apiUrl = "{$apiBaseUrl}{$apiEndpoint}";

        // $apiParams = [
        //     'CO_CODE' => '3453167',
        //     'PASS' => 'H4z865i3$1',
        //     'TYPE' => 'api_ssnn',
        //     'SSN' => '123-45-6789',
        //     'LANME' => 'Baker',
        //     'FORMAT' => 'JSON',
        // ];

        // // Construct the full URL with query parameters
        // $fullUrl = $apiUrl . '?' . http_build_query($apiParams);

        // // Initialize cURL session
        // $ch = curl_init();

        // // Set cURL options
        // curl_setopt($ch, CURLOPT_URL, $fullUrl);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // // Execute cURL session and get the response
        // $response = curl_exec($ch);

        // // Check for cURL errors
        // if (curl_errno($ch)) {
        //     // Handle cURL errors
        //     echo 'cURL error: ' . curl_error($ch);
        // } else {
        //     // Process the API response
        //     $responseData = json_decode($response, true);

        //     // Check and handle the API response as needed
        //     if ($responseData) {
        //         // API call was successful
        //         // Process $responseData as needed
        //         print_r($responseData);
        //     } else {
        //         // API call failed or response is not in JSON format
        //         echo 'Invalid API response';
        //     }
        // }

        // // Close cURL session
        // curl_close($ch);


        // echo "<pre>";print_r($ch);
        // die;
        return redirect(route('donor.list'));
    }

    public function searchBugApi(Request $request) {
        // echo "<pre>";print_r($request->all());die;
        // Define the API endpoint and parameters
        $apiBaseUrl = "https://data.searchbug.com/api";
        $apiEndpoint = "/search.aspx";
        $apiUrl = "{$apiBaseUrl}{$apiEndpoint}";

        // Get data from the request
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');
        $ssnPassportNumber = $request->input('ssn_passport_number');

        $apiParams = [
            'CO_CODE' => '12677750',
            'PASS' => 'Denish999$',
            'TYPE' => 'api_ssnn',
            'SSN' => $ssnPassportNumber,
            'LNAME' => $lastName,
            // 'FNAME' => $firstName,
            'FORMAT' => 'JSON',
        ];

        // Manually build the query string, including empty values
        $fullUrl = $apiUrl . '?' . http_build_query($apiParams, '', '&');
        // echo $fullUrl;
        // die;

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $fullUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // Execute cURL session and get the response
        $response = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            // Handle cURL errors
            echo 'cURL error: ' . curl_error($ch);
        } else {
            // Process the API response
            $responseData = json_decode($response, true);

            if ($responseData) {
                return response()->json(['success' => true, 'data' => $responseData]);
            } else {
                // API call failed or response is not in JSON format
                return response()->json(['success' => false, 'message' => 'Invalid API response']);
            }

            // Check and handle the API response as needed
            // if ($responseData) {
            //     // API call was successful
            //     // Process $responseData as needed
            //     print_r($responseData);
            // } else {
            //     // API call failed or response is not in JSON format
            //     echo 'Invalid API response';
            // }
        }

        // Close cURL session
        curl_close($ch);
    }

    /**
     * Show the form for editing the specified donor.
     */
    public function edit(Donor $donor) {
        // echo "<pre>";print_r($donor);
        $nddr_cdcs_violationData = NddrCdcsViolation::select('*')->where('ssn', $donor->ssn_passport_number)->where('donorID',$donor->id)->first();
        // echo "<pre>";print_r($nddr_cdcs_violationData);die;
        $getEthnicity = $this->servicesRepository->getEthnicity();
        $getLanguage = $this->servicesRepository->getLanguage();
        $getDonorprogram = $this->servicesRepository->getDonorprogram();
        $getSaluation = $this->servicesRepository->getSaluation();
        $getAllergies = $this->servicesRepository->getAllergies();
        $getdocumentType = $this->servicesRepository->getdocumentType();
        $blacklistedZipcodes = Zipcode::pluck('zipcode')->toArray();
        $blacklistedStreetNumbers = Street::pluck('street_no')->toArray();
        $blacklistedStreetNames = Street::pluck('street_name')->toArray();
        $blacklistedStreetZipcode = Street::pluck('street_zipcode')->toArray();
        return view('donor.edit', compact('getdocumentType','donor','getLanguage','getDonorprogram','getEthnicity','getSaluation','getAllergies','nddr_cdcs_violationData','blacklistedZipcodes','blacklistedStreetNumbers','blacklistedStreetNames','blacklistedStreetZipcode'));
    }

    /**
     * Update the specified Services in storage.
     */
    public function update(Request $request, Donor $donor) {
        $request->validate([
            'first_name'=>'required',
            'last_name'=>'required',
            'date_of_birth'=>'required',
            'email' => [
                'required',
                'email',
                Rule::unique('donors', 'email')->ignore($request->route('donor'), 'id'),
            ],
            'phone' => [
                'required',
                Rule::unique('donors', 'phone')->ignore($request->route('donor'), 'id'),
            ],
            //'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'country'=>'required',
            'zip'=>'required',
            'gender'=>'required',
            'ethnicity_id'=>'required',
            'donor_program_id'=>'required',
            'language_id'=>'required',
        ]);

        $input = $request->all();
        // echo "<pre>";print_r($input);die;
        $blacklistedZipcodes = Zipcode::pluck('zipcode')->toArray();
        $blacklistedStreetNumbers = Street::pluck('street_no')->toArray();
        $blacklistedStreetNames = Street::pluck('street_name')->toArray();
        $blacklistedStreetZipcode = Street::pluck('street_zipcode')->toArray();

        // if (!in_array($input['zip'], $blacklistedStreetZipcode)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This zipcode is not allowable.');
        //     return back()->withInput();
        // }

        if (!in_array($input['zip'], $blacklistedZipcodes)) {
            // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
            Flash::error('This zipcode is not allowable.');
            return back()->withInput();
        }

        // if (!in_array($input['street_no'], $blacklistedStreetNumbers)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This Street No is not allowable.');
        //     return back()->withInput();
        // }

        // if (!in_array($input['street_name'], $blacklistedStreetNames)) {
        //     // Zipcode is not in the blacklisted list, display an error message and do not proceed with form submission
        //     Flash::error('This Street Name is not allowable.');
        //     return back()->withInput();
        // }

        $this->servicesRepository->update($request->all(), $donor);

        Flash::success(__('messages.flash.donor_update'));

        return redirect(route('donor.index'));
    }

    /**
     * Remove the specified Services from storage.
     */
    public function destroy(Donor $donor): JsonResponse {
        $donor->delete();
        return $this->sendSuccess(__('messages.flash.donor_delete'));
    }

    public function getCharge(Request $request) {
        $chargeId = $request->chargeId;
        $charge = Service::find($chargeId);
        return $this->sendResponse($charge, __('messages.flash.retrieve'));
    }

    public function changeServiceStatus(Request $request) {
        $status = Donor::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);
        return $this->sendResponse($status, __('messages.flash.status_update'));
    }

    public function newAllergies(Request $request) {
        $input = $request->all();
        $res = $this->servicesRepository->newAllergies($input);
        return $this->sendSuccessData(['success'=>true,'message','success','data'=>['text'=>$res->name,'id'=>$res->id]]);
    }

    public function show($id) {
        $affectedRows = DB::table('screening_visitors')
            ->where('donation_datetime', '<', date('Y-m-d H:i:s', strtotime('-12 hours')))
            ->where('donation_status', 'CORE FREEZING')
            ->update([
                'donation_status' => 'LOOSE UNIT',
                'donation_datetime' => date('Y-m-d H:i:s')
            ]);

        $visitId = '';
        $donor = Donor::with('screening_visitors')->find($id);
        if($donor != "") {
            if(!empty($donor->screening_visitors[0]) && $donor->screening_visitors[0]->visitId != ""){
                $visitId = $donor->screening_visitors[0]->visitId;
            }
        }

        $deferralData = "";
        $donorNotes = DonorNote::select('*')->where('donor_id', $id)->get();
        $impairmentsNotes = DonorNote::select('*')->where('donor_id', $id)->where('type','42')->orderBy('id','desc')->get();
        $donorIssue = Issue::select('*')->where('type','3')->where('donor_id', $id)->get();
        $fieldsListsall = FieldsList::where('type','note_type')->get();
        $noteType = NoteType::all();
        $issuetypes = FieldsList::select('*')->where('type','issue_type')->get();
        $fieldsLists = FieldsList::select('*')->where('status','1')->where('type','visit_type_list')->get();
        $deferral_codes = DeferralCodeMatrix::where('is_active','1')->latest()->get();
        $checkIns = CheckIn::select('fields_list.name as fieldsListTypeName','check_in.note')
                    ->leftjoin('fields_list','fields_list.id','check_in.fields_list_id')
                    ->where('donor_id', $id)
                    ->get();
        $lastvisit = ScreeningVisitor::select('*')->where('donor_id',$id)->orderBy('id','desc')->first();
        $allvisit = ScreeningVisitor::where('screening_visitors.donor_id', $id)
            ->join('medical_screenings', 'medical_screenings.visitId', '=', 'screening_visitors.visitId')
            ->join('queue_statuses', 'screening_visitors.visitId', '=', 'queue_statuses.visitId')
            ->join(DB::raw('(SELECT visitId, MAX(created_at) AS max_created_at FROM medical_screenings GROUP BY visitId) AS latest_medical_screenings'), function ($join) {
                $join->on('medical_screenings.visitId', '=', 'latest_medical_screenings.visitId')
                    ->on('medical_screenings.created_at', '=', 'latest_medical_screenings.max_created_at');
            })
            ->latest('screening_visitors.created_at')
            ->select('screening_visitors.*', 'queue_statuses.status as queue_statuses', 'medical_screenings.ucn')
            ->get();

        if($donor) {
            if($donor->deferral_temporary == '1'){
                $deferralData = Deferrals::select('deferral_end')->where('donor_id', $id)->first();
            }
            $notes = PhysicalNotes::with('physicalNotesType')->where('donor_id', $donor->donorID)->get();
            $visitId = !empty($donor->screening_visitors[0]->visitId) ? $donor->screening_visitors[0]->visitId : '';
            $modelId = AssociateForms::select('id')->where('visitId',$visitId)->first();
            if ($modelId) {
                $imgName = Media::select('*')->where('model_id',$modelId->id)->first();
            }
        }

        $activeForm = DonorActiveForm::where('donor_id', $id)->where('isActive', 'Yes')->latest()->first();

        $collectionissuelogs = $deviationdetail = $deviationdetails = [];
        if(!empty($donor->screening_visitors)){
            foreach($donor->screening_visitors as $screening_visitors){
                $deviationdetails = Deviation::select('deviation.*','users.first_name','users.last_name')
                ->leftJoin('users','users.id','deviation.created_by')
                ->where('deviation.visitId',$screening_visitors->visitId)
                ->first();
                
                if(!empty($deviationdetails)){
                    break;
                }
            }
    
            if(!empty($deviationdetails)){
                $collectionissuelogs = Deviationlog::select('deviation_log.*','users.first_name','users.last_name')
                ->leftJoin('users','users.id','deviation_log.created_by')
                ->where('collection_exception_event_id',$deviationdetails->id)
                ->get();
        
                $deviationdetail = Deviationdetail::select('*')
                ->where('collection_exception_event_id',$deviationdetails->id)
                ->first();
            }
        }

        $getPhysical = [];
        $getFirstVisit = ScreeningVisitor::where('donor_id',$id)->orderBy('id', 'asc')->first();
        if(!empty($getFirstVisit)){
            $getPhysical = PhlebotomyScreening::where('visitId', $getFirstVisit->visitId)->first();
        }

        $getAllVisitId = ScreeningVisitor::where('donor_id',$id)->pluck('visitId')->toArray();

        $fetchAllCollectionExceptionEvents = Collectionexceptionevent::with('collectionEvent', 'collectionExceptions', 'createdBy')->whereIn('visitId', $getAllVisitId)->get();

        $fetchPhysicalScreenData = $this->fetchPhysicalScreenData($id);

        $fetchCdcsData = $this->fetchCdcsData($id);

        $fetchSamples = $this->fetchSamples($id);

        $fetchScreeningResultAll = $this->fetchScreeningResultAll($id);

        // Group all data by visitId
        $groupedData = [];
        foreach ($fetchScreeningResultAll['medicaldata'] as $data) {
            $groupedData[$data->visitId]['medical'][] = $data;
        }
        foreach ($fetchScreeningResultAll['physicalData'] as $data) {
            $groupedData[$data->visitId]['physical'][] = $data;
        }
        foreach ($fetchScreeningResultAll['phlebotomyData'] as $data) {
            $groupedData[$data->visitId]['phlebotomy'][] = $data;
        }

        $fetchPhlebotomyData = $this->fetchPhlebotomyData($id);

        $collection = DonorSampleMaster::with('screening')
        ->whereHas('screening', function ($query) use ($id) { // Add $id to use statement
            $query->where('donor_id', $id); // Use correct scope for $query
        })
        ->where('type', 4)
        ->first();

        // return $activeForm->form_id;die;
        if (isset($modelId)) {
            return view('donor.show_profile', compact('donor', 'notes','modelId','imgName','donorNotes',
                'impairmentsNotes','donorIssue','id','fieldsListsall','issuetypes','fieldsLists',
                'checkIns','deferralData','visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
            ));
        }else{
            if($donor != ""){
                return view('donor.show_profile', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
                ));
            }
            else{
                return view('donor.show_profile', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
                ));
            }
        }
    }

    public function storeCheckIn(Request $request) {
            // echo "<pre>";print_r($request->all());die;
        // $input = $request->all();

        // $request->validate([
        //     'description' => 'required|string',
        //     'type' => 'required', // Ensure noteType is one of the specified values
        // ]);

        // $addNote = new DonorNote;
        // $addNote->description = $request->input('description');
        // $addNote->type = $request->input('type');
        // $addNote->save();

            // Validate the request data (you may customize validation rules based on your needs)
            $validatedData = $request->validate([
                'visit_type' => 'required', // Assuming 'visit_type' corresponds to 'fields_list_id'
                // 'note_description' => 'nullable|string|max:255',
                'donorId' => 'required', // Assuming 'donorId' corresponds to 'donor_id'
            ]);

            // Create a new CheckIn instance and fill it with the validated data
            // $checkIn = new CheckIn([
            //     'fields_list_id' => $validatedData['visit_type'],
            //     'note' => $validatedData['note_description'],
            //     'donor_id' => $validatedData['donorId'],
            // ]);

            $checkInData = [
                'fields_list_id' => $validatedData['visit_type'],
                'donor_id' => $validatedData['donorId'],
            ];

            $queueStatus = QueueStatus::where('donor_id', $validatedData['donorId'])
            ->orderBy('id', 'DESC')
            ->first();

            $queueStatus = QueueStatus::where('donor_id', $validatedData['donorId'])
                ->orderBy('id', 'DESC')
                ->first();

            if ($queueStatus && $queueStatus->status <= 11) {
                // Determine the next stage based on the current stage
                switch ($queueStatus->stage) {
                    case QueueStatus::PHLEBOTOMY_STAGE:
                        $nextStage = QueueStatus::PAYMENT_STAGE;
                        $nextStatus = QueueStatus::PENDING_PAYMENT_COLLECTION;
                        break;
                    case QueueStatus::PHYSICAL_STAGE:
                        $nextStage = QueueStatus::PHLEBOTOMY_STAGE;
                        $nextStatus = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
                        break;
                    case QueueStatus::MEDICAL_SCREENING_STAGE:
                        $nextStage = QueueStatus::PHYSICAL_STAGE;
                        $nextStatus = QueueStatus::PENDING_PHYSICAL_STAGE;
                        break;
                    case QueueStatus::KIOSK_STAGE:
                        $nextStage = QueueStatus::MEDICAL_SCREENING_STAGE;
                        $nextStatus = QueueStatus::PENDING_MEDICAL_SCREENING_STAGE;
                        break;
                    default:
                        return response()->json([
                            'message' => 'Stage not recognized.',
                            'visitId' => isset($queueStatus->visitId) ? $queueStatus->visitId : null,
                            'url'     => $queueStatus->stage, // Redirect back to the current stage
                        ]);
                }

                return response()->json([
                    'message' => 'Moved to the next stage.',
                    'visitId' => $queueStatus->visitId,
                    'url'     => $nextStage, // Provide the URL or route for the next stage
                ]);
            }

            // Check if 'note_description' is present in the validated data before using it
            if (isset($validatedData['note_description'])) {
                $checkInData['note'] = $validatedData['note_description'];
            }

            $visitType = $validatedData['visit_type'];
            $visit_id = ScreeningVisitor::where('donor_id',$validatedData['donorId'])->orderBy('id', 'DESC')->first();
            if(empty($visit_id)){
                $sevenDaysAgo = Carbon::now()->subDays(7);
                $isSevenDayCount = CheckIn::where('donor_id', $validatedData['donorId'])
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->where('fields_list_id', 14)
                ->count();

                $donorData = Donor::where('id', $request->donorId)->first();
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck; // Assuming this is a date field with the last donation date
                $sixMonthsAgo = Carbon::now()->subDays(160)->format('Y-m-d H:i:s');
                
                // Condition for donors with no donation > 6 months
                $promptPhysical = $donorData->donor_status == 'Applicant' &&
                                    empty($donorData->deferral_permanent) &&
                                    (empty($lastDonationDate) || $lastDonationDate < $sixMonthsAgo);
                
                // Condition for new donors with < 200mL donation and return after > 7 days
                $lastDonationVolume = $donorData->last_donation_volume; // Assuming this is a field with the last donation volume
                $sevenDaysAgo = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $promptPhysical = $promptPhysical || (
                    $donorData->donor_status == 'Applicant' &&
                    !empty($lastDonationVolume) && $lastDonationVolume < 200 &&
                    $lastDonationDate < $sevenDaysAgo
                );

                if ($promptPhysical) {
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;

                    $getVisitId = QueueStatus::where('donor_id', $validatedData['donorId'])->orderBy('id', 'DESC')->first();

                    if(!empty($getVisitId)){
                        $visitId = $getVisitId->visitId;
                        PhysicalScreening::where('visitId', $getVisitId->visitId)->delete();
                    }
                } else {
                    $visitId = $visit_id;
                    $stage = QueueStatus::KIOSK_STAGE;
                    $stage_text = QueueStatus::PENDING_KIOSK_STAGE;
                }
                $visit_datetime = date('Y-m-d h:i:s');
                $visitId = !empty($visitId) ? $visitId : generateVisitId();
                ScreeningVisitor::create([
                    'donor_id'          =>  $validatedData['donorId'],
                    'visitId'           =>  $visitId,
                    'visit_datetime'    =>  $visit_datetime,
                    'status'            =>  1,
                    'current_index'     =>  -1,
                    'slug'              =>  $stage,
                ]);
                Donor::where('id', $validatedData['donorId'])->update(['last_donation_volume' => 0]);
    
                QueueStatus::create([
                    'stage'             =>  $stage,
                    'status'            =>  $stage_text,
                    'visitId'           =>  $visitId,
                    'visit_datetime'    =>  $visit_datetime,
                    'donor_id'          =>  $validatedData['donorId'] ? $validatedData['donorId'] : null,
                ]);

                $visit_id = ScreeningVisitor::select('visitId')->where('donor_id',$validatedData['donorId'])->first();
            }
            $manifest_id = ScreeningVisitor::select('manifest_id')->where('donor_id',$validatedData['donorId'])->first();
            // $manifestresultssftpdata = Manifestresultssftp::select('*')
            //                         ->where('manifest_id',$manifest_id->manifest_id)
            //                         ->where('test_type','ALBUM')
            //                         ->first();
            // echo "<pre>";print_r($manifestresultssftpdata);die;
            // if (!$manifestresultssftpdata) {
            //     return response()->json(['message' => 'Unable to check in donor. Previous SPE results are still pending for more than 14 days.']);
            // }
            $visitId = $visit_id->visitId;

            if($validatedData['visit_type'] == 14) {
                $sevenDaysAgo = Carbon::now()->subDays(7);
                $isSevenDayCount = CheckIn::where('donor_id', $validatedData['donorId'])
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->where('fields_list_id', 14)
                ->count();

                $donorData = Donor::where('id', $request->donorId)->first();
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck; // Assuming this is a date field with the last donation date
                $sixMonthsAgo = Carbon::now()->subDays(160)->format('Y-m-d H:i:s');
                
                // Condition for donors with no donation > 6 months
                $promptPhysical = $donorData->donor_status == 'Applicant' &&
                                    empty($donorData->deferral_permanent) &&
                                    (empty($lastDonationDate) || $lastDonationDate < $sixMonthsAgo);
                
                // Condition for new donors with < 200mL donation and return after > 7 days
                $lastDonationVolume = $donorData->last_donation_volume; // Assuming this is a field with the last donation volume
                $sevenDaysAgo = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $promptPhysical = $promptPhysical || (
                    $donorData->donor_status == 'Applicant' &&
                    !empty($lastDonationVolume) && $lastDonationVolume < 200 &&
                    $lastDonationDate < $sevenDaysAgo
                );
                
                if ($promptPhysical) {
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;
                
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;

                    $getVisitId = QueueStatus::where('donor_id', $validatedData['donorId'])->orderBy('id', 'DESC')->first();

                    if(!empty($getVisitId)){
                        $visitIdNew = $getVisitId->visitId;
                        QueueStatus::where('visitId', $getVisitId->visitId)->update(['stage' => QueueStatus::PHYSICAL_STAGE, 'status' => 8]);
                        PhysicalScreening::where('visitId', $getVisitId->visitId)->delete();
                    }
                } else {
                    if($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 &&$lastDonationDate >= $sevenDaysAgo){
                        $visitIdNew = $visitId;
                        $stage = QueueStatus::PHLEBOTOMY_STAGE;
                        $stage_text = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
                    }
                    else{
                        $visitIdNew = $visitId;
                        $stage = QueueStatus::KIOSK_STAGE;
                        $stage_text = QueueStatus::PENDING_KIOSK_STAGE;
                    }
                }

                $donorData = Donor::where('id', $request->donorId)->first();
                $lastDonationVolume = $donorData->last_donation_volume;
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck;
                if($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 &&$lastDonationDate >= $sevenDaysAgo){
                    $stage = QueueStatus::PHLEBOTOMY_STAGE;
                    $stage_text = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
                }else{
                    if($isSevenDayCount > 1) {
                        return response()->json(['message' => 'Unable to checkin donor. Max 2 donations per 7 day period.', 'visitId' => $visitIdNew,'visitType'=>$visitType, 'type' => 'error', 'url' => $stage]);
                    }
                }

                if ($stage != QueueStatus::PHLEBOTOMY_STAGE && $stage != QueueStatus::PHYSICAL_STAGE) {
                    $isOneDayBefore = CheckIn::where('donor_id', $validatedData['donorId'])
                    ->where('created_at', '>=', Carbon::now()->subDay()) // Check if created_at is within the last 24 hours
                    ->where('fields_list_id', 14)
                    ->latest()
                    ->first();

                    if($isOneDayBefore) {
                        return response()->json(['type' => 'error', 'message' => 'Unable to chckin donor. 1 day in between donations is required', 'visitId' => (isset($visitIdNew)) ? $visitIdNew : $visitId,'visitType'=>$visitType]);
                    }
                }
            }

            if ($stage != QueueStatus::PHLEBOTOMY_STAGE && $stage != QueueStatus::PHYSICAL_STAGE) {
                $checkIn = new CheckIn($checkInData);
                $checkIn->save();
            }
            $visit_datetime = date('Y-m-d h:i:s');

            if($visitType == 16) {
                QueueStatus::updateOrCreate([
                    'donor_id'          =>  $validatedData['donorId'],
                    'visitId'           =>  $visitId,
                ],[
                    'stage'             =>  QueueStatus::PHYSICAL_STAGE,
                    'status'            => QueueStatus::COMPLETED_PHYSICAL_STAGE,
                    'visit_datetime'    =>  $visit_datetime,
                ]);

                Donor::where('id', $validatedData['donorId'])
                    ->update([
                        'status' => '1',
                ]);
            }

            $phlebotomyDonor = PhlebotomyScreening::select('visitId')->where('visitId',$visitId)->first();

            if ($phlebotomyDonor) {
                // echo "CJ";
                // echo "<pre>";
                // print_r($phlebotomyDonor);
                // die;
                // $visitorCountData = ScreeningVisitor::select('visitId')->where('donor_id',$validatedData['donorId'])->count();

                $visitIdNew = generateVisitId();
                // if ($visitorCountData > 0) {
                //     // code...
                // }
                if(($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 && $lastDonationDate >= $sevenDaysAgo) || $stage == 'physical'){
                    $visitIdNew = $visit_id->visitId;
                }
                else{
                    ScreeningVisitor::create([
                        'donor_id'  =>  $validatedData['donorId'],
                        'visitId'   =>  $visitIdNew,
                        'visit_datetime'    => $visit_datetime,
                        'status'            =>  1,
                        'current_index'     =>  -1,
                        'slug'              =>  'kiosk',
                        'return_visitor'              =>  '1',
                    ]);
                    Donor::where('id', $validatedData['donorId'])->update(['last_donation_volume' => 0]);
                }

                if ($visitType == 17) {
                    QueueStatus::create([
                        'stage'             =>  'Payment collection',
                        'status'            =>  QueueStatus::COMPLETED_PAYMENT_COLLECTION,
                        'visitId'           =>  $visitIdNew,
                        'visit_datetime'    =>  $visit_datetime,
                        'donor_id'          =>  $validatedData['donorId'],
                    ]);
                }/*  else{
                    if(($donorData->donor_status == 'Applicant' && $lastDonationVolume < 200 && $lastDonationDate >= $sevenDaysAgo)){
                        dd('test');
                        QueueStatus::create([
                            'stage'             =>  QueueStatus::PAYMENT_STAGE,
                            'status'            => QueueStatus::PENDING_KIOSK_STAGE,
                            'visitId'           =>  $visitId,
                            'visit_datetime'    =>  $visit_datetime,
                            'donor_id'          =>  $validatedData['donorId'],
                        ]);
                    }
                } */
            }


            // You can return a success message or redirect to a success page
            // return response()->json(['message' => 'Check-In saved successfully']);
            return response()->json(['message' => 'Check-In saved successfully', 'visitId' => isset($visitIdNew) ? $visitIdNew : $visitId,'visitType'=>$visitType, 'type' => 'success', 'url' => isset($stage) ? $stage : 'kisok']);
            // $slug = "kiosk";
            // echo $visitId;die;
            // return redirect()->route('front.survey.cjquestions',['slug' => $slug, 'visitId' => $visitId]);
    }

    public static function storeDummyCheckIn($visit_type,$donorId) {
        
        $checkInData = [
            'fields_list_id' => $visit_type,
            'donor_id' => $donorId,
        ];
        
            $queueStatus = QueueStatus::where('donor_id', $donorId)
            ->orderBy('id', 'DESC')
            ->first();

            $queueStatus = QueueStatus::where('donor_id', $donorId)
                ->orderBy('id', 'DESC')
                ->first();

            // if ($queueStatus && $queueStatus->status <= 11) {
            //     // Determine the next stage based on the current stage
            //     switch ($queueStatus->stage) {
            //         case QueueStatus::PHLEBOTOMY_STAGE:
            //             $nextStage = QueueStatus::PAYMENT_STAGE;
            //             $nextStatus = QueueStatus::PENDING_PAYMENT_COLLECTION;
            //             break;
            //         case QueueStatus::PHYSICAL_STAGE:
            //             $nextStage = QueueStatus::PHLEBOTOMY_STAGE;
            //             $nextStatus = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
            //             break;
            //         case QueueStatus::MEDICAL_SCREENING_STAGE:
            //             $nextStage = QueueStatus::PHYSICAL_STAGE;
            //             $nextStatus = QueueStatus::PENDING_PHYSICAL_STAGE;
            //             break;
            //         case QueueStatus::KIOSK_STAGE:
            //             $nextStage = QueueStatus::MEDICAL_SCREENING_STAGE;
            //             $nextStatus = QueueStatus::PENDING_MEDICAL_SCREENING_STAGE;
            //             break;
            //         default:
            //             return response()->json([
            //                 'message' => 'Stage not recognized.',
            //                 'visitId' => isset($queueStatus->visitId) ? $queueStatus->visitId : null,
            //                 'url'     => $queueStatus->stage, // Redirect back to the current stage
            //             ]);
            //     }

            //     return response()->json([
            //         'message' => 'Moved to the next stage.',
            //         'visitId' => $queueStatus->visitId,
            //         'url'     => $nextStage, // Provide the URL or route for the next stage
            //     ]);
            // }

            // Check if 'note_description' is present in the validated data before using it
                $checkInData['note'] = "";

            $visitType = $visit_type;
            $visit_id = ScreeningVisitor::where('donor_id',$donorId)->orderBy('id', 'DESC')->first();
            if(empty($visit_id)){
                $sevenDaysAgo = Carbon::now()->subDays(7);
                $isSevenDayCount = CheckIn::where('donor_id', $donorId)
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->where('fields_list_id', 14)
                ->count();

                $donorData = Donor::where('id', $donorId)->first();
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck; // Assuming this is a date field with the last donation date
                $sixMonthsAgo = Carbon::now()->subDays(160)->format('Y-m-d H:i:s');
                
                // Condition for donors with no donation > 6 months
                $promptPhysical = $donorData->donor_status == 'Applicant' &&
                                    empty($donorData->deferral_permanent) &&
                                    (empty($lastDonationDate) || $lastDonationDate < $sixMonthsAgo);
                
                // Condition for new donors with < 200mL donation and return after > 7 days
                $lastDonationVolume = $donorData->last_donation_volume; // Assuming this is a field with the last donation volume
                $sevenDaysAgo = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $promptPhysical = $promptPhysical || (
                    $donorData->donor_status == 'Applicant' &&
                    !empty($lastDonationVolume) && $lastDonationVolume < 200 &&
                    $lastDonationDate < $sevenDaysAgo
                );

                if ($promptPhysical) {
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;

                    $getVisitId = QueueStatus::where('donor_id', $donorId)->orderBy('id', 'DESC')->first();

                    if(!empty($getVisitId)){
                        $visitId = $getVisitId->visitId;
                        PhysicalScreening::where('visitId', $getVisitId->visitId)->delete();
                    }
                } else {
                    $visitId = $visit_id;
                    $stage = QueueStatus::KIOSK_STAGE;
                    $stage_text = QueueStatus::PENDING_KIOSK_STAGE;
                }
                $visit_datetime = date('Y-m-d h:i:s');
                $visitId = !empty($visitId) ? $visitId : generateVisitId();
                // ScreeningVisitor::create([
                //     'donor_id'          =>  $donorId,
                //     'visitId'           =>  $visitId,
                //     'visit_datetime'    =>  $visit_datetime,
                //     'status'            =>  1,
                //     'current_index'     =>  -1,
                //     'slug'              =>  $stage,
                // ]);
                // Donor::where('id', $donorId)->update(['last_donation_volume' => 0]);

                // QueueStatus::create([
                //     'stage'             =>  $stage,
                //     'status'            =>  $stage_text,
                //     'visitId'           =>  $visitId,
                //     'visit_datetime'    =>  $visit_datetime,
                //     'donor_id'          =>  $donorId ? $donorId : null,
                // ]);

                $visit_id = ScreeningVisitor::select('visitId')->where('donor_id',$donorId)->first();
            }

            $manifest_id = ScreeningVisitor::select('manifest_id')->where('donor_id',$donorId)->first();
            // $manifestresultssftpdata = Manifestresultssftp::select('*')
            //                         ->where('manifest_id',$manifest_id->manifest_id)
            //                         ->where('test_type','ALBUM')
            //                         ->first();
            // echo "<pre>";print_r($manifestresultssftpdata);die;
            // if (!$manifestresultssftpdata) {
            //     return response()->json(['message' => 'Unable to check in donor. Previous SPE results are still pending for more than 14 days.']);
            // }
            // dd($donorId);
            $visitId = $visit_id->visitId;

            if($visit_type == 14) {
                $sevenDaysAgo = Carbon::now()->subDays(7);
                $isSevenDayCount = CheckIn::where('donor_id', $donorId)
                ->where('created_at', '>=', Carbon::now()->subDay())
                ->where('fields_list_id', 14)
                ->count();

                $donorData = Donor::where('id', $donorId)->first();
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck; // Assuming this is a date field with the last donation date
                $sixMonthsAgo = Carbon::now()->subDays(160)->format('Y-m-d H:i:s');
                
                // Condition for donors with no donation > 6 months
                $promptPhysical = $donorData->donor_status == 'Applicant' &&
                                    empty($donorData->deferral_permanent) &&
                                    (empty($lastDonationDate) || $lastDonationDate < $sixMonthsAgo);
                
                // Condition for new donors with < 200mL donation and return after > 7 days
                $lastDonationVolume = $donorData->last_donation_volume; // Assuming this is a field with the last donation volume
                $sevenDaysAgo = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
                $promptPhysical = $promptPhysical || (
                    $donorData->donor_status == 'Applicant' &&
                    !empty($lastDonationVolume) && $lastDonationVolume < 200 &&
                    $lastDonationDate < $sevenDaysAgo
                );
                
                if ($promptPhysical) {
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;
                
                    $stage = QueueStatus::PHYSICAL_STAGE;
                    $stage_text = QueueStatus::PENDING_PHYSICAL_STAGE;

                    $getVisitId = QueueStatus::where('donor_id', $donorId)->orderBy('id', 'DESC')->first();

                    if(!empty($getVisitId)){
                        $visitIdNew = $getVisitId->visitId;
                        QueueStatus::where('visitId', $getVisitId->visitId)->update(['stage' => QueueStatus::PHYSICAL_STAGE, 'status' => 8]);
                        PhysicalScreening::where('visitId', $getVisitId->visitId)->delete();
                    }
                } else {
                    if($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 &&$lastDonationDate >= $sevenDaysAgo){
                        $visitIdNew = $visitId;
                        $stage = QueueStatus::PHLEBOTOMY_STAGE;
                        $stage_text = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
                    }
                    else{
                        $visitIdNew = $visitId;
                        $stage = QueueStatus::KIOSK_STAGE;
                        $stage_text = QueueStatus::PENDING_KIOSK_STAGE;
                    }
                }

                $donorData = Donor::where('id', $donorId)->first();
                $lastDonationVolume = $donorData->last_donation_volume;
                $visitDateCheck = isset($visit_id->visit_datetime) ? Carbon::parse($visit_id->visit_datetime)->format('Y-m-d H:i:s') : $donorData->created_at->format('Y-m-d H:i:s');
                $lastDonationDate = $visitDateCheck;
                if($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 &&$lastDonationDate >= $sevenDaysAgo){
                    $stage = QueueStatus::PHLEBOTOMY_STAGE;
                    $stage_text = QueueStatus::PENDING_PHLEBOTOMY_STAGE;
                }else{
                    if($isSevenDayCount > 1) {
                        return response()->json(['message' => 'Unable to checkin donor. Max 2 donations per 7 day period.', 'visitId' => $visitIdNew,'visitType'=>$visitType, 'type' => 'error', 'url' => $stage]);
                    }
                }

                if ($stage != QueueStatus::PHLEBOTOMY_STAGE && $stage != QueueStatus::PHYSICAL_STAGE) {
                    $isOneDayBefore = CheckIn::where('donor_id', $donorId)
                    ->where('created_at', '>=', Carbon::now()->subDay()) // Check if created_at is within the last 24 hours
                    ->where('fields_list_id', 14)
                    ->latest()
                    ->first();

                    if($isOneDayBefore) {
                        return response()->json(['type' => 'error', 'message' => 'Unable to chckin donor. 1 day in between donations is required', 'visitId' => (isset($visitIdNew)) ? $visitIdNew : $visitId,'visitType'=>$visitType]);
                    }
                }
                
            }
            if ($stage != QueueStatus::PHLEBOTOMY_STAGE && $stage != QueueStatus::PHYSICAL_STAGE) {
                $checkIn = new CheckIn($checkInData);
                $checkIn->save();
            }
            $visit_datetime = date('Y-m-d h:i:s');

            if($visitType == 16) {
                QueueStatus::updateOrCreate([
                    'donor_id'          =>  $donorId,
                    'visitId'           =>  $visitId,
                ],[
                    'stage'             =>  QueueStatus::PHYSICAL_STAGE,
                    'status'            => QueueStatus::COMPLETED_PHYSICAL_STAGE,
                    'visit_datetime'    =>  $visit_datetime,
                ]);

                Donor::where('id', $donorId)
                    ->update([
                        'status' => '1',
                ]);
            }

            $phlebotomyDonor = PhlebotomyScreening::select('visitId')->where('visitId',$visitId)->first();

            if ($phlebotomyDonor) {
                // echo "CJ";
                // echo "<pre>";
                // print_r($phlebotomyDonor);
                // die;
                // $visitorCountData = ScreeningVisitor::select('visitId')->where('donor_id',$donorId)->count();

                $visitIdNew = generateVisitId();
                // if ($visitorCountData > 0) {
                //     // code...
                // }
                if(($donorData->donor_status == 'Applicant' && !empty($lastDonationVolume) && $lastDonationVolume < 200 && $lastDonationDate >= $sevenDaysAgo) || $stage == 'physical'){
                    $visitIdNew = $visit_id->visitId;
                }
                else{
                    ScreeningVisitor::create([
                        'donor_id'  =>  $donorId,
                        'visitId'   =>  $visitIdNew,
                        'visit_datetime'    => $visit_datetime,
                        'status'            =>  1,
                        'current_index'     =>  -1,
                        'slug'              =>  'kiosk',
                        'return_visitor'              =>  '1',
                    ]);
                    Donor::where('id', $donorId)->update(['last_donation_volume' => 0]);
                }

                if ($visitType == 17) {
                    QueueStatus::create([
                        'stage'             =>  'Payment collection',
                        'status'            =>  QueueStatus::COMPLETED_PAYMENT_COLLECTION,
                        'visitId'           =>  $visitIdNew,
                        'visit_datetime'    =>  $visit_datetime,
                        'donor_id'          =>  $donorId,
                    ]);
                }/*  else{
                    if(($donorData->donor_status == 'Applicant' && $lastDonationVolume < 200 && $lastDonationDate >= $sevenDaysAgo)){
                        dd('test');
                        QueueStatus::create([
                            'stage'             =>  QueueStatus::PAYMENT_STAGE,
                            'status'            => QueueStatus::PENDING_KIOSK_STAGE,
                            'visitId'           =>  $visitId,
                            'visit_datetime'    =>  $visit_datetime,
                            'donor_id'          =>  $donorId,
                        ]);
                    }
                } */
            }


            // You can return a success message or redirect to a success page
            // return response()->json(['message' => 'Check-In saved successfully']);
            return response()->json(['message' => 'Check-In saved successfully', 'visitId' => isset($visitIdNew) ? $visitIdNew : $visitId,'visitType'=>$visitType, 'type' => 'success', 'url' => isset($stage) ? $stage : 'kisok']);
            // $slug = "kiosk";
            // echo $visitId;die;
            // return redirect()->route('front.survey.cjquestions',['slug' => $slug, 'visitId' => $visitId]);
    }

    public function addNote(Request $request) {
        return view('donor.add_note');
    }

    public function storeNote(Request $request) {
        $input = $request->all();
        // echo "<pre>";print_r($input);die;
        // $request->validate([
        //     'description' => 'required|string',
        //     'type' => 'required|in:1,2,3,4', // Ensure noteType is one of the specified values
        // ]);
        
        // $addNote = new DonorNote;
        // $addNote->description = $request->input('description');
        // $addNote->type = $request->input('type');
        // $addNote->save();
        // return redirect()->route('donor.addnote')->with('success', 'Note added successfully');

        $input = $request->all();
        $request->validate([
            'description' => 'required|string',
            'type' => 'required', // Ensure noteType is one of the specified values
        ]);

        $donorId = $request->input('donorId');
        $type = $request->input('type');
        $donor = Donor::find($donorId);

        $noteType = FieldsList::find($type);
        if(!empty($noteType)) {
            $deferral_code_matrix_id = $noteType->deferral_code_matrix_id;
            if(!empty($deferral_code_matrix_id)) {
                $deferralcodematrix = DeferralCodeMatrix::find($deferral_code_matrix_id);
                if(!empty($deferralcodematrix)) {
                    $type = $deferralcodematrix->deferral_type;
                    if($type == 'Permanent') {
                        $donor->update([
                            'deferral_permanent' => '1',
                            'deferral_temporary' => '0',
                        ]);

                        $addNote = new DonorNote;
                        $addNote->description = $request->input('description');
                        $addNote->type = $request->input('type');
                        $addNote->donor_id = $request->input('donorId');
                        $addNote->deferral_code_matrix_id = $request->input('deferral_code_matrix_id');
                        $addNote->save();

                        $deferral = new Deferrals();
                        $deferral->donor_id = $donorId;
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        $deferral->note_id = $addNote->id;

                        $deferralDays = $deferralcodematrix->temporary_deferral_days;
                        $currentDateTime = new DateTime();
                        $deferralEndDateTime = $currentDateTime->modify('+ 9999 days');
                        $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                        $deferral->deferral_days = $deferralDays;
                        $deferral->status = '0';
                        $deferral->save();
                    } else {
                        $donor->update([
                            'deferral_permanent' => '0',
                            'deferral_temporary' => '1',
                        ]);

                        $addNote = new DonorNote;
                        $addNote->description = $request->input('description');
                        $addNote->type = $request->input('type');
                        $addNote->donor_id = $request->input('donorId');
                        $addNote->deferral_code_matrix_id = $request->input('deferral_code_matrix_id');
                        $addNote->save();

                        $deferral = new Deferrals();
                        $deferral->donor_id = $donorId;
                        $deferral->deferral_start = date("Y-m-d H:i:s");
                        $deferral->note_id = $addNote->id;

                        $deferralDays = $deferralcodematrix->temporary_deferral_days;
                        $currentDateTime = new DateTime();
                        $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                        $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                        $deferral->deferral_days = $deferralDays;
                        $deferral->status = '0';
                        $deferral->save();
                    }
                    
                    $recentRecords = ScreeningVisitor::where('created_at', '>=', now()->subDays($deferral->lookback_period_in_days))->get();

                    foreach($recentRecords as $row) {
                        $visitId = $row->visitId;
                        $medical_screening = MedicalScreening::where('visitId', $visitId)->where('ucn', '!=', '')->get();
                        foreach($medical_screening as $screening) {
                            if(!empty($screening->ucn)) {
                                InventoryForDonor::where('donorId', $donorId)->where('ucn', $screening->ucn)->update(['holds' => 1, 'hazardous' => '0', 'notes' => $request->input('description')]);
                            }
                        }
                    }
                }
            }
        }

        $addNote = new DonorNote;
        $addNote->description = $request->input('description');
        $addNote->type = $request->input('type');
        $addNote->donor_id = $request->input('donorId');
        $addNote->deferral_code_matrix_id = $request->input('deferral_code_matrix_id');
        $addNote->save();
        if ($donor) {
            $acknowledgementRequired = $request->acknowledgement_required_note == 'on' ? 1 : 0;
            $donor->update([
                'acknowledgement_required' => $acknowledgementRequired
            ]);

        } else {
            return response()->json(['success' => false, 'message' => 'Donor not found'], 404);
        }
        if ($request->input('additionalType') == 1) {
            Donor::where('id', $donorId)->update(['deferral_temporary' => 0, 'deferral_permanent' => 1]);
        }
        elseif ($request->input('additionalType') == 2) {
            Donor::where('id', $donorId)->update(['deferral_temporary' => 1, 'deferral_permanent' => 0]);
            // Deferrals::where('id', $donorId)->update(['deferral_days' => $request->input('deferralDays')]);

            $deferral = new Deferrals();            
            $deferral->donor_id = $donorId;
            $deferral->deferral_start = date("Y-m-d H:i:s");
            $deferral->note_id = $addNote->id;

            $deferralDays = $request->input('deferralDays');
            $currentDateTime = new DateTime();
            $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
            $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

            $deferral->deferral_days = $deferralDays;
            $deferral->status = '0';
            $deferral->save();
        } elseif ($request->input('additionalType') == 3) {
            Donor::where('id', $donorId)->update(['deferral_temporary' => 1, 'deferral_permanent' => 0]);

            $deferral = new Deferrals();            
            $deferral->donor_id = $donorId;
            $deferral->deferral_start = date("Y-m-d H:i:s");
            $deferral->note_id = $addNote->id;
            
            $currentDateTime = new DateTime();
            $tomorrowDateTime = $currentDateTime->modify('+1000 day');
            $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');
            
            $deferral->deferral_days = '1000';
            $deferral->status = '0';
            $deferral->save();
        }

        // if ($request->has('deferral')) {
        //     // Update the 'deferral_temporary' and 'deferral_permanent' fields in the 'donor' table
            

        //     // Assuming you have a 'Donor' model, you can use it to update the record
        //     Donor::where('id', $donorId)->update(['deferral_temporary' => 1, 'deferral_permanent' => 0]);
        // }

        if ($request->has('deferral')) {
            Donor::where('id', $donorId)->update([
                'deferral_temporary' => 1,
                'deferral_permanent' => 0
            ]);
        }

        if ($request->ajax()) {
            // If it's an Ajax request, return a JSON response
            return response()->json(['message' => 'Note added successfully']);
        } else {
            // If it's a regular form submission, redirect as before
            return redirect()->route('donor.addnote')->with('success', 'Note added successfully');
        }
    }

    public function deleteNote(Request $request)
    {
        $data = $request->all();
        // echo "<pre>";print_r($data['id']);die;
        $note = DonorNote::find($data['id']);

        // Check if the note exists
        if ($note) {
            // Delete the note
            $note->delete();

            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Note not found or already deleted'], 404);
        }
    }


    public function addissue(Request $request)
    {
        return view('donor.add_issue');
    }

    public function storeissue(Request $request)
    {
        // $input = $request->all();
        // // echo "<pre>";print_r($input);die;
        // $request->validate([
        //     'note' => 'required|string',
        //     // 'type' => 'required|in:1,2,3,4', // Ensure noteType is one of the specified values
        // ]);

        // // $MedicalScreening = MedicalScreening::select('*')->where('id',)

        // $addNote = new Issue;
        // // $addNote->ucn_id = $request->input('ucn_id');
        // $addNote->note = $request->input('note');
        // $addNote->date = date("Y-m-d H:i:s");
        // $addNote->ucn_id = $request->input('ucn');
        // $addNote->issue_type = $request->input('issue_type');
        // $addNote->type = '3';
        // $addNote->status = '1';
        // $addNote->save();

        // return redirect()->route('donor.addissue')->with('success', 'Issue added successfully');

        $input = $request->all();
// echo "<pre>";print_r($input);die;
        $request->validate([
            'note' => 'required|string',
            // 'type' => 'required|in:1,2,3,4', // Ensure noteType is one of the specified values
        ]);

        $addIssue = new Issue;
        $addIssue->note = $request->input('note');
        $addIssue->date = date("Y-m-d H:i:s");
        $addIssue->ucn_id = $request->input('ucn');
        $addIssue->issue_type = $request->input('issue_type');
        $addIssue->donor_id = $request->input('donorId');
        $addIssue->type = '3';
        $addIssue->status = '1';
        $addIssue->save();

        // echo $addIssue->id;die;
        if ($request->ajax()) {
            // If it's an Ajax request, return a JSON response
            return response()->json(['message' => 'Issue added successfully']);
        } else {
            // If it's a regular form submission, redirect as before
            return redirect()->route('donor.addissue')->with('success', 'Issue added successfully');
        }
    }

    public function deleteissue(Request $request)
    {
        $data = $request->all();
        // echo "<pre>";print_r($data);die;
        $note = Issue::find($data['id']);

        // Check if the note exists
        if ($note) {
            // Delete the note
            $note->delete();

            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Note not found or already deleted'], 404);
        }
    }

    public function updatedeferralpermanent(Request $request)
    {
        $data = $request->all();

        try {
            Donor::where('id', $data['donorID'])->update(['deferral_temporary' => 0, 'deferral_permanent' => 1]);

            return response()->json(['success' => true, 'message' => 'Deferral marked as permanent successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error marking deferral as permanent']);
        }
    }

    public function updatedeferraltemporary(Request $request)
    {
        $data = $request->all();

        try {
            Donor::where('id', $data['donorID'])->update(['deferral_temporary' => 1, 'deferral_permanent' => 0]);

            $deferral = new Deferrals();
            $deferral->donor_id = $data['donorID'];
            $deferral->deferral_start = date("Y-m-d H:i:s");

            $currentDateTime = new DateTime();
            $tomorrowDateTime = $currentDateTime->modify('+7 day');
            $deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');

            $deferral->deferral_days = '7';
            $deferral->status = '0';
            $deferral->save();

            return response()->json(['success' => true, 'message' => 'Deferral marked as temporary successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error marking deferral as temporary']);
        }
    }

    public function panelTestinglist(Request $request)
    {
        // echo 'panelTestinglist';
        $panelTestingdata = PanelTesting::select('*')->orderBy('id','desc')->get();
        return view('donor.panel_testing.panelTestinglist',compact('panelTestingdata'));
    }

    public function addpanelTesting()
    {
        return view('donor.panel_testing.addpanelTesting');
    }

    public function storepanelTesting(Request $request)
    {
        $input = $request->all();

        $panelTesting = new PanelTesting;
        $panelTesting->panel_name = $request->input('panel_name');

        // Loop through test names and abbreviations and save them in the same table
        for ($i = 1; $i <= 10; $i++) {
            $testNameKey = 'test_name_' . $i;
            $testAbbreviationKey = 'test_abbreviation_' . $i;

            if ($request->has($testNameKey) && $request->has($testAbbreviationKey)) {
                $panelTesting->$testNameKey = $request->input($testNameKey);
                $panelTesting->$testAbbreviationKey = $request->input($testAbbreviationKey);
            }
        }
        $panelTesting->save();

        return redirect()->route('donor.panelTestinglist')->with('success', 'Panel Testing added successfully');
    }

    public function editpanelTesting(Request $request,$id)
    {
         $panelTestingData = PanelTesting::find($id);

        // Check if the note type exists
        if ($panelTestingData) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('donor.panel_testing.editpanelTesting', compact('panelTestingData'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('donor.panelTestinglist')->with('error', 'Note type not found');
    }

    public function updatepanelTesting(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $data = $request->all();

        try {
            // Find the note type by ID
            $panelTesting = PanelTesting::find($request->id);

            // Check if the note type exists
            if ($panelTesting) {
                // Update the note type data
                $panelTesting->update([
                    'panel_name' => $data['panel_name'],
                    // Add other fields as needed
                ]);

                return redirect()->route('donor.panelTestinglist')->with('success', 'Panel Testing updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('donor.panelTestinglist')->with('error', 'Issue type not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('donor.panelTestinglist')->with('error', 'Error updating Issue type: ' . $e->getMessage());
        }
    }

    public function deletepanelTesting(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:panel_testing,id',
        ]);

        $panelTesting = PanelTesting::find($data['id']);

        // Check if the note exists
        if ($panelTesting) {
            // Delete the note
            $panelTesting->delete();

            return redirect()->route('donor.panelTestinglist')->with('success', 'Panel Testing deleted successfully');
        }

        return redirect()->route('donor.panelTestinglist')->with('error', 'Panel Testing not found');

    }

    public function changedeferral(Request $request)
    {
        // echo "<pre>";print_r($request->donor_id);die;
        try {
            $donorId = $request->donor_id;
            $deferralNote = $request->deferralNote;
            Donor::where('id', $donorId)->update(['deferral_temporary' => 0, 'deferral_permanent' => 0, 'deferralNotes' => $deferralNote]);

            $addNote = new DonorNote;
            $addNote->description = 'Changed Deferral';
            // $addNote->type = '';
            $addNote->donor_id = $donorId;
            $addNote->save();

            return response()->json(['success' => true, 'message' => 'Deferral changed successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error changing deferral']);
        }
    }

    public function activeForm(Request $request) {
        $formId = $request->formId;
        $donorId = $request->donorId;

        DonorActiveForm::where('donor_id', $donorId)->update(['isActive' => 'No']);
        DonorActiveForm::updateOrCreate([
                'donor_id' => $donorId,
                'form_id' => $formId,
            ],[
                'isActive' => 'Yes',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        );

        return response()->json(['statusCode' => 200], 200);
    }

    public function deferralslist(Request $request) {
        $deferralslist = Deferrals::select('*')->where('donor_id',$request->donor_id)->get();
        return response()->json($deferralslist);
    }

    public function addsuitability(Request $request) {
        $deferralslist = Deferrals::select('*')->where('donor_id',$request->donor_id)->get();
        return response()->json($deferralslist);
    }

    public function acknowledgementrequired(Request $request) {
        $donorId = $request->donor_id;
        $donor = Donor::find($donorId);

        if ($donor) {
            // Update the acknowledgment_required field
            $donor->update([
                'acknowledgement_required' => $request->requestData['acknowledgement_required']
            ]);
            return response()->json(['success' => true, 'message' => 'Record updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Donor not found'], 404);
        }
    }

    public function savesearchbugapidata(Request $request) {
        // echo "<pre>";print_r($request->all());die;
        $savesearchbugapidata = new SsnSearchbugResults;
        $savesearchbugapidata->ssnFNAME = $request['ssnFNAME'];
        $savesearchbugapidata->ssnMNAME = $request['ssnMNAME'];
        $savesearchbugapidata->ssnLNAME = $request['ssnLNAME'];
        // $savesearchbugapidata->ssnDOB = $request['ssnDOB']['DOB'];
        // $savesearchbugapidata->ssnSTATE = $request['ssnSTATE'];
        // $savesearchbugapidata->ssnYear = $request['ssnYear'];
        // $savesearchbugapidata->mySSNformated = $request['ssnFormatted'];
        $savesearchbugapidata->save();
    }

    public function getmediticationdata(Request $request) {
        // echo "getmediticationdata";
        // echo "<pre>";print_r($request->all());die;
        $donorId = $request->donor_id;
        $getmediticationdata = ScreeningVisitor::select('donors.id','screening_visitors.visitId','physical_medication_details.medication','physical_medication_details.dosage','physical_medication_details.frequency','physical_medication_details.start_date','physical_medication_details.end_date','physical_medication_details.followup_date','physical_medication_details.deferral_type','physical_medication_details.comments')
                                ->join('donors','donors.id','screening_visitors.donor_id')
                                ->join('physical_medication_details','physical_medication_details.visitId','screening_visitors.visitId')
                                ->where('screening_visitors.donor_id',$donorId)
                                ->get();

        // echo "<pre>";print_r($getmediticationdata);die;
        return response()->json($getmediticationdata);
    }

    // public function getmediticationdata(Request $request) {
    //     $donorId = $request->donor_id;
    //     $medicationData = ScreeningVisitor::select('donors.id','screening_visitors.visitId','physical_medication_details.medication','physical_medication_details.dosage','physical_medication_details.frequency','physical_medication_details.start_date','physical_medication_details.end_date','physical_medication_details.followup_date','physical_medication_details.deferral_type','physical_medication_details.comments')
    //                             ->join('donors','donors.id','screening_visitors.donor_id')
    //                             ->join('physical_medication_details','physical_medication_details.visitId','screening_visitors.visitId')
    //                             ->where('screening_visitors.donor_id',$donorId)
    //                             ->get();

    //     $htmlTable = '<table class="table"><thead><tr><th>Medication</th><th>Dosage</th><th>Frequency</th><th>Start Date</th><th>End Date</th><th>Follow-up Date</th><th>Deferral Type</th><th>Comments</th></tr></thead><tbody>';

    //     foreach ($medicationData as $data) {
    //         $htmlTable .= '<tr>';
    //         $htmlTable .= '<td>' . ($data->medication ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->dosage ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->frequency ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->start_date ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->end_date ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->followup_date ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->deferral_type ?? '') . '</td>';
    //         $htmlTable .= '<td>' . ($data->comments ?? '') . '</td>';
    //         $htmlTable .= '</tr>';
    //     }

    //     $htmlTable .= '</tbody></table>';
    //     return response()->json(['html_table' => $htmlTable]);
    // }

    public function addmediticationdata(Request $request) {
        // echo $request['donor_id'];die;
        // echo "<pre>";print_r($request->all());die;

        $getVisitorId = ScreeningVisitor::select('visitId')->where('donor_id',$request['donor_id'])->first();
        $formData = urldecode($request->formData); // Decode the serialized form data
        parse_str($formData, $formDataArray); // Parse the decoded form data into an array

        $medication = $formDataArray['medication'];
        $dosage = $formDataArray['dosage'];
        $frequency = $formDataArray['frequency'];
        $start_date = $formDataArray['start_date'];
        $end_date = $formDataArray['end_date'];
        $followup_date = $formDataArray['followup_date'];
        $deferral_type = $formDataArray['deferral_type'];
        $comments = $formDataArray['comments'];

        $addmediticationdata = new PhysicalMedicationDetails;
        $addmediticationdata->visitId = $getVisitorId->visitId;
        $addmediticationdata->medication = $medication;
        $addmediticationdata->dosage = $dosage;
        $addmediticationdata->frequency = $frequency;
        $addmediticationdata->start_date = $start_date;
        $addmediticationdata->end_date = $end_date;
        $addmediticationdata->followup_date = $followup_date;
        $addmediticationdata->deferral_type = $deferral_type;
        $addmediticationdata->comments = $comments;
        $addmediticationdata->save();

        return response()->json(['success' => true, 'message' => 'Medication data saved successfully']);
    }

    public function addLogsDonorProfileGeneral(Request $request){
        //for donor address field update
        if ($request->action_type == 'Update Address') {
            $changedFields = []; // Array to hold changed fields
        
            // Map old and new data values for comparison
            $formDataMap = array_column($request->formData, 'value', 'name'); // ['name' => 'value']
            $newDataMap = array_column($request->newData, 'value', 'name');   // ['name' => 'value']
        
            // Compare each field and record changes
            foreach ($formDataMap as $key => $oldValue) {
                $newValue = $newDataMap[$key] ?? null;
        
                // If the values are different, log the change
                if ($oldValue !== $newValue) {
                    $changedFields[$key] = [
                        'old' => $oldValue,
                        'new' => $newValue,
                    ];
                }
            }

            // Log changes if there are any
            if (!empty($changedFields)) {
                donorsProfileLog::create([
                    'user_id' => Auth::user()->id,
                    'donor_id' => $request->donor_id,
                    'action_type' => $request->action_type,
                    'action_description' => json_encode($changedFields),
                ]);
            }
        }
    }

    public function questionsireslist(Request $request) {
        $donorID = $request->donor_id;
        $visitorList = ScreeningVisitor::select('*')->where('donor_id',$donorID)->get();
        return response()->json($visitorList);
    }

    public function donorresult_list(Request $request) {
        $host = '24.199.105.30';
        $port = 22;
        $username = 'root';
        $password = 'BNlY1M$h63uJJsIg';
        $remoteDir1 = '/root/qualtex_test/result';
        $remoteDir2 = '/root/qualtex_test/manifest';

        $Manifestresultssftp = Manifestresultssftp::orderby('id', 'desc')->pluck('id', 'file_name')->toArray();
        //dd($Manifestresultssftp);

        // Connect to the SFTP server
        $sftp = new SFTP($host, $port);
        if (!$sftp->login($username, $password)) {
            // Authentication failed
            return response()->json(['error' => 'Failed to connect to SFTP server.']);
        }

        // Get the list of files in the remote directory
        $files1 = $sftp->nlist($remoteDir1);

        // Filter out directories and fetch the last modified date
        foreach ($files1 as $file) {
            if (!$sftp->is_dir($remoteDir1 . '/' . $file)) {
                $filePath = $remoteDir1 . '/' . $file;
                $lastModified = $sftp->stat($filePath)['mtime'] ?? null; // Use 'mtime' for last modified time
                $filesWithDates[$file] = $lastModified ? date('Y-m-d H:i:s', $lastModified) : 'Unknown';
            }
        }

        // Sort the files array in descending order
        rsort($files1);

        // Get the list of files in the remote directory
        $files2 = $sftp->nlist($remoteDir2);

        // Filter out directories from the list
        $files2 = array_filter($files2, function($file) use ($sftp, $remoteDir2) {
            return !$sftp->is_dir($remoteDir2 . '/' . $file);
        });

        // Sort the files array in descending order
        rsort($files2);

        // Pass the list of files to the view
        return view('donor.donorresult.donor_result_list', compact('files1','files2','remoteDir1', 'remoteDir2', 'filesWithDates', 'Manifestresultssftp'));
    }

    public function donorresult_add(Request $request) {
        return view('donor.donorresult.donor_result_add');
    }

    public function donorresult_store(Request $request) {
        $request->validate([
            'file' => 'required|file',
        ]);
        
        // Get the uploaded file
        $file = $request->file('file');
        
        // SFTP connection settings
        $host = '24.199.105.30';
        $port = 22;
        $username = 'root';
        $password = 'BNlY1M$h63uJJsIg';
        $remoteDir = '/root/qualtex_test/result';
        
        // Connect to the SFTP server
        $sftp = new SFTP($host, $port);
        if (!$sftp->login($username, $password)) {
            // Authentication failed
            return response()->json(['error' => 'Failed to connect to SFTP server.']);
        }
        
        // Check if the directory exists, create it if not
        if (!$sftp->is_dir($remoteDir)) {
            if (!$sftp->mkdir($remoteDir, -1, true)) {  // -1 is for default permissions, 'true' enables recursive creation
                return back()->with('error', 'Failed to create directory on SFTP server.');
            }
        }
        
        // Upload the file to the specified directory
        if ($sftp->put($remoteDir . '/' . $file->getClientOriginalName(), $file->get())) {
            // File uploaded successfully
            return redirect('admin/donorresultlist')->with('success', 'File uploaded successfully.');
        } else {
            // Failed to upload file
            return back()->with('error', 'Failed to upload file to SFTP server.');
        }        
    }

    public function dummy_result($visitorId,Request $request){
    

        // Find the visitor record with the matching visitorId
        $visitor = ScreeningVisitor::where('visitId', $visitorId)->first();
        // dd($visitor);
        // echo "<pre>";print_r($visitor);die;
        if ($visitor) {
            $donorSampleMaster = DonorSampleMaster::where('visitId',$visitorId)->where('status','2')->get();
            // dd($donorSampleMaster->count());
            
            // echo $visitor;die;
            // If the visitor record exists, check if manifest_id is null or empty
            if (($visitor->manifest_id == "" || $visitor->manifest_id == NULL) && $donorSampleMaster->count()  > 0) {
                // Generate a random manifest_id starting with "SHB" followed by 6 numbers
                $manifestId = "SHB" . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);

                // Update the visitor record with the generated manifest_id
                $visitor->manifest_id = $manifestId;
                $visitor->save(); // Save the updated record

                $currentDate = date('Ymd');
                $manifestFileContent = "$manifestId,$currentDate,HCV,HIV,HBS,SHBV,SHCV,SHIV,ALBUM,ALP1,ALP2,BETA,GAMMA,ABY\r\n";

                // $fileContent = "1350,{$manifestId},,ALBUM,2.54\n";
                // $fileContent .= "1350,{$manifestId},,ALP1,0.27\n";
                // $fileContent .= "1350,{$manifestId},,ALP2,0.50\n";
                // $fileContent .= "1350,{$manifestId},,BETA,0.73\n";
                // $fileContent .= "1350,{$manifestId},,GAMMA,0.87\n";
                // $fileContent .= "1350,{$manifestId},,RPR,N\n";
                // $fileContent .= "1350,{$manifestId},,TPV,5.9\n";

                // $fileContent = "1350,{$manifestId},,ALBUM,2.54\r\n";
                // $fileContent .= "1350,{$manifestId},,Alpha1,0.27\r\n";
                // $fileContent .= "1350,{$manifestId},,Alpha2,0.50\r\n";
                // $fileContent .= "1350,{$manifestId},,Beta,0.73\r\n";
                // $fileContent .= "1350,{$manifestId},,Gamma,0.87\r\n";
                // $fileContent .= "1350,{$manifestId},,RPR,N\r\n";
                // $fileContent .= "1350,{$manifestId},,TP,5.9\r\n";
                $fileContent =''; 
                foreach ($donorSampleMaster as $key => $sample) {
                    if($sample->type == '1'){
                        $fileContent .= "1350,{$manifestId},,HCV,P\r\n";
                        $fileContent .= "1350,{$manifestId},,HIV,P\r\n";
                        $fileContent .= "1350,{$manifestId},,HBS,N\r\n";
                    }else if($sample->type == '2'){
                        $fileContent .= "1350,{$manifestId},,SHCV,N\r\n";
                        $fileContent .= "1350,{$manifestId},,SHIV,N\r\n";
                        $fileContent .= "1350,{$manifestId},,SHBV,P\r\n";
                        $fileContent .= "1350,{$manifestId},,SHAV,P\r\n";
                        $fileContent .= "1350,{$manifestId},,SPARV,P\r\n";
                    }else if($sample->type == '3'){
                        $fileContent .= "1350,{$manifestId},,ABY,2.54\r\n";
                    }else if($sample->type == '4'){
                        $fileContent .= "1350,{$manifestId},,ALBUM,2.54\n";
                        $fileContent .= "1350,{$manifestId},,ALP1,0.27\n";
                        $fileContent .= "1350,{$manifestId},,ALP2,0.50\n";
                        $fileContent .= "1350,{$manifestId},,BETA,0.73\n";
                        $fileContent .= "1350,{$manifestId},,GAMMA,0.87\n";
                    }
                }
                // $fileContent .= "1350,{$manifestId},,RPR,N\n";
                // $fileContent .= "1350,{$manifestId},,TPV,5.9\n";

                // $fileContent = "1350,{$manifestId},,ALBUM,2.54\r\n";
                // $fileContent .= "1350,{$manifestId},,Alpha1,0.27\r\n";
                // $fileContent .= "1350,{$manifestId},,Alpha2,0.50\r\n";
                // $fileContent .= "1350,{$manifestId},,Beta,0.73\r\n";
                // $fileContent .= "1350,{$manifestId},,Gamma,0.87\r\n";
                // $fileContent .= "1350,{$manifestId},,RPR,N\r\n";
                // $fileContent .= "1350,{$manifestId},,TP,5.9\r\n";

                // Server details
                $server = '24.199.105.30';
                $port = 22;
                $username = 'root';
                $password = 'BNlY1M$h63uJJsIg';
                $remoteFilePath = '/root/qualtex_test/result/manifest_result_' . $manifestId . '.txt';
                $manifestRemoteFilePath = '/root/qualtex_test/manifest/manifest_' . $manifestId . '.txt';

                // Connect to the server via SFTP
                $sftp = new SFTP($server);
                if (!$sftp->login($username, $password)) {
                    // Handle login failure
                    return response()->json(['error' => 'Failed to connect to the server']);
                }

                if (!$sftp->put($remoteFilePath, $fileContent)) {
                    // Handle file write failure
                    return response()->json(['error' => 'Failed to create file on the server']);
                }

                if (!$sftp->put($manifestRemoteFilePath, $manifestFileContent)) {
                    // Handle file write failure for manifest file
                    return response()->json(['error' => 'Failed to create manifest file on the server']);
                }

                $fileId = 1350; // Assuming this is static
                $testTypes = ['ALBUM', 'ALP1', 'ALP2', 'BETA', 'GAMMA', 'RPR', 'TPV'];
                $testResults = [2.54, 0.27, 0.50, 0.73, 0.87, 'N', 5.9]; // Assuming this is static

                // foreach ($testTypes as $index => $testType) {
                //     $manifestResult = new Manifestresultssftp();
                //     $manifestResult->file_name = 'manifest_' . $manifestId . '.txt';
                //     $manifestResult->file_id = $fileId;
                //     $manifestResult->manifest_id = $manifestId;
                //     $manifestResult->blank_one = null;
                //     $manifestResult->test_type = $testType;
                //     $manifestResult->test_result = $testResults[$index];
                //     // Assuming test status is always 1 (Pass)
                //     $manifestResult->test_status = null;
                //     $manifestResult->test_perform_date = date('Y-m-d H:i:s');
                //     $manifestResult->save();
                // }

                $this->donorresult_readfile($request, 'manifest_result_' . $manifestId . '.txt');
            }
        }
        return  back()->with('success', 'Test Results Added.');
    }

    public function donorresult_readfile(Request $request, $file) {

        $host = '24.199.105.30';
        $port = 22;
        $username = 'root';
        $password = 'BNlY1M$h63uJJsIg';
        $remoteDir = '/root/qualtex_test/result';

        // Connect to the SFTP server
        $sftp = new SFTP($host, $port);
        if (!$sftp->login($username, $password)) {
            // Authentication failed
            return response()->json(['error' => 'Failed to connect to SFTP server.']);
        }
        $manifestId = null;
        // Get the contents of the file
        $contents = $sftp->get($remoteDir . '/' . $file);
        $is_destroid = 0;
        // Process each line of the file
        $lines = explode("\n", $contents);
        foreach ($lines as $line) {
            // Trim the line to remove leading/trailing whitespace
            $line = trim($line);

            // Check if the line is empty
            if (!empty($line)) {
                // Split the line by comma
                $data = explode(',', $line);

                // Check if the array has at least 5 elements
                if (count($data) >= 5) {
                    $manifestId = $data[1];
                    // Store the data in the database
                    
                    if(($data[4] == 'N' || $data[4] == 'P')){
                        $result = Manifestresultssftp::create([
                            'file_name' => $file,
                            'file_id' => (int) $data[0],
                            'manifest_id' => $data[1],
                            'blank_one' => $data[2],
                            'test_type' => $data[3],
                            'test_result' => $data[4],
                        ]);
                    }else{
                        $result = Manifestresultssftp::create([
                            'file_name' => $file,
                            'file_id' => (int) $data[0],
                            'manifest_id' => $data[1],
                            'blank_one' => $data[2],
                            'test_type' => $data[3],
                            'test_result' => (float) $data[4],
                        ]);
                    }
                    $issue_id = null;
                    $deferral_id = null;
                    $schedule_activities_id = null;
                    // Check if the result was successfully created
                    if ($result) {
                        // Retrieve test parameters for the test type
                        // $testParameters = DonorResultParameter::where('test_type', $data[3])->first();
                        $testParameters = Donortestparameter::where('parameter_name', $data[3])->first();

                        // echo "<pre>";print_r($testParameters);
                        // die;
                        // echo "min_value". $testParameters->min_value;
                        // echo "max_value". $testParameters->max_value;
                        // echo $testParameters->min_value;
                        // Check if test parameters exist
                        if ($testParameters) {
                            // Check if the test result is within the specified range
                            if ($data[4] >= $testParameters->min_value && $data[4] <= $testParameters->max_value) {
                                // Test result within range
                                // Perform any additional actions if needed
                                // echo "IF";
                            } else {
                                // Test result out of range
                                // Perform any additional actions if needed
                                // echo "else";
                                // $issue = new Issue();            
                                // $issue->note = 'Donor Result Fail';
                                // $issue->date = date("Y-m-d H:i:s");
                                // $issue->manifest_id = $data[1];
                                // $issue->test_type = $data[3];
                                // $issue->issue_type = $testParameters->issue_type;
                                // // $issue->donor_id = $donorID->donor_id;
                                // // $issue->type = '2';
                                // $issue->save();

                                // if ($testParameters->deferral_type == 2) {
                
                                //     $deferral = new Deferrals();            
                                    
                                //     $deferral->deferral_start = date("Y-m-d H:i:s");
                                //     // $deferral->note_id = $addNote->id;

                                //     // Add deferralDays to the current date
                                //     $deferralDays = $testParameters->temporary_deferral_duration;
                                //     // $deferralDays = $request->input('deferralDays');
                                //     $currentDateTime = new DateTime();
                                //     $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                                //     $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                                //     $deferral->deferral_days = $deferralDays;
                                //     $deferral->status = '0';
                                //     $deferral->save();

                                //     $scheduleActivities = new ScheduleActivities;
                                //     $scheduleActivities->activity_name = 'Result Fail';
                                //     // $scheduleActivities->notes = $request->bill_of_lading;
                                //     $scheduleActivities->manifests_id = $data[1];
                                //     $scheduleActivities->save();

                                // $matchingTask = Tasks::select('id')->where('issue_type', $testParameters->issue_type)->get();

                                $matchingTask = Tasks::select('id')->where('issue_type', $testParameters->issue_type)->get();
                                $issuecollectionException = IssuecollectionException::select('id')->where('id', $testParameters->issue_type)->first();

                                $visitorData = ScreeningVisitor::select('visitId','donor_id')
                                                ->where('manifest_id',$data[1])
                                                ->first();
                                // echo "<pre>";print_r($visitorData);die;

                                // Extracting IDs from the collection
                                $taskIds = $matchingTask->pluck('id')->toArray();

                                // Combining IDs into a comma-separated string
                                $taskIdsString = implode(',', $taskIds);

                                $issue = new Issue();            
                                $issue->note = 'Donor Result Fail';
                                $issue->date = date("Y-m-d H:i:s");
                                $issue->manifest_id = $data[1];
                                $issue->test_type = $data[3];
                                $issue->issue_type = $testParameters->issue_type;
                                $issue->task_id = $taskIdsString;
                                $issue->save();
                                $issue_id = $issue->id;

                                if ($matchingTask->isNotEmpty()) {
                                    foreach ($matchingTask as $task) {
                                        $donortesttasklog = new Donortesttasklog();
                                        $donortesttasklog->visit_id = $visitorData->visitId;
                                        $donortesttasklog->donor_id = $visitorData->donor_id;
                                        $donortesttasklog->manifest_id = $data[1];
                                        $donortesttasklog->issue_id = $issue_id;
                                        $donortesttasklog->task_id = $task->id; // Access id like this
                                        $donortesttasklog->test_type = $data[3];
                                        $donortesttasklog->save();
                                    }
                                }

                                $donorcollectionissuetasklog = new Donorcollectionissuetasklog();
                                $donorcollectionissuetasklog->visit_id = $visitorData->visitId;
                                $donorcollectionissuetasklog->donor_id = $visitorData->donor_id;
                                $donorcollectionissuetasklog->manifest_id = $data[1];
                                $donorcollectionissuetasklog->issue_id = $issue_id;
                                $donorcollectionissuetasklog->collection_issue_id = $issuecollectionException->id;
                                $donorcollectionissuetasklog->test_type = $data[3];
                                $donorcollectionissuetasklog->save();


                                if ($testParameters->deferral_type == 2) {
                                    $deferral = new Deferrals();            
                                    $deferral->deferral_start = date("Y-m-d H:i:s");
                                    $deferralDays = $testParameters->temporary_deferral_duration;
                                    $currentDateTime = new DateTime();
                                    $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                                    $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');
                                    $deferral->deferral_days = $deferralDays;
                                    $deferral->status = '0';
                                    $deferral->save();
                                    $deferral_id = $deferral->id;

                                    $scheduleActivities = new ScheduleActivities;
                                    $scheduleActivities->activity_name = 'Result Fail';
                                    $scheduleActivities->manifests_id = $data[1];
                                    $scheduleActivities->save();
                                    $schedule_activities_id = $scheduleActivities->id;

                                    
                                    $donor_lab_result_log = new Donor_lab_result_log;
                                    $donor_lab_result_log->visitId = $visitorData->visitId;
                                    $donor_lab_result_log->manifests_id = $data[1];
                                    $donor_lab_result_log->issue_id = $issue_id;
                                    $donor_lab_result_log->deferral_id = $deferral_id;
                                    $donor_lab_result_log->schedule_activities_id = $schedule_activities_id;
                                    $donor_lab_result_log->manifest_results_sftp_id = $result->id;
                                    $donor_lab_result_log->save();
                                }
                            }
                        } else {
                            // Test parameters not found
                            // Handle this case as needed
                        }
                        // $donor_lab_result_log = new Donor_lab_result_log;
                        // $donor_lab_result_log->visitId = $visitorData->visitId;
                        // $donor_lab_result_log->manifests_id = $data[1];
                        // $donor_lab_result_log->issue_id = $issue->id;
                        // $donor_lab_result_log->deferral_id = $deferral->id;
                        // $donor_lab_result_log->schedule_activities_id = $scheduleActivities->id;
                        // $donor_lab_result_log->manifest_results_sftp_id = $result->id;
                        // $donor_lab_result_log->save();

                        // $donor_lab_result_log = new Donor_lab_result_log;
                        // $donor_lab_result_log->visitId = $visitorData->visitId;
                        // $donor_lab_result_log->manifests_id = $data[1];
                        // $donor_lab_result_log->issue_id = $issue_id;
                        // $donor_lab_result_log->deferral_id = $deferral_id;
                        // $donor_lab_result_log->schedule_activities_id = $schedule_activities_id;
                        // $donor_lab_result_log->manifest_results_sftp_id = $result->id;
                        // $donor_lab_result_log->save();
                        
                    } else {
                        // Failed to create the result
                        // Handle this case as needed
                    }
                } else {
                    // Incomplete line
                    // Log an error or handle this case as needed
                }
            }

        }
        $visitorData = ScreeningVisitor::select('visitId','donor_id')
                    ->where('manifest_id',$manifestId)
                    ->first();
        $donorData = DB::table('manifest_results_sftp')
                    ->join('screening_visitors', 'manifest_results_sftp.manifest_id', '=', 'screening_visitors.manifest_id')
                    ->where('screening_visitors.donor_id', $visitorData->donor_id)
                    ->groupBy('manifest_results_sftp.manifest_id')
                    ->get()->count();
        // dd([$donorData,$visitorData->donor_id]);
        if($is_destroid == 1){
            // Donor::where('id', $visitorData->donor_id)->update(['donor_status' => 'Permanently Destroyed']);
            InventoryForDonor::where('donorId', $visitorData->donor_id)->update(['unitStatus' => 'Permanently Destroyed']);
        }
        if($donorData == 2&& $is_destroid != 1){
            Donor::where('id', $visitorData->donor_id)->update(['donor_status' => 'Qualfied']);
            InventoryForDonor::where('donorId', $visitorData->donor_id)->update(['unitStatus' => 'Qualfied']);
        }

        // die;
        // Optionally, you can provide a success message or redirect the user
        return redirect()->back()->with('success', 'File read and data stored successfully.'); 

    }

    public function donorcloseform($visitId)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        return view('donor.donorcloseform', compact('visitId','donorData'));
    }

    public function donorcloseformsubmite(Request $request)
    {
        $visitId = $request->input('visitId');
        $currentDateTime = Carbon::now();

        ScreeningVisitor::where('visitId', $visitId)->update([
            'status' => 4,
            'visitor_close_date_time' => $currentDateTime,
        ]);

        return redirect()->route('queue.index')->with('success', 'Donor close successfully');
    }

    public function donorloglist(Request $request)
    {

    }

    public function donorForm(){
        $form = DonorActiveForm::select('forms.*', 'donor_active_form.id')->leftJoin('forms', 'forms.id', 'donor_active_form.form_id')->where('donor_active_form.donor_id', Auth::guard('donors')->user()->id)->where('donor_active_form.isActive', 'Yes')->first();
        if(empty($form)){
            $queuestatus = QueueStatus::where('donor_id', Auth::guard('donors')->user()->id)->where('status', 1)->first();
            if(!empty($queuestatus)){
                $category = QuestionCategory::where('slug', $queuestatus->stage)->first();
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
                $donorID = ScreeningVisitor::select('donor_id')->where('visitId',$queuestatus->visitId)->first();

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

                $slug = $category->slug;

                $visitId = $queuestatus->visitId;

                return view('donor-panel.cjquestions', compact('category', 'slug','questions','questionFields','visitId','formgroupDonor','donorID','getmediticationdata','donorIDCount','daysDifference','monthsDifference'));
            }
            else{
                $formSumissions = FormSubmission::where('donor_id', Auth::guard('donors')->user()->id)->orwhere('user_id', Auth::guard('donors')->user()->id)->get();
                if($formSumissions->count() <= 0){
                    return redirect('form-ds');
                }
                elseif($formSumissions->count() < 4 && $formSumissions->count() >= 1){
                    return redirect('form-y');
                }
                else{
                    //$queuestatus = QueueStatus::where('donor_id', Auth::guard('donors')->user()->id)->where('status', '>', 1)->first();
                    QueueStatus::where(['donor_id' => Auth::guard('donors')->user()->id, 'status' => 16])->update(['stage' => QueueStatus::PHYSICAL_STAGE, 'status' => '9']);
                    $complete = 'Thank you for fill up all forms.';
                    return view('donor-panel.cjquestions', compact('complete'));
                }
            }
        }
        else{
            return view('donor-panel.donor-form', compact('form'));
        }
    }

    public function submitDonorForm(Request $request){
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

        /*$complete = 'Thank you for fill up form.';
        return view('donor-panel.cjquestions', compact('complete'));*/
        return redirect('form-y');
    }

    public function signatureDataSave(Request $request){
        $created_by = Auth::guard('donors')->user()->id;

        $find_form_id = Forms::where('form_id', $request->form_id)->first();
        $visit_id = ScreeningVisitor::select('visitId')->where('donor_id',Auth::guard('donors')->user()->id)->first();
        $request['visit_id'] = $visit_id->visitId;
        $checkdata = Formsignature::where(['form_id' => $find_form_id->id, 'created_by' => $created_by, 'visit_id' => $visit_id->visitId])->first();
        if(empty($checkdata)){
            $formsignature = new Formsignature();
        }
        else{
            $formsignature = Formsignature::find($checkdata->id);
        }
        $formsignature->form_id = $find_form_id->id;
        $formsignature->created_by = $created_by;
        $formsignature->sigImageData = $request->input('sigImageData');
        $formsignature->sigRawData = $request->input('sigImageData');
        $formsignature->form_signature_id = "";
        $formsignature->visit_id = $visit_id->visitId;
        $formsignature->save();
    }

    public function submitForm(Request $request){
        $find_form_id = Forms::where('form_id', $request->form_name)->first();
        $data = $request->all();
        unset($data['_token']);
        unset($data['form_name']);
        unset($data['next_form']);
        $visit_id = ScreeningVisitor::select('visitId')->where('donor_id',Auth::guard('donors')->user()->id)->orderBy('id', 'DESC')->first();
        $request['visit_id'] = $visit_id->visitId;
        if(!empty($find_form_id)){
            $getId = FormSubmission::updateOrCreate(['visit_id' => $visit_id->visitId,'form_id' => $find_form_id->id,'user_id' => Auth::guard('donors')->user()->id],[$request->all()]);
            foreach($data as $key => $insertData){
                FormSubmissionData::updateOrCreate(['form_submissions_id' => $getId->id, 'form_id' => $find_form_id->id, 'field_id' => $key, 'field_value' => $insertData],['field_id' => $key, 'field_value' => $insertData]);
            }
        }

        if($request->next_form == 'last_form'){
            //$queuestatus = QueueStatus::where('donor_id', Auth::guard('donors')->user()->id)->where('status', '>', 1)->orderBy('id', 'DESC')->first();
            QueueStatus::where(['donor_id' => Auth::guard('donors')->user()->id, 'status' => 16])->update(['stage' => QueueStatus::PHYSICAL_STAGE, 'status' => '9']);
            $complete = 'Thank you for fill up all forms.';
            return view('donor-panel.cjquestions', compact('complete'));
        }
        else{
            return redirect($request->next_form);
        }
    }

    public function logoutDonor(){
        Auth::guard('donors')->logout();

        return redirect('donor-login');
    }

    public function submitFrontForm(Request $request){
        $find_form_id = Forms::where('form_id', $request->form_id)->first();
        $data = $request->all();
        $visit_id = ScreeningVisitor::select('visitId')->where('visitId',$request->visitId)->orderBy('id', 'DESC')->first();
        $request['visit_id'] = $request->visitId;
        if(!empty($find_form_id)){
            PhysicalScreening::where('visitId', $request->visitId)->update(['is_donor_suitability' => 1]);
            $getId = FormSubmission::updateOrCreate(['visit_id' => $request->visitId,'form_id' => $find_form_id->id,'user_id' => Auth::user()->id],[$request->all()]);
            foreach($data as $key => $insertData){
                FormSubmissionData::updateOrCreate(['form_submissions_id' => $getId->id, 'form_id' => $find_form_id->id, 'field_id' => $key, 'field_value' => $insertData],['field_id' => $key, 'field_value' => $insertData]);
            }
        }

        return redirect()->to('admin/screening/physical/'.$request->visitId);
    }

    public function resetPhysicalAfterSixMonths(){
        $screeningData = ScreeningVisitor::with(['phlebotomy', 'samplesget'])
            /*->whereHas('phlebotomy', function ($query) {
                $query->whereNotNull('results_sent_at')
                    ->whereNull('results_received_at');
            })*/
            ->where('visit_datetime', '<', Carbon::now()->subDays(160))
            ->get();
        if(!empty($screeningData)){
            foreach($screeningData as $singleData){
                if($singleData->samplesget->isNotEmpty()){
                    foreach($singleData->samplesget as $spedata){
                        dd($spedata);
                        if($spedata->type == '4' && $spedata->type < Carbon::now()->subDays(160)){
                            dd('test');
                        }
                    }
                }
                /*PhysicalScreening::where('visitId', $singleData->visitId)->delete();
                ScreeningVisitor::where('visitId', $singleData->visitId)->update(['return_visitor' => 0, 'visit_datetime' => Carbon::now()->format('Y-m-d H:i:s')]);
                QueueStatus::where('visitId', $singleData->visitId)->update(['stage' => 'physical', 'status' => 8, 'visit_datetime' => Carbon::now()->format('Y-m-d H:i:s')]);*/
            }
        }
    }

    public function showQueue($id, $visitIdArg){
        $affectedRows = DB::table('screening_visitors')
            ->where('donation_datetime', '<', date('Y-m-d H:i:s', strtotime('-12 hours')))
            ->where('donation_status', 'CORE FREEZING')
            ->update([
                'donation_status' => 'LOOSE UNIT',
                'donation_datetime' => date('Y-m-d H:i:s')
            ]);

        $visitId = '';
        $donor = Donor::with('screening_visitors')->find($id);
        if($donor != "") {
            if(!empty($donor->screening_visitors[0]) && $donor->screening_visitors[0]->visitId != ""){
                $visitId = $donor->screening_visitors[0]->visitId;
            }
        }

        $deferralData = "";
        $donorNotes = DonorNote::select('*')->where('donor_id', $id)->get();
        $impairmentsNotes = DonorNote::select('*')->where('donor_id', $id)->where('type','42')->orderBy('id','desc')->get();
        $donorIssue = Issue::select('*')->where('type','3')->where('donor_id', $id)->get();
        $fieldsListsall = FieldsList::where('type','note_type')->get();
        $noteType = FieldsList::select('*')->where('type','note_type')->get();
        $issuetypes = FieldsList::select('*')->where('type','issue_type')->get();
        $fieldsLists = FieldsList::select('*')->where('status','1')->where('type','visit_type_list')->get();
        $deferral_codes = DeferralCodeMatrix::where('is_active','1')->latest()->get();
        $checkIns = CheckIn::select('fields_list.name as fieldsListTypeName','check_in.note')
                    ->leftjoin('fields_list','fields_list.id','check_in.fields_list_id')
                    ->where('donor_id', $id)
                    ->get();
        $lastvisit = ScreeningVisitor::select('*')->where('visitId',$visitIdArg)->first();
        $allvisit = ScreeningVisitor::where('screening_visitors.donor_id', $id)
            ->join('medical_screenings', 'medical_screenings.visitId', '=', 'screening_visitors.visitId')
            ->join('queue_statuses', 'screening_visitors.visitId', '=', 'queue_statuses.visitId')
            ->join(DB::raw('(SELECT visitId, MAX(created_at) AS max_created_at FROM medical_screenings GROUP BY visitId) AS latest_medical_screenings'), function ($join) {
                $join->on('medical_screenings.visitId', '=', 'latest_medical_screenings.visitId')
                    ->on('medical_screenings.created_at', '=', 'latest_medical_screenings.max_created_at');
            })
            ->latest('screening_visitors.created_at')
            ->select('screening_visitors.*', 'queue_statuses.status as queue_statuses', 'medical_screenings.ucn')
            ->get();

        if($donor) {
            if($donor->deferral_temporary == '1'){
                $deferralData = Deferrals::select('deferral_end')->where('donor_id', $id)->latest()->first();
            }
            $notes = PhysicalNotes::with('physicalNotesType')->where('donor_id', $donor->donorID)->get();
            $visitId = !empty($donor->screening_visitors[0]->visitId) ? $donor->screening_visitors[0]->visitId : '';
            $modelId = AssociateForms::select('id')->where('visitId',$visitId)->first();
            if ($modelId) {
                $imgName = Media::select('*')->where('model_id',$modelId->id)->first();
            }
        }

        $activeForm = DonorActiveForm::where('donor_id', $id)->where('isActive', 'Yes')->latest()->first();

        $collectionissuelogs = $deviationdetail = $deviationdetails = [];
        if(!empty($donor->screening_visitors)){
            foreach($donor->screening_visitors as $screening_visitors){
                $deviationdetails = Deviation::select('deviation.*','users.first_name','users.last_name')
                ->leftJoin('users','users.id','deviation.created_by')
                ->where('deviation.visitId',$screening_visitors->visitId)
                ->first();
                
                if(!empty($deviationdetails)){
                    break;
                }
            }
    
            if(!empty($deviationdetails)){
                $collectionissuelogs = Deviationlog::select('deviation_log.*','users.first_name','users.last_name')
                ->leftJoin('users','users.id','deviation_log.created_by')
                ->where('collection_exception_event_id',$deviationdetails->id)
                ->get();
        
                $deviationdetail = Deviationdetail::select('*')
                ->where('collection_exception_event_id',$deviationdetails->id)
                ->first();
            }
        }

        $fetchAllCollectionExceptionEvents = Collectionexceptionevent::with('collectionEvent', 'collectionExceptions', 'createdBy')->where('visitId', $visitIdArg)->get();

        $getPhysical = [];
        $getFirstVisit = ScreeningVisitor::where('donor_id',$id)->orderBy('id', 'asc')->first();
        if(!empty($getFirstVisit)){
            $getPhysical = PhlebotomyScreening::where('visitId', $getFirstVisit->visitId)->first();
        }

        $visitIdArg = QueueStatus::where('visitId', $visitIdArg)->first();

        $fetchPhysicalScreenData = $this->fetchPhysicalScreenData($id);

        $fetchCdcsData = $this->fetchCdcsData($id);

        $fetchSamples = $this->fetchSamples($id);

        $fetchScreeningResultAll = $this->fetchScreeningResultAll($id);

        // Group all data by visitId
        $groupedData = [];
        foreach ($fetchScreeningResultAll['medicaldata'] as $data) {
            $groupedData[$data->visitId]['medical'][] = $data;
        }
        foreach ($fetchScreeningResultAll['physicalData'] as $data) {
            $groupedData[$data->visitId]['physical'][] = $data;
        }
        foreach ($fetchScreeningResultAll['phlebotomyData'] as $data) {
            $groupedData[$data->visitId]['phlebotomy'][] = $data;
        }

        $fetchPhlebotomyData = $this->fetchPhlebotomyData($id);

        $collection = DonorSampleMaster::where('visitId', $visitId)->where('type', 4)->first();

        // return $activeForm->form_id;die;
        if (isset($modelId)) {
            return view('donor.show_profile', compact('donor', 'notes','modelId','imgName','donorNotes',
                'impairmentsNotes','donorIssue','id','fieldsListsall','issuetypes','fieldsLists',
                'checkIns','deferralData','visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'visitIdArg', 'fetchAllCollectionExceptionEvents',
                'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
            ));
        }else{
            if($donor != ""){
                return view('donor.show_profile', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'visitId','lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'visitIdArg', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
                ));
            }
            else{
                return view('donor.show_profile', compact('donor','id','fieldsLists','checkIns',
                    'fieldsListsall','issuetypes','donorNotes','impairmentsNotes','donorIssue','deferralData',
                    'lastvisit', 'deferral_codes','allvisit','activeForm',
                    'deviationdetails', 'collectionissuelogs', 'deviationdetail', 'getPhysical', 'visitIdArg', 'fetchAllCollectionExceptionEvents',
                    'fetchPhysicalScreenData', 'fetchCdcsData', 'fetchSamples', 'groupedData', 'fetchPhlebotomyData', 'noteType', 'collection'
                ));
            }
        }
    }

    public function fetchDonorProfileLogs(Request $request){
        $fetchLogs = PhysicalNotes::with('users', 'physicalNotesType')->where('donor_id', $request->donor_id)->get();
        // dd($fetchLogs);
        $medication_status = ['1'=> 'Approved','2'=>'Doctor Approval',' History'];

        return view('donor.components.show_profile_logs', compact('fetchLogs','medication_status'));
    }

    public function fetchPhysicalScreenData($donorId){
        $screeningData = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();
        $physicalData = PhysicalScreening::whereIn('visitId', $screeningData)->get();

        return $physicalData;
    }

    public function fetchCdcsData($donorId){
        $screeningData = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();
        $cdcsData = MedicalScreening::whereIn('visitId', $screeningData)->get();

        return $cdcsData;
    }

    public function fetchCollections($id){
        
    }

    public function fetchSamples($donorId){
        $screeningData = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();
        $fetchSample = DonorSampleMaster::whereIn('visitId', $screeningData)->get();

        return $fetchSample;
    }

    public function fetchScreeningResultAll($donorId){
        $screeningData = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();

        $medicalData = MedicalScreening::whereIn('visitId', $screeningData)->get();

        $physicalData = PhysicalScreening::whereIn('visitId', $screeningData)->get();

        $phlebotomyData = PhlebotomyScreening::whereIn('visitId', $screeningData)->get();

        return ['medicaldata' => $medicalData, 'physicalData' => $physicalData, 'phlebotomyData' => $phlebotomyData];
    }

    public function fetchPhlebotomyData($donorId){
        $screeningData = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();
        $phlebotomyData = PhlebotomyScreening::whereIn('visitId', $screeningData)->get();

        return ['phlebotomyData' => $phlebotomyData, 'screeningData' => $screeningData];
    }
}
