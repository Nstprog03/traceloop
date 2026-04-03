<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\CollectionExceptions;
use App\Models\collectionScreeningForm;
use App\Models\DeviationSecond;
use App\Models\EquipmentIssueTaskLogs;
use App\Models\FormSubmission;
use App\Models\FormSubmissionData;
use App\Models\formsVisit;
use App\Models\InventoryForDonor;
use App\Utils\ResponseUtil;
use Exception;
use Auth;
use DB;
use Illuminate\Support\Facades\Schema;
use Milon\Barcode\DNS1D;
use phpseclib3\Net\SFTP;
use Illuminate\Support\Facades\Response;
use App\Models\QuestionField;
use App\Models\Donorcollectionissuetasklog;
use App\Models\Donorpaymentstag;
use App\Models\Manifestresultssftp;
use App\Models\Collectionevent;
use App\Models\Outbounddonorcheck;
use App\Models\Collectionissuedetail;
use App\Models\Collectionissuelog;
use App\Models\Visitorcollectionissuetask;
use App\Models\IssuecollectionException;
use App\Models\Collectionexceptionevent;
use App\Models\CollectionException;
use App\Models\ScheduleActivities;
use App\Models\FieldsList;
use App\Models\Donor;
use App\Models\MedicalScreeningNotes;
use App\Models\Forms;
use App\Models\Question;
use App\Models\Manifest;
use App\Models\Allergies;
use App\Models\Submition;
use App\Models\QueueStatus;
use App\Models\Appointment;
use App\Models\DonorCollection;
use App\Models\ManifestDetails;
use App\Models\ScreeningVisitor;
use App\Models\DonorSampleMaster;
use App\Models\QuestionCategory;
use App\Models\MedicalScreening;
use App\Models\PhysicalScreening;
use App\Models\PhlebotomyScreening;
use App\Models\AssociateForms;
use App\Models\SampleInventory;
use App\Models\PhysicalMedicationDetails;
use App\Models\BodyParameters;
use App\Models\Donortestparameter;
use App\Models\Issue;
use App\Models\Deferrals;
use App\Models\DonorNote;
use App\Models\BarcodeSequence;
use App\Models\NoteType;
use App\Http\Requests\CreateDonorRequest;
use App\Http\Requests\CreateManifestRequest;
use App\Http\Requests\UpdateServicesRequest;
use Laracasts\Flash\Flash;
use App\Repositories\UserRepository;
use App\Repositories\FormsRepository;
use App\Repositories\DonorRepository;
use App\Repositories\ManifestRepository;
use App\Repositories\EquipmentRepository;
use App\Repositories\PhlebotomyScreeningRepository;
use App\Repositories\ManifestDetailsRepository;
use App\Repositories\SampleInventoryRepository;
use App\Repositories\CollectionEventRepository;
use App\Repositories\AssociateFormsRepository;
use App\Repositories\PhysicalNoteTypeRepository;
use App\Repositories\PhysicalScreeningRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\Foundation\Application;
use DateTime;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\SftpController;
use App\Http\Controllers\DonorController;

class ScreeningVisitorsController extends AppBaseController {
    /** @var DonorRepository */
    private $servicesRepository;

    /** @var ManifestRepository */
    private $manifestRepo;

    /** @var ManifestDetailsRepository */
    private $manifestDetailsRepo;

    /** @var EquipmentRepository */
    private $equipmentRepository;

    /** @var PhlebotomyScreeningRepository */
    private $phlebotomyScreeningRepository;

    /** @var SampleInventoryRepository */
    private $sampleInventoryRepository;

    /** @var CollectionEventRepository */
    private $collectionEventRepo;

    /** @var UserRepository */
    private $userRepo;

    /** @var FormsRepository */
    private $formRepo;

    /** @var AssociateFormsRepository */
    private $associateFormsRepo;

    /** @var PhysicalNoteTypeRepository */
    private $physicalNoteTypeRepo;

    /** @var PhysicalScreeningRepository */
    private $physicalScreeningRepo;

    private $SftpController;

    public function __construct(DonorRepository $servicesRepo, ManifestRepository $manifestRepo, ManifestDetailsRepository $manifestDetailsRepo, EquipmentRepository $equipmentRepository, PhlebotomyScreeningRepository $phlebotomyScreeningRepository, SampleInventoryRepository $sampleInventoryRepository, CollectionEventRepository $collectionEventRepository, UserRepository $userRepository, FormsRepository $formRepository, AssociateFormsRepository $associateFormsRepo, PhysicalNoteTypeRepository $physicalNoteTypeRepo, PhysicalScreeningRepository $physicalScreeningRepo)
    {
        $this->servicesRepository = $servicesRepo;
        $this->manifestRepo = $manifestRepo;
        $this->manifestDetailsRepo = $manifestDetailsRepo;
        $this->equipmentRepository = $equipmentRepository;
        $this->phlebotomyScreeningRepo = $phlebotomyScreeningRepository;
        $this->sampleInventoryRepository = $sampleInventoryRepository;
        $this->collectionEventRepo = $collectionEventRepository;
        $this->userRepo = $userRepository;
        $this->formRepo = $formRepository;
        $this->associateFormsRepo = $associateFormsRepo;
        $this->physicalNoteTypeRepo = $physicalNoteTypeRepo;
        $this->physicalScreeningRepo = $physicalScreeningRepo;
        $this->SftpController = new SftpController();

        session_start();
    }

    /**
     * @return Application|Factory|View
     */

    public function phlebotomyGetData(Request $request) {
        $collectionEventId = $request->collectionEventId;
        $superSoftCollectionExceptionId = $request->superSoftCollectionExceptionId;
        $visitId = $request->visitId;
        $collectionEvents = [];
        $collectionExceptions = [];

            $collectionExceptions = CollectionException::select('*')
                // ->where('collection_event_id',$request->collectionEventId)
                ->where('id',$request->superSoftCollectionExceptionId)
                ->orderBy('id','desc')
                ->first();
                
            $taskIds = IssuecollectionException::select('issue_collection_exception.id','issue_collection_exception.role_id_for_task' ,'issue_collection_exception.task_id','collection_exception_event.visitId')
            ->leftjoin('collection_exception_event','collection_exception_event.collectionissue_id','issue_collection_exception.id')
            ->where('issue_collection_exception.id',$collectionExceptions->collectionissue_id)
            ->first();

        if ($collectionExceptions != "" || $collectionExceptions != NULL)
        {
            $isCollection = Collectionexceptionevent::where('collection_event_id', $request->collectionEventId)->where('super_soft_collection_exception', $request->superSoftCollectionExceptionId)->where('visitId', $visitId)->first();
            
            //If collection event is MIR Donor Reaction then create deviation
            $checkExceptionIsOverdraw = Collectionevent::where('id', $request->collectionEventId)->first();
            if($checkExceptionIsOverdraw->name == 'MIR-Donor Reaction'){
                
            }

            if(empty($isCollection)) {
                try{
                    $collectionexceptionevent = new Collectionexceptionevent;
                    $collectionexceptionevent->visitId = $visitId;
                    $collectionexceptionevent->collection_event_id = $request->collectionEventId;
                    $collectionexceptionevent->created_by = Auth::id();
                    $collectionexceptionevent->super_soft_collection_exception = $request->superSoftCollectionExceptionId;
                    $collectionexceptionevent->forms_id = $collectionExceptions->form_id;
                    $collectionexceptionevent->collectionissue_id = $collectionExceptions->collectionissue_id;
                    $collectionexceptionevent->save();

                    $fetchAllCollectionExceptionEvents = Collectionexceptionevent::where('visitId', $visitId)->pluck('collection_event_id')->toArray();

                    //If collection event is overdraw then create deviation
                    $checkExceptionIsOverdraw = Collectionevent::whereIn('id', $fetchAllCollectionExceptionEvents)->get();
                    
                    $foundOverdraw = false;
                    $foundDonorReaction = false;

                    foreach ($checkExceptionIsOverdraw as $event) {
                        if ($event->name == 'Overdraw') {
                            $foundOverdraw = true;
                        }
                        if ($event->name == 'MIR-Donor Reaction') {
                            $foundDonorReaction = true;
                        }
                    }

                    if ($foundOverdraw && $foundDonorReaction) {

                        $supersoftexception = CollectionException::where('id', $request->superSoftCollectionExceptionId)->first();
                        $visitMessage = 'Visit Id : ' . $visitId;
                        $deviationMessage = 'A major deviation has been detected for ' . $visitMessage."\r\n".
                        'Super Soft Collection Exception Name : '. $supersoftexception->collection_exception_name;

                        // Data for deviation
                        $dataForDeviation = [
                            'deviation_date' => Carbon::now()->format('Y-m-d'),
                            'created_by' => Auth::user()->id,
                            'error_code' => "Adverse Reaction Created<br>$visitMessage",
                            'deviation_category' => 'Major',
                            'major_deviation' => 1,
                            'investigation_detail' => $deviationMessage,
                            'employee_error' => 'no',
                            'product_discrepancy' => 'no',
                            'equipment_discrepancy' => 'yes',
                            'procedural_discrepancy' => 'yes',
                            'root_cause' => 'Inadequate Sop',
                            'final_product_status' => 'destroyed',
                            'donor_status' => 'temporary_deferral',
                            'equipment_status' => 'returned_to_service',
                            'capa_requirement' => 'no',
                            'collection_event_id' => $request->collectionEventId,
                            'super_soft_collection_event_id' => $request->superSoftCollectionExceptionId,
                            'visitId' => $visitId
                        ];

                        DeviationSecond::updateOrCreate(['error_code' => $dataForDeviation['error_code'], 'deviation_date' => $dataForDeviation['deviation_date']],$dataForDeviation);
                    }
                    else{
                        if($foundOverdraw){
                            $datafordeviation = [
                                'deviation_date' => Carbon::now()->format('Y-m-d'),
                                'created_by' => Auth::user()->id,
                                'error_code' => 'Overdraw Deviation Created<br>Visit Id : '.$visitId,
                                'deviation_category' => 'Minor',
                                'major_deviation' => 0,
                                'investigation_detail' => "A minor deviation has been detected for phlebotomy\r\nvisit id: ".$visitId,
                                'visitId' => $visitId
                            ];
    
                            DeviationSecond::updateOrCreate($datafordeviation, $datafordeviation);
                        }
                    }

                }
                catch(Exception $e){
                    dd('Collectionexceptionevent', $e->getMessage());
                }

                $taskIds = IssuecollectionException::select('issue_collection_exception.id','issue_collection_exception.role_id_for_task' ,'issue_collection_exception.task_id','collection_exception_event.visitId')
                ->leftjoin('collection_exception_event','collection_exception_event.collectionissue_id','issue_collection_exception.id')
                ->where('issue_collection_exception.id',$collectionExceptions->collectionissue_id)
                ->first();
                
                try{
                    if(!empty($taskIdsArray)){

                        $taskIdsArray = explode(',', $taskIds['task_id']);

                        // Loop through each task_id and create a new record in Visitorcollectionissuetask table
                        foreach ($taskIdsArray as $taskId) {
                            if(!empty($taskIds) && !empty($taskId)){
                                $visitorIssueTask = new Visitorcollectionissuetask();
                                $visitorIssueTask->visitId = $visitId;  // Replace with the actual visitId
                                $visitorIssueTask->issue_collection_exception_id = $taskIds->id;  // Replace with the actual issue_collection_exception_id
                                $visitorIssueTask->role_id_for_task = $taskIds->role_id_for_task;
                                $visitorIssueTask->task_id = $taskId;
                                $visitorIssueTask->collection_exception_event_id = $collectionexceptionevent->id;
                                $visitorIssueTask->status = 0;  // Assuming status should be set to 0 (Pending) initially
                            }
                        }
                    }
                    
                }
                catch(Exception $e){
                    dd('task_id', $e->getMessage());
                }

                try{
                    $collectionissuelog = new Collectionissuelog;
                    $collectionissuelog->collection_exception_event_id = $collectionexceptionevent->id;
                    $collectionissuelog->note = 'Issue created.';
                    $collectionissuelog->created_by = Auth::user()->id;
                    $collectionissuelog->save();
                }
                catch(Exception $e){
                    dd('Collectionissuelog', $e->getMessage());
                }

                try{
                    $collectionissuelog = new Collectionissuedetail;
                    $collectionissuelog->collection_exception_event_id = $collectionexceptionevent->id;
                    $collectionissuelog->status = '1';
                    $collectionissuelog->save();
                }
                catch(Exception $e){
                    dd('Collectionissuedetail', $e->getMessage());
                }

                try{
                    $data = [
                        'visit_id' => $visitId,
                        'donor_id' => $request->donorId,
                        'collection_issue_id' => $request->collectionEventId,
                        'status' => '2',
                    ];
                    Donorcollectionissuetasklog::create($data);
                }
                catch(Exception $e){
                    dd('Donorcollectionissuetasklog', $e->getMessage());
                }

                if(!empty($collectionEventId)) {
                    $collectionEvents = DB::select("SELECT * FROM collection_event WHERE id = " . $collectionEventId);
                }
    
                if(!empty($superSoftCollectionExceptionId)) {
                    $collectionExceptions = DB::select("SELECT * FROM collection_exception WHERE id = ". $superSoftCollectionExceptionId);
                }
    
                if(isset($collectionExceptions[0]) && !empty($collectionExceptions[0]->collection_exception_name)) {
                    $response['task'] = DB::select("SELECT * FROM tasks WHERE name = '".$collectionExceptions[0]->collection_exception_name."' order by id desc limit 1");
    
                    $response['allExceptionstasks'] = DB::select("select * from issue_collection_exception where issueCollectionException = '".$collectionExceptions[0]->id."'");
    
                    foreach($response['allExceptionstasks'] as $task) {
                        for($i = 1; $i <= 20; $i++) {
                            $response['allExceptionstasks']['task'][$i] = DB::select("select * from tasks where id = '".$task->{'task_id_'.$i}."'");
                        }
                    }
                }
    
                $data = [
                    'visit_id' => $visitId,
                    'collection_event_id' => $collectionEventId,
                    'super_soft_collection_execption_id' => $superSoftCollectionExceptionId,
                    'note' => $request->note,
                ];
    
                $updateOrCreateData = collectionScreeningForm::updateOrCreate($data, $data);
    
                $collectionSId = $updateOrCreateData->id;
    
                $response['collectionExceptions'] = $collectionExceptions;
                $response['collectionSId'] = $collectionSId;
                $response['collectionEvents'] = $collectionEvents;
                $response['statusCode'] = 200;
                $response['collectionexceptioneventid'] = $collectionexceptionevent->id;
            }
            else {
                $response['message'] = 'Data already taken';
                $response['statusCode'] = 500;
            }
        }

        /* $isCollection = Collectionexceptionevent::where('collection_event_id', $request->collectionEventId)->where('super_soft_collection_exception', $request->superSoftCollectionExceptionId)->where('visitId', $visitId)->first();

        if(empty($isCollection)) {
            
        } else {
            $response['message'] = 'Data already taken';
            $response['statusCode'] = 500;
        } */

        return response()->json($response, 200);
    }

    public function changeDeffral(Request $request) {
        $donor_id = $request->donor_id;
        $donor = Donor::find($donor_id);
        $donor->update([
            'deferral_permanent' => '0',
            'deferral_temporary' => '0',
            'donor_status' => 'Defer',
        ]);
    }

    public function index()
    {
        // $donorImages = Donor::select('image')->where('image', '!=', '')->get();
        // echo "<pre>";print_r($donorImages); // Before pluck and toArray
        // $donorImagesArray = $donorImages->pluck('image')->toArray();
        // echo "<pre>";print_r($donorImagesArray); // After pluck and toArray
        // die;

        // echo "CJ";
        // die;
        $user = Donor::pluck('first_name', 'id')->toArray();

        $user = Donor::whereNotIn('id', function ($query) {
                $query->select('donor_id')->from('screening_visitors');
            })->pluck('first_name', 'id')->toArray();

        // $user = Donor::whereNotIn('id', function ($query) {
        //         $query->select('donor_id')->from('screening_visitors');
        //     })->select('id', 'first_name', 'status')->get()->toArray();



        // $user = Donor::whereNotIn('id', function ($query) {
        //             $query->select('donor_id')->from('screening_visitors');
        //         })->pluck('first_name', 'id')->toArray();

        // echo "<pre>";print_r($user);die;

        return view('screening.indexlist',compact('user'));
    }

    public function saveVisitDate(Request $request) {
        $id = $request->id;
        $value = $request->value;

        $screeningfind = ScreeningVisitor::where('id', $id)->first();

        ScreeningVisitor::where('id', $id)->update([
            'visit_datetime' => $value,
        ]);

        DonorSampleMaster::where('visitId', $screeningfind->visitId)->update([
            'collection_date' => $value,
            'created_at' => $value
        ]);

        InventoryForDonor::where('visitId', $screeningfind->visitId)->update([
            'collectionDate' => Carbon::parse($value)->format('Y-m-d'),
        ]);
        
        QueueStatus::where('visitId', $screeningfind->visitId)->update([
            'created_at' => $value
        ]);

        CheckIn::where('donor_id', $screeningfind->donor_id)->update([
            'created_at' => $value
        ]);
        return response()->json(['statusCode' => 200]);
    }

    public function sampleList()
    {
        $sampleTypes = $this->manifestRepo->getSampleTypes();
        $user = Donor::pluck('first_name', 'id')->toArray();
        return view('sample.index', compact('sampleTypes', 'user'));
    }

    public function list()
    {
        // echo "CJ";die;
        return view('donor.indexlist');
    }

    /**
     * Show the form for creating a new donor.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $getEthnicity = $this->servicesRepository->getEthnicity();
        $getLanguage = $this->servicesRepository->getLanguage();
        $getDonorprogram = $this->servicesRepository->getDonorprogram();
        $getSaluation = $this->servicesRepository->getSaluation();
        $getAllergies = $this->servicesRepository->getAllergies();
        $getdocumentType = $this->servicesRepository->getdocumentType();

        return view('donor.createdonor', compact('getdocumentType','getLanguage','getDonorprogram','getEthnicity','getSaluation','getAllergies'));
    }

    /**
     * Store a newly created Services in storage.
     *
     * @param  CreateDonorRequest  $request
     * @return Application|RedirectResponse|Redirector
     */
    public function store(Request $request)
    {
        $screeningvisitor = ScreeningVisitor::where('donor_id', $request->donor_id)->whereDate('visit_datetime', date('Y-m-d'))->first();
        if(!empty($screeningvisitor)) {
            return $this->sendError(__('messages.flash.donor_already_visiti'));
        } else {
            $visitId = generateVisitId();
            $visit_datetime = date('Y-m-d h:i:s');
            ScreeningVisitor::create([
                'donor_id'  =>  $request->donor_id,
                'visitId'   =>  $visitId,
                'visit_datetime'    => $visit_datetime,
                'status'            =>  1,
                'current_index'     =>  -1,
                'slug'              =>  'kiosk',
            ]);
            QueueStatus::create([
                'stage'             =>  QueueStatus::KIOSK_STAGE,
                'status'            => 4,
                // 'status'            => QueueStatus::PENDING_KIOSK_STAGE,
                'visitId'           =>  $visitId,
                'visit_datetime'    =>  $visit_datetime,
                'donor_id'          =>  $request->donor_id,
            ]);
            return $this->sendSuccess(__('messages.flash.donor_success_visiti'));
        }
    }

    /**
     * Show the form for editing the specified donor.
     *
     * @param  Donor  $service
     * @return Application|Factory|View
     */
    public function edit(Donor $donor)
    {
        $getEthnicity = $this->servicesRepository->getEthnicity();
        $getLanguage = $this->servicesRepository->getLanguage();
        $getDonorprogram = $this->servicesRepository->getDonorprogram();
        $getSaluation = $this->servicesRepository->getSaluation();
        $getAllergies = $this->servicesRepository->getAllergies();
        $getdocumentType = $this->servicesRepository->getdocumentType();
        return view('donor.edit', compact('getdocumentType','donor','getLanguage','getDonorprogram','getEthnicity','getSaluation','getAllergies'));

    }

    /**
     * Update the specified Services in storage.
     *
     * @param  UpdateServicesRequest  $request
     * @param  Service  $service
     * @return Application|Redirector|RedirectResponse
     */
    public function update(UpdateServicesRequest $request, Donor $donor)
    {
        $this->servicesRepository->update($request->all(), $donor);

        Flash::success(__('messages.flash.donor_update'));

        return redirect(route('donor.index'));
    }

    /**
     * Remove the specified Services from storage.
     *
     * @param  Donor  $donor
     * @return JsonResponse
     */
    public function destroy(Donor $donor): JsonResponse
    {
        $donor->delete();
        return $this->sendSuccess(__('messages.flash.donor_delete'));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function getCharge(Request $request)
    {
        $chargeId = $request->chargeId;
        $charge = Service::find($chargeId);

        return $this->sendResponse($charge, __('messages.flash.retrieve'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function changeServiceStatus(Request $request)
    {
        $status = Donor::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);

        return $this->sendResponse($status, __('messages.flash.status_update'));
    }

    function verification(Request $request, $visitId) {
        $slug='medical-screening';
        $screening_visitor = ScreeningVisitor::where('visitId',$visitId)->first();
        $medical_screening = ScreeningVisitor::where('slug', $slug)
        ->where('visitId', $visitId)
        ->first();

        $category = QuestionCategory::where('slug', $slug)->first();
        $data = Question::where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();

        return view('donor.verification', compact('visitId','screening_visitor','medical_screening','slug', 'data', 'category', 'screening_visitor'));
    }

    function screening(Request $request,$slug, $visitId) {
        // echo "CJ";die;
        formsVisit::updateOrCreate(['user_id' => Auth::user()->id], ['user_id' => Auth::user()->id, 'visit_id' => $visitId]);
        $screening_visitor = ScreeningVisitor::with('donor')->where('visitId', $visitId)->first();
        if(!empty($screening_visitor->donor_id)){
            $getAllScreening = ScreeningVisitor::where('donor_id', $screening_visitor->donor_id)->get();
        }
        if(empty($screening_visitor)){
            return abort(404);
        }
        // echo "<pre>";print_r($screening_visitor->donor_id);die;
        if($slug =='medical-screening'){
            $station=["1"=>'Station 1'];
            $queueStatusvisit = getQueueStatus($visitId);
            // echo $queueStatus->status;
            // die;
            $medical = MedicalScreening::where('visitId',$visitId)->orderBy('id','DESC')->first();
            // echo "<pre>";print_r($medical);die;

            $barcode_sequence_data = BarcodeSequence::select('*')->orderBy('id','desc')->first();
            $barcode_last_number = $barcode_sequence_data->last_number;


            $barcode_sequence_all_data = BarcodeSequence::select('*')
                                        ->where('visitId',$visitId)
                                        ->orderBy('id','desc')
                                        ->first();
            // echo "<pre>";print_r($barcode_sequence_all_data);die;

            // if ($barcode_sequence_all_data == "" || $barcode_sequence_all_data == NULL || 1) {
            if ($barcode_sequence_all_data == "" || is_null($barcode_sequence_all_data)) {
                // echo "if";die;
                $barcodeSequence = new BarcodeSequence;
                // $barcodeSequence->last_number = $barcode_last_number;
                $barcodeSequence->last_number = ++$barcode_last_number;
                $barcodeSequence->visitId =$visitId;
                $barcodeSequence->save();

                // echo $barcodeSequence->last_number;

                $medicalScreening = MedicalScreening::where('visitId', $request->id)->first();
                // echo "<pre>";print_r($medicalScreening);die;

                if ($medicalScreening) {
                    $medicalScreening->update([
                        'ucn_barcode' => $barcodeSequence->last_number,
                    ]);
                }
            }

            $modifiedCode = "SHB".$barcode_last_number;

            $category = QuestionCategory::where('slug', 'kiosk')->first();
            // $data = Question::where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();
            $data = Question::with([
                'fields.submition' => function($q) use($screening_visitor) {
                    return $q->where('screening_visitor_id', $screening_visitor->id);
                }
            ])
            ->whereHas('fields.submition', function($q) use($screening_visitor){
                return $q->where('screening_visitor_id', $screening_visitor->id);
            })
            ->where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();
            // echo "<pre>";print_r($data);die;
            if(empty($medical)){
                if($screening_visitor->queueStatus->status!=5){

                    if($queueStatus = getQueueStatus($visitId)) {
                        // echo "<pre>";print_r($queueStatus);die;
                        $queueStatus->stage = $slug;
                        $queueStatus->status = queuePendingStage( $slug );
                        $queueStatus->save();
                    }
                }
            }
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            // echo "CJ";die;
            $donorId = $screening_visitor->donor_id;
            $submitiondonoransdatas = QuestionField::select('submitions.*','question_fields.input as questionName','question_fields.correct_answer','question_fields.deferral')
                                ->leftJoin('submitions','submitions.field_id','question_fields.id')
                                ->where('submitions.screening_visitor_id',$donorId)
                                ->orderBy('question_fields.id','DESC')
                                ->get();

            $notes = MedicalScreeningNotes::where('visit_id', $visitId)->get();

            $check_temp_field = true;
            $check_pulse_field = true;
            $check_diastolic_field = true;
            $check_systolic_field = true;
            $check_total_protein_field = true;
            $check_hematocrit_field = true;
            $check_finger_stick_time_field = true;
            $check_weight_field = true;

            foreach($notes as &$note) {
                if($note->field == "Temp") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_temp_field = false;
                    }
                }
                if($note->field == "Weight") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_weight_field = false;
                    }
                }
                if($note->field == "Pulse") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_pulse_field = false;
                    }
                }
                if($note->field == "BP Diastolic") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_diastolic_field = false;
                    }
                }
                if($note->field == "BP systolic") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_systolic_field = false;
                    }
                }
                if($note->field == "Total Protein") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_total_protein_field = false;
                    }
                }
                if($note->field == "Hematocrit") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_hematocrit_field = false;
                    }
                }
                if($note->field == "Finger Stick Time") {
                    if($note->note1 != '' && $note->note2 != '') {
                        $check_finger_stick_time_field = false;
                    }
                }
            }

            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();

            session(['visitid' => $visitId]);

            // echo "<pre>";print_r($check_pulse_field);die;
            return view('screening.screening', compact('visitId','slug', 'medical', 'screening_visitor','station','data','category', 'physical_type_notes','submitiondonoransdatas','modifiedCode', 'notes','check_temp_field', 'check_pulse_field', 'check_diastolic_field','check_systolic_field','check_total_protein_field','check_hematocrit_field','check_finger_stick_time_field','check_weight_field','queueStatusvisit','donorNotes'));
        }
        elseif ($slug=='physical') {
            // echo "C1J";die;
            $medical = PhysicalScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $medications = PhysicalMedicationDetails::where('visitId',$visitId)->get();
            $category = QuestionCategory::where('slug', 'kiosk')->first();
            $data = Question::with([
                'fields.submition' => function($q) use($screening_visitor) {
                    return $q->where('screening_visitor_id', $screening_visitor->id);
                }
            ])
            ->whereHas('fields.submition', function($q) use($screening_visitor){
                return $q->where('screening_visitor_id', $screening_visitor->id);
            })
            ->where('category_id', $category->id)->where('status', 'active')->orderBy('sequence')->get();
            $weekdays = $this->equipmentRepository->getFrequencies();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $donorNotes = DonorNote::select('*')->get();
            $notetypes = NoteType::select('*')->get();
            $donorId = $screening_visitor->donor_id;
            $submitiondonoransdatas = QuestionField::select('submitions.*','question_fields.input as questionName','question_fields.correct_answer','question_fields.deferral')
                                ->leftJoin('submitions','submitions.field_id','question_fields.id')
                                ->where('submitions.screening_visitor_id',$donorId)
                                ->get();
            // echo "C1J";die;
            // echo "<pre>";print_r($screening_visitor->queueStatus);die;
            return view('screening.screening', compact('visitId','slug', 'medical', 'screening_visitor','data','category', 'weekdays', 'physical_type_notes', 'medications','donorNotes','notetypes','submitiondonoransdatas'));
        } elseif ($slug=='phlebotomy') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }elseif ($slug=='plasma-thawing-&-pre-treatment') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='chromatographic-fractionation') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='ion-exchange-purification') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='viral-inactivation') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='polishing') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }elseif ($slug=='concentration-&-diafiltration') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='formulation') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='sterile-filtration') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
        elseif ($slug=='fill-finish-&-packaging') {
            $donorId = $screening_visitor->donor_id;
            $donorNotes = DonorNote::where('donor_id', $donorId)->latest('id')->first();
            $collectionEvents = Collectionevent::select('*')->get();
            $medical = MedicalScreening::where('visitId',$visitId)->first();
            $phlebotomy = PhlebotomyScreening::where('visitId',$visitId)->first();
            // echo "<pre>";print_r($medical);die;
            $donorCollection = DonorCollection::where('visitId', $visitId)->first();
            //$previousDonation = 
            // $donorCollection = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
            $allergies_text_arr = [];
            if($screening_visitor && $screening_visitor->donor != null) {
                foreach($screening_visitor->donor->donor_allergies as $key=>$value){
                    $allergies_text_arr[] = Allergies::where('id',$value->allergy_id)->first()->name??'';
                }
            } else {
                $allergies_text_arr =[];
            }
            $allergies_text = implode(', ', $allergies_text_arr);
            $collection_events = $this->collectionEventRepo->getCollectionEvents();
            $forms = getMIRForms();
            $nurseUser = getNurseUser();
            $collectionExceptions = CollectionException::select('*')->get();
            $physical_type_notes = $this->physicalNoteTypeRepo->getNotesType(true);
            $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();
            return view('screening.screening', compact('visitId', 'slug', 'medical', 'donorCollection', 
            'screening_visitor', 'allergies_text', 'collection_events', 'forms', 'nurseUser', 
            'physical_type_notes','collectionExceptions','collectionEvents','donorNotes', 
            'collectionExceptionForms', 'getAllScreening', 'phlebotomy'));
        }
    }

    public function getSuperSoftCollection(Request $request) {
        $collection_event_id = $request->collection_event_id;
        $data = CollectionException::where('collection_event_id', $collection_event_id)->get();
        $response = array();
        $response['statusCode'] = 200;
        $response['data'] = $data;
        return response()->json($response, $response['statusCode']);
    }

    public function updateMedicalScreening(Request $request) {
        // $weight = $request->input('weight');
        // $visitId = $request->input('visitId');
        // $MedicalScreeningRes = MedicalScreening::where('visitId',$visitId)->first();
        // if ($MedicalScreeningRes) {
        //     // Update the weight
        //     $MedicalScreeningRes->weight = $weight;

        //     // Save the changes
        //     $MedicalScreeningRes->save();

        //     // Return a successful response
        //     return response()->json(['message' => 'Weight updated successfully', 'weight' => $weight]);
        // } else {
        //     // If the record does not exist, return an error response
        //     return response()->json(['message' => 'Record not found'], 404);
        // }

        // $inputs = $request->except('_token');
        // $table = $model->getTable();
        // $columns = Schema::getColumnListing($table);
        // $metadata = $model->metadata ? json_decode($model->metadata, true) : [];

        // foreach ($inputs as $field => $value) {
        //     if (in_array($field, $columns)) {
        //         if(!empty($value)) {
        //             $model->$field = $value;
        //             if (!isset($metadata[$field])) {
        //                 $metadata[$field] = [
        //                     'updated_by' => Auth::user()->id,
        //                     'updated_name' => Auth::user()->first_name.' '.Auth::user()->last_name,
        //                     'updated_at' => date('Y-m-d H:i:s')
        //                 ];
        //             }
        //         }
        //     }
        // }
        // $model->metadata = json_encode($metadata);
        // $model->save();

        $request->validate([
            'field' => 'required|string',
            'value' => 'required',
            'visitId' => 'required',
        ]);

        $field = $request->input('field');
        $value = $request->input('value');
        $visitId = $request->input('visitId');
        $isDeferral = $request->input('isDeferral');

        $medicalScreening = MedicalScreening::where('visitId', $visitId)->first();
        $screening = ScreeningVisitor::where('visitId', $visitId)->first();
        $ucn = $request->input('ucn');

        if($isDeferral == true) {
            Deferrals::updateOrCreate([
                'ucn_id' => $ucn
            ],[
                'donor_id' => $screening->donor_id,
                'deferral_days' => '1',
                'deferral_start' => date('Y-m-d H:i:s'),
                'deferral_end' => date('Y-m-d H:i:s', strtotime('+1 day'))
            ]);

            Donor::where('id', $screening->donor_id)->update(['deferral_temporary' => '1']);
        }

        if(empty($medicalScreening)) {
            $medicalScreening = MedicalScreening::create([
                'visitId' => $visitId
            ]);
        }

        if ($medicalScreening) {
            $medicalScreening->$field = $value;
            $metadata = $medicalScreening->metadata ? json_decode($medicalScreening->metadata, true) : [];

            $metadata[$field] = [
                'updated_by' => Auth::user()->id,
                'updated_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $medicalScreening->metadata = json_encode($metadata);
            $medicalScreening->save();
            return response()->json(['message' => ucfirst($field) . ' updated successfully', 'value' => $value]);
        } else {
            return response()->json(['message' => 'Record not found'], 404);
        }
    }

    public function updateDonorCollectionField(Request $request) {
        try {
        $request->validate([
            'field' => 'required|string',
            'value' => 'required',
            'donorId' => 'required',
        ]);

        $field = $request->input('field');
        $value = $request->input('value');
        $donorId = $request->input('donorId');

        $donorCollection = DonorCollection::where('donor_id', $donorId)->first();

        if ($donorCollection == "" || $donorCollection == NULL) {
            $donorCollection = new DonorCollection();
            $donorCollection->donor_id = $donorId;
            $donorCollection->save();
        }

        $donorCollection = DonorCollection::where('donor_id', $donorId)->first();

        if ($donorCollection) {
            $donorCollection->$field = $value;
            $metadata = $donorCollection->metadata ? json_decode($donorCollection->metadata, true) : [];

            $metadata[$field] = [
                'updated_by' => Auth::user()->id,
                'updated_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $donorCollection->metadata = json_encode($metadata);
            $donorCollection->save();

            return response()->json(['message' => ucfirst(str_replace('_', ' ', $field)) . ' updated successfully', 'value' => $value]);
        } else {
            return response()->json(['message' => 'Record not found'], 404);
        }
        } catch(\Exception $e) {
            echo $e->getMessage();
        }
    }

    public function updatephlebotomyField(Request $request)
    {
        try {
        $request->validate([
            'field' => 'required|string',
            'value' => 'required',
            'visitId' => 'required|exists:medical_screenings,visitId',
        ]);

        $field = $request->input('field');
        $value = $request->input('value');
        $visitId = $request->input('visitId');

        $phlebotomyScreening = PhlebotomyScreening::where('visitId', $visitId)->first();

        if ($phlebotomyScreening == "" || $phlebotomyScreening == NULL) {
            $phlebotomyScreeningcreate = new PhlebotomyScreening();
            $phlebotomyScreeningcreate->visitId = $visitId;
            $phlebotomyScreeningcreate->save();
        }

        $phlebotomyScreening = PhlebotomyScreening::where('visitId', $visitId)->first();

        if ($phlebotomyScreening) {
            // Dynamically update the field
            $phlebotomyScreening->$field = $value;
            // $phlebotomyScreening->save();

            $metadata = $phlebotomyScreening->metadata ? json_decode($phlebotomyScreening->metadata, true) : [];

            // Update metadata for the field
            $metadata[$field] = [
                'updated_by' => Auth::user()->id,
                'updated_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // echo "<pre>";print_r($metadata);die;
            $phlebotomyScreening->metadata = json_encode($metadata);
            $phlebotomyScreening->save();

            return response()->json(['message' => ucfirst(str_replace('_', ' ', $field)) . ' updated successfully', 'value' => $value]);
        } else {
            return response()->json(['message' => 'Record not found'], 404);
        }
        } catch(\Exception $e) {
            echo $e->getMessage();
        }
    }

    // screeningSave
    public function screeningSave(Request $request, $slug, $visitId) {
        $bodyParametersData = BodyParameters::select('*')->first();
        // $bodyParametersData = Donortestparameter::select('*')->get();
        $donorID = ScreeningVisitor::select('donor_id')->where('visitId',$visitId)->first();
        $donorDetails = Donor::select('*')->where('id',$donorID->donor_id)->first();
        // echo '<pre>'; print_r($_REQUEST); die();
        // echo $donorID;
        // echo "<pre>";print_r($request->all());die;
        // echo $request->total_protein;
        // if ($request->total_protein < $bodyParametersData->total_protein_min || $request->total_protein > $bodyParametersData->total_protein_max) {
        //     echo "CJCJCJ";
        // }

        // die;
        try {
            if($slug =='medical-screening'){
                $this->handleMedicalScreening($request, $visitId, $slug);

                if ($donorDetails->gender == 1) {
                    if ($request->temp < $bodyParametersData->temperature_min ||
                    $request->temp > $bodyParametersData->temperature_max ||
                    $request->blood_pressure < $bodyParametersData->systolic_min ||
                    $request->blood_pressure > $bodyParametersData->systolic_max ||
                    $request->blood_diastolic < $bodyParametersData->diastolic_min ||
                    $request->blood_diastolic > $bodyParametersData->diastolic_max ||
                    $request->pulse < $bodyParametersData->pulse_min ||
                    $request->pulse > $bodyParametersData->pulse_max ||
                    $request->total_protein < $bodyParametersData->total_protein_min ||
                    $request->total_protein > $bodyParametersData->total_protein_max ||
                    $request->hematocrit < $bodyParametersData->man_hematocrit_min ||
                    $request->hematocrit > $bodyParametersData->man_hematocrit_max ||
                    $request->weight < $bodyParametersData->weight_min ||
                    $request->weight > $bodyParametersData->weight_max ) {


                            // echo "AA";die;
                            $bodyparameters = new Issue();
                            $bodyparameters->note = 'Report Fail';
                            $bodyparameters->date = date("Y-m-d H:i:s");
                            $bodyparameters->visitId = $visitId;
                            $bodyparameters->donor_id = $donorID->donor_id;
                            $bodyparameters->type = '2';
                            $bodyparameters->save();

                            $Deferral = new Deferrals();
                            $Deferral->ucn_id = $request->ucn;
                            $Deferral->donor_id = $donorID->donor_id;
                            $Deferral->issue_id = $bodyparameters->id;
                            $Deferral->deferral_start = date("Y-m-d H:i:s");
                            // $Deferral->deferral_end = date("Y-m-d H:i:s");

                            // Set deferral_end to current date and time plus one day
                            $currentDateTime = new DateTime();
                            $tomorrowDateTime = $currentDateTime->modify('+1 day');
                            $Deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');

                            $Deferral->deferral_days = '1';
                            $Deferral->status = '0';
                            $Deferral->save();



                    }
                }
                // die;
                if ($donorDetails->gender == 2){
                    if ($request->temp < $bodyParametersData->temperature_min ||
                        $request->temp > $bodyParametersData->temperature_max ||
                        $request->blood_pressure < $bodyParametersData->systolic_min ||
                        $request->blood_pressure > $bodyParametersData->systolic_max ||
                        $request->blood_diastolic < $bodyParametersData->diastolic_min ||
                        $request->blood_diastolic > $bodyParametersData->diastolic_max ||
                        $request->pulse < $bodyParametersData->pulse_min ||
                        $request->pulse > $bodyParametersData->pulse_max ||
                        $request->total_protein < $bodyParametersData->total_protein_min ||
                        $request->total_protein > $bodyParametersData->total_protein_max ||
                        $request->hematocrit < $bodyParametersData->woman_hematocrit_min ||
                        $request->hematocrit > $bodyParametersData->woman_hematocrit_max ||
                        $request->weight < $bodyParametersData->weight_min ||
                        $request->weight > $bodyParametersData->weight_max) {

                            // echo "AAB";
                            $bodyparameters = new Issue();
                            $bodyparameters->note = 'Report Fail';
                            $bodyparameters->date = date("Y-m-d H:i:s");
                            $bodyparameters->visitId = $visitId;
                            $bodyparameters->donor_id = $donorID->donor_id;
                            $bodyparameters->type = '2';
                            $bodyparameters->save();

                            $Deferral = new Deferrals();
                            $Deferral->ucn_id = $request->ucn;
                            $Deferral->donor_id = $donorID->donor_id;
                            $Deferral->issue_id = $bodyparameters->id;
                            $Deferral->deferral_start = date("Y-m-d H:i:s");
                            // $Deferral->deferral_end = date("Y-m-d H:i:s");

                            // Set deferral_end to current date and time plus one day
                            $currentDateTime = new DateTime();
                            $tomorrowDateTime = $currentDateTime->modify('+1 day');
                            $Deferral->deferral_end = $tomorrowDateTime->format('Y-m-d H:i:s');

                            $Deferral->deferral_days = '1';
                            $Deferral->status = '0';
                            $Deferral->save();



                    }

                }
                // die;
                // echo $bodyparameters->id;die;



                // die;
            } elseif ($slug=='physical') {
                $this->handlePhysicalScreening($request, $visitId, $slug);
            } elseif ($slug=='phlebotomy') {
                $this->handlePhlebotomyScreening($request, $visitId, $slug);
            }
            // If Donor are come  First time
            if($slug =='medical-screening') {
                $isdonor = MedicalScreening::where('visitId',$visitId)->count();
                if($isdonor==1){
                    $url = route('screening.printLabel');
                    return redirect($url."?id=".$visitId)->with('success', 'The submit has been successfully.');
                }
            }
            // $screening_visitor = ScreeningVisitor::where('visitId', $visitId)->first();
            // $fetchScreeningAll = ScreeningVisitor::where('donor_id', $screening_visitor->donor->id)->get()->count();
            // if($fetchScreeningAll == 2){
            //     Donor::where('id', $screening_visitor->donor->id)->update(['donor_status' => 'Qualfied']);
            //     InventoryForDonor::where('donorId', $screening_visitor->donor->id)->update(['unitStatus' => 'Qualfied']);
            // }
            Flash::success($slug.' Are Submitted');
            return redirect(route('queue.index'));
        } catch(\Exception $e) {
            Flash::error($e->getMessage());
            return redirect(route('queue.index'));
        }
    }

    private function handleMedicalScreening(Request $request, $visitId, $slug) {

        $MedicalScreeningRes = MedicalScreening::where('visitId',$visitId)->first();
        $screnningvisitor = ScreeningVisitor::with('medical', 'samplesget')->where('visitId',$visitId)->orderby('id', 'asc')->first();
        if(!empty($request->station_1)){
            $station = $request->station_1;
        } else {
            $station = $request->station;
        }

        // $model = MedicalScreening::where('station', $station)->where('visitId', $request->visitId)->latest()->first();
        $model = MedicalScreening::where(function($query) use ($request) {
            $query->where('station', null)
                  ->orWhere('station', 1);
        })->where('visitId', $request->visitId)->latest()->first();

        // $inputs = $request->except('_token');
        // $table = $model->getTable();
        // $columns = Schema::getColumnListing($table);
        // $metadata = $model->metadata ? json_decode($model->metadata, true) : [];

        // foreach ($inputs as $field => $value) {
        //     if (in_array($field, $columns)) {
        //         if(!empty($value)) {
        //             $model->$field = $value;
        //             if (!isset($metadata[$field])) {
        //                 $metadata[$field] = [
        //                     'updated_by' => Auth::user()->id,
        //                     'updated_name' => Auth::user()->first_name.' '.Auth::user()->last_name,
        //                     'updated_at' => date('Y-m-d H:i:s')
        //                 ];
        //             }
        //         }
        //     }
        // }
        // $model->metadata = json_encode($metadata);
        // $model->save();

        MedicalScreening::updateOrCreate([
            'visitId'=>$request->visitId,
        ],[
            'station'=>$station,
            'CDCS_result'=>$request->CDCS_result,
            'CDCS_data'=>$request->CDCS_data,
            'donor_note'=>$request->donor_note,
            'identification'=>$request->identification,
            'impairment_acknowledgement'=>$request->staff_acknowledges_impairment ? 1 : 0,
            'appearance_check'=>$request->appearance_check,
            'arm_check'=>$request->arm_check,
            'weight'=>$request->weight,
            'finger_stick_time'=>$request->finger_stick_time,
            'hematocrit'=>$request->hematocrit,
            'total_protein'=>$request->total_protein,
            'blood_pressure'=>$request->blood_pressure,
            'pulse'=>$request->pulse,
            'temp'=>$request->temp,
            'ucn'=>$request->ucn,
            'user_id' => Auth::user()->id,
            'blood_diastolic'=>$request->blood_diastolic,
        ]);

        // if(empty($MedicalScreeningRes)) {
        if($queueStatus = getQueueStatus($visitId) ) {
            $queueStatus->stage = $slug;
            $queueStatus->status = queueCompleteStage( $slug ); //Complete
            $queueStatus->save();
        }

        $visitIdGet = ScreeningVisitor::where('visitId',$visitId)->first();
        $donorID = ScreeningVisitor::where('donor_id', $visitIdGet->donor_id)->get();
        $checkDonorStatus = Donor::where('id', $visitIdGet->donor_id)->first();

        if($donorID->count() == 2 && $checkDonorStatus->donor_status == Donor::QUALIFIED){
            /*DonorSampleMaster::create([
                'sample_id'=>'VAT'.time(),
                'type'=>'1',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'1',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);
            DonorSampleMaster::create([
                'sample_id'=>'NAT'.time(),
                'type'=>'2',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'2',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);*/
        }
        else{
            // Add  Three Sample by Default  for every donor
            /*DonorSampleMaster::create([
                'sample_id'=>'VAT'.time(),
                'type'=>'1',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'1',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);
            DonorSampleMaster::create([
                'sample_id'=>'NAT'.time(),
                'type'=>'2',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'2',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);
            DonorSampleMaster::create([
                'sample_id'=>'BACKUP'.time(),
                'type'=>'5',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'3',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);*/
            /*DonorSampleMaster::create([
                'sample_id'=>'ATYA'.time(),
                'type'=>'3',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'4',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);
            DonorSampleMaster::create([
                'sample_id'=>'SPE'.time(),
                'type'=>'4',
                'collection_date'=>date('Y-m-d H:i:s'),
                'ucn'=>$request->ucn,
                'creation_order'=>'5',
                'status'=>'1',
                'visitId'=>$request->visitId,
            ]);*/
        }
            // QueueStatus::create([
            //     'stage'             =>  QueueStatus::COMPLETED,
            //     'status'            => QueueStatus::COMPLETED_MEDICAL_SCREENING_STAGE,
            //     'visitId'           =>  $visitId,
            //     'visit_datetime'    =>  date('Y-m-d h:i:s'),
            //     'donor_id'          =>  $request->donor_id,
            // ]);
        // }
    }

    private function handlePhysicalScreening(Request $request, $visitId, $slug)
    {
        try{

            // echo "cj";die;
            // echo "<pre>";print_r($request->all());
            $failans = 0;
            $fieldsToCheck = [
                'general_appearance',
                'neurological',
                'psychiatric',
                'donor_walk',
                'rashes',
                'heart_sounds',
                'lungs_upper',
                'upper_quadrants',
                'palpate_abdomen',
                'palpate_liver_spleen',
                'inspect_ankles',
                'pupils',
                'former_ears_nose_throat',
                'palpate_scalp',
                'palpate_lymph',
                'body_art_interview'
            ];
            foreach ($fieldsToCheck as $field) {
                if ($request->has($field) && $request->input($field) == 3) {
                    $failans = 1;
                    break; // No need to check further once we find a value of 3
                }
            }
    
            // die;
            // echo "failans: " . $failans;
            // die;
            $MedicalScreeningRes = PhysicalScreening::where('visitId',$visitId)->first();
            
            PhysicalScreening::updateOrCreate([
                'visitId'=>$request->visitId,
            ],[
                'donor_walk'=>$request->donor_walk,
                'pupils'=>$request->pupils,
                'former_ears_nose_throat'=>$request->former_ears_nose_throat,
                'palpate_scalp'=>$request->palpate_scalp,
                'palpate_lymph'=>$request->palpate_lymph,
                'rashes'=>$request->rashes,
                'heart_sounds'=>$request->heart_sounds,
                'lungs_upper'=>$request->lungs_upper,
                'upper_quadrants'=>$request->upper_quadrants,
                'palpate_abdomen'=>$request->palpate_abdomen,
                'palpate_liver_spleen'=>$request->palpate_liver_spleen,
                'inspect_ankles'=>$request->inspect_ankles,
                'review_flip_chart'=>$request->review_flip_chart,
                'general_appearance'=>$request->general_appearance,
                'neurological'=>$request->neurological,
                'psychiatric'=>$request->psychiatric,
                'donor_walk_note'=>$request->donor_walk_note,
                'pupils_note'=>$request->pupils_note,
                'former_ears_nose_throat_note'=>$request->former_ears_nose_throat_note,
                'palpate_scalp_note'=>$request->palpate_scalp_note,
                'palpate_lymph_note'=>$request->palpate_lymph_note,
                'rashes_note'=>$request->rashes_note,
                'heart_sounds_note'=>$request->heart_sounds_note,
                'lungs_upper_note'=>$request->lungs_upper_note,
                'upper_quadrants_note'=>$request->upper_quadrants_note,
                'palpate_abdomen_note'=>$request->palpate_abdomen_note,
                'palpate_liver_spleen_note'=>$request->palpate_liver_spleen_note,
                'inspect_ankles_note'=>$request->inspect_ankles_note,
                'review_flip_chart_note'=>$request->review_flip_chart_note,
                'general_appearance_note'=>$request->general_appearance_note,
                'inspector_present_note'=>$request->inspector_present_note,
                'neurological_note'=>$request->neurological_note,
                'psychiatric_note'=>$request->psychiatric_note,
                'is_inspector_present' => $request->is_inspector_present,
                'is_donor_suitability' => $request->is_donor_suitability,
                'medication_status' => $request->medication_status,
                'body_art_interview' => $request->body_art_interview,
                'body_art_interview_note' => $request->body_art_interview_note,
                'restrict_start_time' => Carbon::parse($request->restrict_start_time)->format('Y-m-d H:i:s'),
                'restrict_arm_check' => $request->restrict_arm_check,
                'restrict_needle_lot' => $request->restrict_needle_lot,
                'failans' => $failans,
                'form_ds_check' => $request->form_ds_check,
                'inspector_sign' => !empty($request->is_inspector_present_sig) ? $request->is_inspector_present_sig : ''
            ]);
    
            $medications = $request->medication;
            $dosages = $request->dosage;
            $startDates = $request->start_date;
            $endDates = $request->end_date;
            $followupDates = $request->followup_date;
            $frequencies = $request->frequency;
            $deferralTypes = $request->deferral_type;
            $comments = $request->comments;
    
            $data = [];
            if($medications != null) {
                foreach ($medications as $index => $medication) {
                    $data[] = [
                        'visitId' => $request->visitId,
                        'medication' => $medication,
                        'dosage' => $dosages[$index],
                        'start_date' => $startDates[$index],
                        'end_date' => $endDates[$index],
                        'followup_date' => $followupDates[$index],
                        'frequency' => $frequencies[$index],
                        'deferral_type' => $deferralTypes[$index],
                        'comments' => $comments[$index],
                    ];
                }
            }
    
            // Handle updates
            foreach ($data as $record) {
                // Check if the record with the same data exists
                $existingRecord = PhysicalMedicationDetails::where([
                    'medication' => $record['medication'],
                ])->first();
    
                if ($existingRecord) {
                    // Update the existing record
                    $existingRecord->update($record);
                } else {
                    // Insert a new record
                    PhysicalMedicationDetails::create($record);
                }
            }
                
            if ($failans == 1) {
                // echo "CJ";die;
                // return redirect(route('donor.screening',['slug'=>'physical','visitId' => $visitId ]));
                return redirect()->route('donor.screening', ['slug' => 'physical', 'visitId' => $visitId]);
            }
    
            if(empty($MedicalScreeningRes)){
    
                if($queueStatus = getQueueStatus($visitId)) {
                    $queueStatus->stage = $slug;
                    $queueStatus->status = queueCompleteStage(16); //Complete
                    $queueStatus->save();
                }
            }

            foreach($request->all() as $key => $allreq){
                if($key == 'form_ds' || $key == 'form_y' || $key == 'form_dm' || $key == 'form_dq'){
                    $this->submitForm($allreq, $request->all());
                }
                $queuestatus = QueueStatus::where('visitId', $visitId)->first();
                if(!empty($queuestatus)){
                    QueueStatus::where(['donor_id' => $queuestatus->donor_id, 'visitId' => $queuestatus->visitId])->update(['stage' => QueueStatus::PHYSICAL_STAGE, 'status' => '16']);
                }
            }
        }
        catch(Exception $e){
            dd($e->getMessage());
        // echo "cj";die;
        // echo "<pre>";print_r($request->all());
        $failans = 0;
        $fieldsToCheck = [
            'general_appearance',
            'neurological',
            'psychiatric',
            'donor_walk',
            'rashes',
            'heart_sounds',
            'lungs_upper',
            'upper_quadrants',
            'palpate_abdomen',
            'palpate_liver_spleen',
            'inspect_ankles',
            'pupils',
            'former_ears_nose_throat',
            'palpate_scalp',
            'palpate_lymph',
            'body_art_interview'
        ];
        foreach ($fieldsToCheck as $field) {
            if ($request->has($field) && $request->input($field) == 3) {
                $failans = 1;
                break; // No need to check further once we find a value of 3
            }
        }

        // die;
        // echo "failans: " . $failans;
        // die;
        $MedicalScreeningRes = PhysicalScreening::where('visitId',$visitId)->first();
        
        PhysicalScreening::updateOrCreate([
            'visitId'=>$request->visitId,
        ],[
            'donor_walk'=>$request->donor_walk,
            'pupils'=>$request->pupils,
            'former_ears_nose_throat'=>$request->former_ears_nose_throat,
            'palpate_scalp'=>$request->palpate_scalp,
            'palpate_lymph'=>$request->palpate_lymph,
            'rashes'=>$request->rashes,
            'heart_sounds'=>$request->heart_sounds,
            'lungs_upper'=>$request->lungs_upper,
            'upper_quadrants'=>$request->upper_quadrants,
            'palpate_abdomen'=>$request->palpate_abdomen,
            'palpate_liver_spleen'=>$request->palpate_liver_spleen,
            'inspect_ankles'=>$request->inspect_ankles,
            'review_flip_chart'=>$request->review_flip_chart,
            'general_appearance'=>$request->general_appearance,
            'neurological'=>$request->neurological,
            'psychiatric'=>$request->psychiatric,
            'donor_walk_note'=>$request->donor_walk_note,
            'pupils_note'=>$request->pupils_note,
            'former_ears_nose_throat_note'=>$request->former_ears_nose_throat_note,
            'palpate_scalp_note'=>$request->palpate_scalp_note,
            'palpate_lymph_note'=>$request->palpate_lymph_note,
            'rashes_note'=>$request->rashes_note,
            'heart_sounds_note'=>$request->heart_sounds_note,
            'lungs_upper_note'=>$request->lungs_upper_note,
            'upper_quadrants_note'=>$request->upper_quadrants_note,
            'palpate_abdomen_note'=>$request->palpate_abdomen_note,
            'palpate_liver_spleen_note'=>$request->palpate_liver_spleen_note,
            'inspect_ankles_note'=>$request->inspect_ankles_note,
            'review_flip_chart_note'=>$request->review_flip_chart_note,
            'general_appearance_note'=>$request->general_appearance_note,
            'inspector_present_note'=>$request->inspector_present_note,
            'neurological_note'=>$request->neurological_note,
            'psychiatric_note'=>$request->psychiatric_note,
            'is_inspector_present' => $request->is_inspector_present,
            'is_donor_suitability' => $request->is_donor_suitability,
            'medication_status' => $request->medication_status,
            'body_art_interview' => $request->body_art_interview,
            'body_art_interview_note' => $request->body_art_interview_note,
            'restrict_start_time' => Carbon::parse($request->restrict_start_time)->format('Y-m-d H:i:s'),
            'restrict_arm_check' => $request->restrict_arm_check,
            'restrict_needle_lot' => $request->restrict_needle_lot,
            'failans' => $failans,
        ]);

        $medications = $request->medication;
        $dosages = $request->dosage;
        $startDates = $request->start_date;
        $endDates = $request->end_date;
        $followupDates = $request->followup_date;
        $frequencies = $request->frequency;
        $deferralTypes = $request->deferral_type;
        $comments = $request->comments;

        $data = [];
        if($medications != null) {
            foreach ($medications as $index => $medication) {
                $data[] = [
                    'visitId' => $request->visitId,
                    'medication' => $medication,
                    'dosage' => $dosages[$index],
                    'start_date' => $startDates[$index],
                    'end_date' => $endDates[$index],
                    'followup_date' => $followupDates[$index],
                    'frequency' => $frequencies[$index],
                    'deferral_type' => $deferralTypes[$index],
                    'comments' => $comments[$index],
                ];
            }
        }

        // Handle updates
        foreach ($data as $record) {
            // Check if the record with the same data exists
            $existingRecord = PhysicalMedicationDetails::where([
                'medication' => $record['medication'],
            ])->first();

            if ($existingRecord) {
                // Update the existing record
                $existingRecord->update($record);
            } else {
                // Insert a new record
                PhysicalMedicationDetails::create($record);
            }
        }

        if ($failans == 1) {
            // echo "CJ";die;
            // return redirect(route('donor.screening',['slug'=>'physical','visitId' => $visitId ]));
            return redirect()->route('donor.screening', ['slug' => 'physical', 'visitId' => $visitId]);
        }

        if(empty($MedicalScreeningRes)){

            if($queueStatus = getQueueStatus($visitId)) {
                $queueStatus->stage = $slug;
                $queueStatus->status = queueCompleteStage( $slug ); //Complete
                $queueStatus->save();
            }
        }
    }
}

    public function submitForm($requestData, $allreq){
        $request = $requestData;
        $find_form_id = Forms::where('form_id', $request['form_name'])->first();
        $data = $request;
        unset($request['_token']);
        unset($request['form_name']);
        unset($request['next_form']);
        unset($data['form_name']);
        $visit_id = ScreeningVisitor::select('visitId')->where('donor_id',$allreq['donor_id'])->first();
        $request['visit_id'] = $visit_id->visitId;
        if(!empty($find_form_id)){
            $getId = FormSubmission::updateOrCreate(['visit_id' => $visit_id->visitId,'form_id' => $find_form_id->id,'user_id' => Auth::user()->id,'donor_id' => $allreq['donor_id']],[$allreq]);
            foreach($data as $key => $insertData){
                FormSubmissionData::updateOrCreate(['form_submissions_id' => $getId->id, 'form_id' => $find_form_id->id, 'field_id' => $key, 'field_name' => $key, ],['field_id' => $key, 'field_name' => $key, 'field_value' => $insertData]);
            }
        }
    }

    private function handlePhlebotomyScreening(Request $request, $visitId, $slug)
    {
        //if(!empty($request->plasma_container)){
        try{
            $collectionExceptions = CollectionException::select('*')
                                // ->where('collection_event_id',$request->collection_event)
                                // ->where('super_soft_collection_exception_id',$request->super_soft_collection_exception)
                                ->orderBy('id','desc')
                                ->first();
            $taskIds = IssuecollectionException::select('issue_collection_exception.id','issue_collection_exception.role_id_for_task' ,'issue_collection_exception.task_id','collection_exception_event.visitId')
                        ->leftjoin('collection_exception_event','collection_exception_event.collectionissue_id','issue_collection_exception.id')
                        ->where('issue_collection_exception.id',$collectionExceptions->collectionissue_id)
                        ->first();
            // Visitorcollectionissuetask
            $screening_visitor = ScreeningVisitor::where('visitId', $visitId)->first();

            try{
                $res = DonorCollection::updateOrCreate([
                    'donor_id' => $screening_visitor->donor->id,
                    'visitId' => $visitId
                ],[
                    'bowl' => $request->bowl,
                    'harness' => $request->harness,
                    'plasma_container' => $request->plasma_container,
                    'saline_lot_number' => $request->saline_lot_number,
                    'ac' => $request->ac,
                    'expired_at' => date('Y-m-d', strtotime("+6 months", time())),
                    'donor_id' => $screening_visitor->donor->id,
                    'visitId' => $visitId,
                    'type' => $request->type,
                    'fenwal_kit' => $request->fenwal_kit,
                    'bottle' => $request->bottle,
                ]);
            }
            catch(Exception $e){
                dd('donorCollection', $e->getMessage());
            }

            $text = '';
            $sample = null;
            if ($request->spe_atya != '') {
                if ($request->has('spe_atya') && is_array($request->spe_atya)) {
                    if (count($request->spe_atya) == 2) {
                        $text .= 'Visit Id :- '.$visitId."\r\n";
                        $text .= 'Samples :- SPE, ATYA';
                        $sample = 3;
                    } else if ($request->spe_atya[0] == '1') {
                        $text .= 'Visit Id :- '.$visitId."\r\n";
                        $text .= 'Samples :- SPE';
                        $sample = 1;
                    } else if ($request->spe_atya[0] == '2') {
                        $text .= 'Visit Id :- '.$visitId."\r\n";
                        $text .= 'Samples :- ATYA';
                        $sample = 2;
                    } else {
                        $sample = '';
                    }
                } else {
                    $sample = '';
                }
            }

            if(!empty($text)){
                try{
                    $this->SftpController->uploadSampleFiles('24.199.105.30', 'root', 'BNlY1M$h63uJJsIg', $text, '/var/www/html/blood_donation_dev/samplesupload', $visitId);
                    PhlebotomyScreening::where('visitId',$visitId)->update(['results_sent_at' => Carbon::now()->format('Y-m-d H:i:s')]);
                }
                catch(Exception $e){
                    dd('sftp upload', $e->getMessage());
                }
            }

            $MedicalScreeningRes = PhlebotomyScreening::where('visitId',$visitId)->first();
            $newSuperSoftCollectionExceptions = NULL;
            $submittedCollectionEvents = NULL;
            $submittedCollectionNote = NULL;

            if ($request->new_super_soft_collection_exceptions != "" && $request->new_super_soft_collection_exceptions != NULL) {
                $newSuperSoftCollectionExceptions = implode(',', $request->new_super_soft_collection_exceptions);
            }
            if ($request->submitted_collection_events != "" && $request->submitted_collection_events != NULL) {
                $submittedCollectionEvents = implode(',', $request->submitted_collection_events);
            }
            if ($request->new_note != "" && $request->new_note != NULL) {
                $submittedCollectionNote = implode(',', $request->new_note);
            }
            $flagged_for_waste = ($request->collected_volume < 200) ? 1 : 0;

            // process for phlebotomy table
            $model = PhlebotomyScreening::where('visitId', $request->visitId)->first();
            $inputs = $request->except('_token');
            $table = $model->getTable();
            $columns = Schema::getColumnListing($table);
            $metadata = $model->metadata ? json_decode($model->metadata, true) : [];

            foreach ($inputs as $field => $value) {
                if (in_array($field, $columns)) {
                    if(!empty($value)) {
                        $model->$field = $value;
                        if (!isset($metadata[$field])) {
                            $metadata[$field] = [
                                'updated_by' => Auth::user()->id,
                                'updated_name' => Auth::user()->first_name.' '.Auth::user()->last_name,
                                'updated_at' => date('Y-m-d H:i:s')
                            ];
                        }
                    }
                }
            }
            $model->metadata = json_encode($metadata);
            $model->save();

            $savePhlebotomyScreening = PhlebotomyScreening::updateOrCreate([
                'visitId'=>$request->visitId,
            ],[
                'start_time'=>Carbon::parse($request->start_time)->format('Y-m-d H:i:s'),
                'end_time'=>!empty($request->disconnect_name) ? Carbon::parse('now')->format('Y-m-d H:i:s') : Carbon::parse($request->start_time)->format('Y-m-d H:i:s'),
                'phebotomist_name'=>$request->phebotomist_name,
                'phebotomist_number'=>$request->phebotomist_number,
                'arm_used'=>$request->arm_used,
                'spe_atya' => $sample,
                'program_volume'=>$request->program_volume,
                'collected_volume'=>$request->collected_volume,
                'actual_volume'=>$request->actual_volume,
                'confirmation'=>$request->confirmation,
                'bleedlabel'=>$request->bleedlabel,
                'needle_lot_number'=>$request->needle_lot_number,
                'collection_event_id' => $request->collection_event_id,
                'collection_exception_id'=> $request->super_soft_collection_exception,
                'collectionnote'=> $request->note,
                'notes' => ($request->notes) ?? '',
                'new_super_soft_collection_exceptions' => $newSuperSoftCollectionExceptions,
                'submitted_collection_events' => $submittedCollectionEvents,
                'collection_notes' => $submittedCollectionNote,
                'collection_exceptions' => $request->collection_exceptions,
                'restrict_start_time' => Carbon::parse($request->restrict_start_time)->format('Y-m-d H:i:s'),
                'restrict_arm_check' => $request->restrict_arm_check,
                'restrict_needle_lot' => $request->restrict_needle_lot,
                'flagged_for_waste' => $flagged_for_waste,
                'disconnect_name' => !empty($request->disconnect_name) ? $request->disconnect_name : ''
            ]);

            Donor::where('id', $screening_visitor->donor->id)->update(['last_donation_volume' => $request->collected_volume]);

            // echo "CJ2";
            // echo "<pre>";print_r($taskIds);
            // die;
            // Split the comma-separated task_ids into an array
            try{
                $MedicalSc = MedicalScreening::where('visitId',$visitId)->first();
                InventoryForDonor::updateOrCreate(['donorId' => $request->donor_id, 'ucn' => $MedicalSc->ucn], [
                    'ucn' => $MedicalSc->ucn,
                    'caseNumber' => '',
                    'collectionDate' => date('Y-m-d'),
                    'totalVolumn' => $request->actual_volume,
                    'donorId' => $request->donor_id,
                    'visitId' => $request->visitorId,
                    'unitStatus' => 'Applicant',
                    'created_at' => Carbon::parse()->format('Y-m-d H:i:s')
                ]);
            }
            catch(Exception $e){
                dd('InventoryForDonor', $e->getMessage());
            }
            
            
            // echo "<pre>";print_r($collectionExceptions);
            // echo "<pre>";print_r($taskIds);
            // die;
            if ($collectionExceptions != "" || $collectionExceptions != NULL)
            {
                $isCollection = Collectionexceptionevent::where('collection_event_id', $request->collection_event_id)->where('super_soft_collection_exception', $request->collection_exceptions)->where('visitId', $visitId)->first();

                if(empty($isCollection)) {
                    try{
                        $collectionexceptionevent = new Collectionexceptionevent;
                        $collectionexceptionevent->visitId = $visitId;
                        $collectionexceptionevent->collection_event_id = $request->collection_event_id;
                        $collectionexceptionevent->created_by = Auth::id();
                        $collectionexceptionevent->super_soft_collection_exception = $request->collection_exceptions;
                        $collectionexceptionevent->forms_id = $collectionExceptions->form_id;
                        $collectionexceptionevent->collectionissue_id = $collectionExceptions->collectionissue_id;
                        $collectionexceptionevent->save();
                    }
                    catch(Exception $e){
                        dd('Collectionexceptionevent', $e->getMessage());
                    }

                    try{
                        if(!empty($taskIdsArray)){

                            $taskIdsArray = explode(',', $taskIds['task_id']);

                            // Loop through each task_id and create a new record in Visitorcollectionissuetask table
                            foreach ($taskIdsArray as $taskId) {
                                if(!empty($taskIds) && !empty($taskId)){
                                    $visitorIssueTask = new Visitorcollectionissuetask();
                                    $visitorIssueTask->visitId = $visitId;  // Replace with the actual visitId
                                    $visitorIssueTask->issue_collection_exception_id = $taskIds->id;  // Replace with the actual issue_collection_exception_id
                                    $visitorIssueTask->role_id_for_task = $taskIds->role_id_for_task;
                                    $visitorIssueTask->task_id = $taskId;
                                    $visitorIssueTask->collection_exception_event_id = $collectionexceptionevent->id;
                                    $visitorIssueTask->status = 0;  // Assuming status should be set to 0 (Pending) initially
                                }
                            }
                        }
                        
                    }
                    catch(Exception $e){
                        dd('task_id', $e->getMessage());
                    }

                    try{
                        $collectionissuelog = new Collectionissuelog;
                        $collectionissuelog->collection_exception_event_id = $collectionexceptionevent->id;
                        $collectionissuelog->note = 'Issue created.';
                        $collectionissuelog->created_by = Auth::user()->id;
                        $collectionissuelog->save();
                    }
                    catch(Exception $e){
                        dd('Collectionissuelog', $e->getMessage());
                    }

                    try{
                        $collectionissuelog = new Collectionissuedetail;
                        $collectionissuelog->collection_exception_event_id = $collectionexceptionevent->id;
                        $collectionissuelog->status = '1';
                        $collectionissuelog->save();
                    }
                    catch(Exception $e){
                        dd('Collectionissuedetail', $e->getMessage());
                    }

                    try{
                        $data = [
                            'visit_id' => $request->visitorId,
                            'donor_id' => $request->donor_id,
                            'collection_issue_id' => $request->collection_exceptions,
                            'status' => '2',
                        ];
                        Donorcollectionissuetasklog::create($data);
                    }
                    catch(Exception $e){
                        dd('Donorcollectionissuetasklog', $e->getMessage());
                    }
                }
            }

            $res = Donor::find($screening_visitor->donor->id);
            $res->status = '1';
            $res->save();
            // echo "<pre>";print_r($res);die;
            // die;
            try{
                if($queueStatus = getQueueStatus($visitId)) {
                    $queueStatus->stage = $slug;
                    $queueStatus->status = queueInprogressStage( $slug );
                    $queueStatus->save();
                }
            }
            catch(Exception $e){
                dd('queueStatus', $e->getMessage());
            }

            // process for donor collection table
            try{
                $model = DonorCollection::where('donor_id', $screening_visitor->donor->id)->first();
                $inputs = $request->except('_token');
                $table = $model->getTable();
                $columns = Schema::getColumnListing($table);
                $metadata = $model->metadata ? json_decode($model->metadata, true) : [];
            }
            catch(Exception $e){
                dd('DonorCollection', $e->getMessage());
            }

            try{
                foreach ($inputs as $field => $value) {
                    if (in_array($field, $columns)) {
                        if(!empty($value)) {
                            $model->$field = $value;
                            if (!isset($metadata[$field])) {
                                $metadata[$field] = [
                                    'updated_by' => Auth::user()->id,
                                    'updated_name' => Auth::user()->first_name.' '.Auth::user()->last_name,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ];
                            }
                        }
                    }
                }
                $model->metadata = json_encode($metadata);
                $model->save();
            }
            catch(Exception $e){
                dd('metadata', $e->getMessage());
            }

            try{
                if ($request->collected_volume < 200) {
                    $scheduleActivities = new ScheduleActivities;
                    // $scheduleActivities->activity_name = 'Collected Volume less than 200';
                    // $scheduleActivities->notes = "Collected Volume less than 200";
                    $scheduleActivities->visitId = $visitId;
                    $scheduleActivities->save();
                }
            }
            catch(Exception $e){
                dd('ScheduleActivities', $e->getMessage());
            }

            $sample_type = '';
            if($savePhlebotomyScreening) {
                if($savePhlebotomyScreening->spe_atya == '1') {
                    $sample_type = '1';
                } elseif($savePhlebotomyScreening->spe_atya == '2') {
                    $sample_type = '2';
                } else if($savePhlebotomyScreening->spe_atya == '3') {
                    $sample_type = '3';
                } else {
                    $sample_type = '';
                }
            }

            //get the donor ID
            $donorId = getDonorId(null, $savePhlebotomyScreening->visitId);

            // update donor status
            $this->servicesRepository->updateDonorStatus($donorId->donor->id);

            // store the data in the sample_inventories table
            if($sample_type == '1' || $sample_type == '2') {
                try{
                    SampleInventory::updateOrCreate(
                        ['donor_id' => $donorId->donor->id, 'phlebotomy_screenings_id' => $savePhlebotomyScreening->id ],
                        [
                            'donor_id' => $donorId->donor->id ?? '',
                            'phlebotomy_screenings_id' => $savePhlebotomyScreening->id ?? '',
                            'status' => SampleInventory::APPLICANT,
                            'sample_type' => $sample_type ?? '',
                            'collected_volume' => $savePhlebotomyScreening->collected_volume ?? '',
                            'actual_volume' => $savePhlebotomyScreening->actual_volume ?? '',
                        ]
                    );
                }
                catch(Exception $e){
                    dd('SampleInventory', $e->getMessage());
                }
                
            } elseif($sample_type == '3') {
                // Check if sample_type 1 entry already exists
                try{
                    $existingSampleTypeSPE = SampleInventory::where('donor_id', $donorId->donor->id)
                    ->where('phlebotomy_screenings_id', $savePhlebotomyScreening->id)
                    ->where('sample_type', SampleInventory::SPE)
                    ->exists();
        
                    // Check if sample_type 2 entry already exists
                    $existingSampleTypeATYA = SampleInventory::where('donor_id', $donorId->donor->id)
                        ->where('phlebotomy_screenings_id', $savePhlebotomyScreening->id)
                        ->where('sample_type', SampleInventory::ATYA)
                        ->exists();
                }
                catch(Exception $e){
                    dd('SampleInventory second', $e->getMessage());
                }

                // Store data with sample_type 1
                if(!$existingSampleTypeSPE) {
                    try{
                        SampleInventory::create([
                            'donor_id' => $donorId->donor->id ?? '',
                            'phlebotomy_screenings_id' => $savePhlebotomyScreening->id ?? '',
                            'status' => SampleInventory::APPLICANT,
                            'sample_type' => SampleInventory::SPE,
                            'collected_volume' => $savePhlebotomyScreening->collected_volume ?? '',
                            'actual_volume' => $savePhlebotomyScreening->actual_volume ?? '',
                        ]);
                    }
                    catch(Exception $e){
                        dd('SampleInventory create', $e->getMessage());
                    }
                }

                // Store data with sample_type 2
                if(!$existingSampleTypeATYA) {
                    try{
                        SampleInventory::create([
                            'donor_id' => $donorId->donor->id ?? '',
                            'phlebotomy_screenings_id' => $savePhlebotomyScreening->id ?? '',
                            'status' => SampleInventory::APPLICANT,
                            'sample_type' => SampleInventory::ATYA,
                            'collected_volume' => $savePhlebotomyScreening->collected_volume ?? '',
                            'actual_volume' => $savePhlebotomyScreening->actual_volume ?? '',
                        ]);
                    }
                    catch(Exception $e){
                        dd('SampleInventory create second', $e->getMessage());
                    }
                }
            }

            if($screening_visitor->queueStatus->status == "11"){
                try{
                    $MedicalSc = MedicalScreening::where('visitId',$visitId)->first();

                    if($queueStatus = getQueueStatus($visitId)) {
                        $queueStatus->stage = $slug;
                        $queueStatus->status = queueCompleteStage( $slug ); //Complete
                        $queueStatus->save();
                    }
                }
                catch(Exception $e){
                    dd('getQueueStatus', $e->getMessage());
                }

                /*DonorSampleMaster::firstOrCreate([
                    'type' => '1',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ],[
                    'sample_id'=>'VAT'.time(),
                    'type'=>'1',
                    'collection_date'=>date('Y-m-d H:i:s'),
                    'ucn'=>$MedicalSc->ucn,
                    'creation_order'=>'1',
                    'status'=>'0',
                    'visitId'=>$visitId,
                ]);
                DonorSampleMaster::firstOrCreate([
                    'type' => '2',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ],[
                    'sample_id'=>'NAT'.time(),
                    'type'=>'2',
                    'collection_date'=>date('Y-m-d H:i:s'),
                    'ucn'=>$MedicalSc->ucn,
                    'creation_order'=>'2',
                    'status'=>'0',
                    'visitId'=>$visitId,
                ]);
                DonorSampleMaster::firstOrCreate([
                    'type' => '5',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ],[
                    'sample_id'=>'BACKUP'.time(),
                    'type'=>'5',
                    'collection_date'=>date('Y-m-d H:i:s'),
                    'ucn'=>$MedicalSc->ucn,
                    'creation_order'=>'3',
                    'status'=>'0',
                    'visitId'=>$visitId,
                ]);*/

                // If first time donor or 3 years passed
                DonorSampleMaster::firstOrCreate([
                    'type' => '3',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ], [
                    'sample_id' => 'ATYA' . time(),
                    'collection_date' => date('Y-m-d H:i:s'),
                    'creation_order' => '4',
                    'status' => '0',
                    'type' => '3',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ]);

                // If first time donor  or 6 months passed
                DonorSampleMaster::firstOrCreate([
                    'type' => '4',
                    'ucn' => $MedicalSc->ucn,
                    'visitId' => $visitId,
                ], [
                    'sample_id' => 'SPE' . time(),
                    'collection_date' => date('Y-m-d H:i:s'),
                    'creation_order' => '5',
                    'status' => '1',
                ]);
            }
        }
        catch(Exception $e){
            dd($e->getMessage());
        }
        /* }
        else{
            try{
                $MedicalSc = MedicalScreening::where('visitId',$visitId)->first();

                if($queueStatus = getQueueStatus($visitId)) {
                    $queueStatus->stage = $slug;
                    $queueStatus->status = queueCompleteStage( $slug ); //Complete
                    $queueStatus->save();
                }
            }
            catch(Exception $e){
                dd('getQueueStatus', $e->getMessage());
            }
        } */
    }

    function checkCDCR(Request $request){
        $donor = ScreeningVisitor::where('visitId', $request->visitId)->first();
        // echo "<pre>";print_r($donor);die;
        $birthDate = empty($donor->donor->date_of_birth) ? '1990-01-01' : Carbon::parse($donor->donor->date_of_birth)->toDateString();
        // echo substr($donor->donor->ssn_passport_number,-5);die;
        $checkCDCRStatus = [
            // "DonorIdNumber"=>'44131',
            "DonorIdNumber"=>substr($donor->donor->ssn_passport_number,-5),
            "DonorIdTypeInd"=> "SSN",
            // "lastName"=>'McDougall',
            // "firstName"=>'Ryan',
            // "gender"=>'M',
            // "birthDate"=>'1987-07-11',
            "birthDate"=>$birthDate,
            "SiteCode"=> "1663",
        ];
        $CDCRCheck = app("restapi")->http()->post("/api/v1/cdcs/inquiry",$checkCDCRStatus);
        $CDCRChecks = $CDCRCheck->json();

        // echo "<pre>";print_r($CDCRChecks);die;
        return $this->sendSuccessData(['success'=>true,'message','CDCS get result','data'=>$CDCRChecks]);
    }

    function saveSamplePhlebotomy(Request $request) {
        PhlebotomyScreening::create($request->all());
        return redirect(route('queue.index'));
    }

    function medicalScreening(Request $request, $visitId) {
        $donor = ScreeningVisitor::where('visitId', $visitId)->first();

        $screening_visitor = ScreeningVisitor::where('slug', 'medical-screening')
        ->where('visitId', $visitId)
        ->first();

        if(!$screening_visitor) {
            $screening_visitor = ScreeningVisitor::create([
                'donor_id'  =>  $donor->donor_id,
                'visitId'   =>  $visitId,
                'visit_datetime'    =>  date('Y-m-d h:i:s'),
                'status'            =>  1,
                'current_index'     =>  -1,
                'slug'              =>  'medical-screening',
            ]);
        }
        if($queueStatus = getQueueStatus($visitId)) {
            $queueStatus->stage = 'medical-screening';
            $queueStatus->status = queuePendingStage( 'medical-screening' ); //Pending
            $queueStatus->save();
        }
            $url = route('screening.printLabel');
            return redirect($url."?id".$visitId)->with('success', 'The submit has been successfully.');
    }

    function changeKisok(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        if(isset($request->accept)){
            $donor = ScreeningVisitor::where('visitId', $request->visitId)->first();
            $res = Donor::find($donor->donor->id);
            $res->status = $request->accept;
            $res->save();

            if($queueStatus = getQueueStatus($request->visitId)) {
                $queueStatus->stage = $request->slug;
                // $queueStatus->status = 7;
                $queueStatus->status = queueInprogressStage( $request->slug );
                $queueStatus->save();
            }
            return $this->sendResponse(true,'Review status updated successfully');
        }
        if($request->kisokReview != null) {
            foreach($request->kisokReview as  $key=>$value){
                Submition::updateOrCreate(['id'=>$value['id']],['input_nurse'=>$value['input'],'comments'=>$value['comments']]);
            }
            return $this->sendResponse(true,'Kisok Review updated successfully');
        } else {
            return $this->sendResponse(true,'Kisok Review updated successfully');
        }
    }

    public function saveoutbounddonordata(Request $request)
    {
        // echo "saveoutbounddonordata";
        // echo "<pre>";print_r($request->all());
        try {
            // Validate and save the data
            $outbounddonorcheck = new Outbounddonorcheck;
            $outbounddonorcheck->donorName = $request->donorName;
            $outbounddonorcheck->dob = $request->dob;
            $outbounddonorcheck->last5SSN = $request->last5SSN;
            $outbounddonorcheck->last2DonationDate1 = $request->last2DonationDate1;
            $outbounddonorcheck->last2DonationDate2 = $request->last2DonationDate2;
            $outbounddonorcheck->save();

            // Return success response
            return response()->json(['success' => true, 'message' => 'Data saved successfully']);
        } catch (\Exception $e) {
            // Return error response
            return response()->json(['success' => false, 'message' => 'Error saving data', 'error' => $e->getMessage()], 500);
        }
    }

    public function printLabel(Request $request)
    {
        $medical = MedicalScreening::where('visitId', $request->id)->first();
        // $code = $medical->ucn;
        //echo "<pre>";print_r($code);die;
        //$modifiedCode = str_replace("001", "SHB", $code);
        $barcode_sequence_data = BarcodeSequence::select('*')->orderBy('id','desc')->first();
        $barcode_last_number = $barcode_sequence_data->last_number;


        $barcode_sequence_all_data = BarcodeSequence::select('*')
                                    ->where('visitId',$request->id)
                                    ->orderBy('id','desc')
                                    ->first();
        // echo "<pre>";print_r($barcode_sequence_all_data);die;

        // if ($barcode_sequence_all_data == "" || $barcode_sequence_all_data == NULL || 1) {
        if ($barcode_sequence_all_data == "" || is_null($barcode_sequence_all_data)) {
            // echo "if";die;
            $barcodeSequence = new BarcodeSequence;
            // $barcodeSequence->last_number = $barcode_last_number;
            $barcodeSequence->last_number = ++$barcode_last_number;
            $barcodeSequence->visitId = $request->id;
            $barcodeSequence->save();

            // echo $barcodeSequence->last_number;

            $medicalScreening = MedicalScreening::where('visitId', $request->id)->first();
            // echo "<pre>";print_r($medicalScreening);die;

            if ($medicalScreening) {
                $medicalScreening->update([
                    'ucn_barcode' => $barcodeSequence->last_number,
                ]);
            }
        }

        $modifiedCode = "SHB".$barcode_last_number;

        $visitId = $request->id;

        $fetchAllSamples = DonorSampleMaster::where('visitId', $visitId)->pluck('visitId', 'type')->toArray();

        // die;
        // cod = shb .seq.;
        // update - ucn  barcod3
        // $modifiedCode = preg_replace('/001(\d*)/', 'SHB$1', $code);
        // echo $modifiedCode;die;

		if($request->type == 'data'){
            // echo "CJ1";die;
			return view('screening.components.medical-screening-label-with-data',compact('modifiedCode', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-with-data',compact('code','modifiedCode'));
		}elseif($request->type == 'struct'){
            // echo "CJ2";die;
			return view('screening.components.medical-screening-label-structure-vanila',compact('modifiedCode', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-structure-vanila',compact('code','modifiedCode'));
		}
        elseif($request->type == 'newstruct'){
            // echo "CJ3";die;
            return view('screening.components.medical-screening-label-new-structure',compact('modifiedCode', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-new-structure',compact('code','modifiedCode'));
        }
        elseif($request->type == 'newstructwithdata'){
            // echo "CJ4";die;
            return view('screening.components.medical-screening-label-new-structure-with-data',compact('modifiedCode', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-new-structure-with-data',compact('code','modifiedCode'));
        }
        elseif($request->type == 'original'){
            return view('screening.components.medical-screening-label-new-design-original',compact('modifiedCode', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-new-design-original',compact('code','modifiedCode'));
        }
        else {
            // echo "CJ5";die;
			return view('screening.components.medical-screening-label-new-design',compact('modifiedCode', 'medical', 'visitId', 'fetchAllSamples'));
            // return view('screening.components.medical-screening-label-new-design',compact('code','modifiedCode'));
		}

    }

    // for display the view of create the manifest
    public function manifest(Request $request)
    {
        // $destinations = $this->manifestRepo->getDestinations();
        $destinations = FieldsList::select('*')->where('type','manifest_details_destination')->get();
        $sampleTypes = $this->manifestRepo->getSampleTypes();
        return view('screening.manifest.createManifest', compact('destinations', 'sampleTypes'));
    }

    /**
     * get the sample type related to the barcode scanned ucn
     * @return JsonResponse
     */
    public function getSampleType(Request $request)
    {
        try {
            if($request->input('ucn') != '' && $request->input('ucn') != null) {
                // \DB::enableQueryLog();

                $sampleTypes = DonorSampleMaster::where('ucn', $request->input('ucn'))->get();
                // $sampleTypes = DonorSampleMaster::where('ucn', $request->input('ucn'))->where('status',DonorSampleMaster::INVENTORY)->get();

                $sample_types = [];
                $arr = ['1'=>'VMT','2'=>'NAT','3'=>'ATYA','4'=>'SPE','5'=>'BACKUP'];
                foreach ($sampleTypes as $key => $sampleType) {
                    if(array_key_exists($sampleType->type, $arr)) {
                        $sample_types[] = $arr[$sampleType->type];
                    }
                }
            }
            return $this->sendResponse($sample_types, '');
        } catch(\Exception $e) {
            return $this->sendError($e->getMessage(), 500);
        }
    }

    /**
     * update the sample status after the scanning the code from the barcode gun
     * @return JsonResponse
     */
    public function updateSampleStatus(Request $request) {
        $count = 0;
        $scanUcnNumber = $request->get('scanCode');
        $sampleType = $request->get('sampleType');

        $sampleTypeArray = ['1'=>'VMT','2'=>'NAT','3'=>'ATYA','4'=>'SPE','5'=>'BACKUP'];
        $sampleTypeIndex = array_search($sampleType, $sampleTypeArray);
        $visitId = $request->session()->get('visitId', '');

        $lastCharacter = substr($scanUcnNumber, -1);
        if ($lastCharacter == 'S' || $lastCharacter == 'P' || $lastCharacter == 'N' || $lastCharacter == 'T' || $lastCharacter == 'V') {
            $scanUcnNumber = substr($scanUcnNumber, 0, -1);
        }

        $donorSamples = DonorSampleMaster::where('ucn', $scanUcnNumber)->where('type', $sampleTypeIndex)->first();
        // $donorSamples = DonorSampleMaster::where('ucn', $scanUcnNumber)->where('type', $sampleTypeIndex)->where('status', DonorSampleMaster::INVENTORY)->first();

        if($donorSamples) {
            $array_unique = $request->session()->get('array_unique', []);
            array_push($array_unique, $scanUcnNumber);
            array_unique($array_unique);
            $request->session()->put('array_unique', $array_unique);

            $visitId = $donorSamples->visitId;
            $request->session()->put('visitId', $visitId);

            $donorSamples->status = '2';
            $donorSamples->save();

            $screening_visitor = ScreeningVisitor::with('donor')->where('visitId', $request->session()->get('visitId'))->first();
            if($screening_visitor !== null){
                $donorName = $screening_visitor->donor->first_name;
            } else {
                $donorName = '';
            }

            $donorSamplesCheck = DonorSampleMaster::where('ucn', $scanUcnNumber)->first();
            if(!empty($donorSamplesCheck->manifest_number)){
                return response()->json(['error' => true, 'message' => 'This sample is already added in other manifest']);
                exit;
            }

            $totalSuccess = DonorSampleMaster::where('ucn', $scanUcnNumber)->whereIn('status', [DonorSampleMaster::CONFIRMED, DonorSampleMaster::PENDING])->get();
            $totalSuccessCount = count($totalSuccess);

            $totalRemain = DonorSampleMaster::where('ucn', $scanUcnNumber)->where('status', DonorSampleMaster::INVENTORY)->get();
            $remainingCount = count($totalRemain);

            $dataArray = $request->session()->get('dataArray', []);
            if (in_array($scanUcnNumber,session('array_unique'))) {
                $data = [
                    'code' => $scanUcnNumber,
                    'visitId' => $request->session()->get('visitId'),
                    'donorName' => $donorName,
                    'totalSuccessCount' => $totalSuccessCount,
                    'remaining' => $remainingCount,
                ];
                array_push($dataArray, $data);
                $uniqueArray = [];
                $seenCodes = [];

                foreach ($dataArray as $element) {
                    $code = $element['code'];

                    $intersect = array_intersect([$code], $seenCodes);

                    if (empty($intersect)) {
                        $uniqueArray[] = $element;
                        $seenCodes[] = $code;
                    } else {
                        $lastIndex = array_search(end($intersect), $seenCodes);
                        $uniqueArray[$lastIndex] = $element;
                    }
                }

                $request->session()->put('dataArray', $uniqueArray);
            }
            $request->session()->save();
        }
        return $this->sendResponse($request->session()->get('dataArray'), __('messages.flash.sample_status_updated'));
    }

    /**
     *
     * @param  CreateManifestRequest  $request
     * @return Application|RedirectResponse|Redirector
     */
    public function storeManifest(Request $request)
    {
        $manifest = Manifest::updateOrCreate(
            ['manifest_number' => strtoupper($request->manifest)],
            [
                'total_donors_count' => $request->total_donors_count,
                'destination' => $request->destination,
                'target_shipped_date' => $request->target_ship_date,
                'bill_of_lading' => $request->bill_of_lading,
                'status' => $request->status,
            ]
        );

        // echo "<pre>";print_r($request->all());die;
        $scheduleActivities = new ScheduleActivities;
        $scheduleActivities->activity_name = 'Manifest';
        $scheduleActivities->notes = $request->bill_of_lading;
        $scheduleActivities->manifests_id = $manifest->id;
        $scheduleActivities->save();

        $manifest_id = $manifest->id;

        $manifestDetails = json_decode($request->manifest_details, true);
        if($manifestDetails) {
            foreach ($manifestDetails as $key => $manifestDetail) {
                $response = ManifestDetails::updateOrCreate(
                    ['manifest_id' => $manifest_id, 'visitId' => $manifestDetail['visitId']],
                    [
                        'scanned_count' => $manifestDetail['scanned_count'],
                        'remain_count' => $manifestDetail['remain_count'],
                        'ucn' => $manifestDetail['ucn'],
                        'donor_name' => $manifestDetail['donor_name'],
                    ]
                );
            }
            DonorSampleMaster::where('visitId', $manifestDetail['visitId'])->update(['manifest_number' => strtoupper($request->manifest)]);
        } else {
            Flash::error(__('messages.manifest.manifest_details_not_found'));
        }

        Flash::success(__('messages.manifest.create_manifest'));

        $request->session()->forget(['visitId', 'array_unique', 'dataArray']);

        return redirect(route('screening.manifest'));
    }

    // for View Manifests
    public function manifestList()
    {
        $getPending = Manifest::where('status', '')->first();
        DonorSampleMaster::where('status', 1)->get();
        return view('screening.manifest.manifest-list');
    }

    // for display the manifest details
    public function manifestDetailsList(Request $request, $id)
    {
        return view('screening.manifest.manifest-details-list', compact('id'));
    }

    public function manifestDetailsEdit(Request $request, $id)
    {
        // $destinations = $this->manifestRepo->getDestinations();
        $destinations = FieldsList::select('*')->where('type','manifest_details_destination')->get();
        $manifest = Manifest::find($id);

        $manifestDetails = ManifestDetails::toBase()->where('manifest_id',$manifest->id)->get();
        $manifestDetailsData = [];
        foreach ($manifestDetails as $value) {
            $manifestDetailsData[] = [
                'ucn' =>  $value->ucn,
                'donor_name' => $value->donor_name,
                'visitId' => $value->visitId,
                'scanned_count' => $value->scanned_count,
                'remain_count' => $value->remain_count
            ];
        }
        return view('screening.manifest.updateManifest', compact('destinations','manifestDetails','manifest','manifestDetailsData','id'));
    }

    /**
     * @return JsonResponse
    */
    public function openManifest(Request $request)
    {
        if($request->menifest_id) {
            $manifest = Manifest::with('manifest_details')->where('id',$request->menifest_id)->first();
        } else {
            $manifest = Manifest::with('manifest_details')->where('status', '1')->first();
        }

        if($manifest) {
            if($manifest->manifest_details) {

                foreach ($manifest->manifest_details as $key => $detail) {
                    if($detail) {
                        $array_unique = $request->session()->get('array_unique', []);
                        array_push($array_unique, $detail->ucn);
                        array_unique($array_unique);
                        $request->session()->put('array_unique', $array_unique);

                        $visitId = $request->session()->get('visitId', '');
                        $request->session()->put('visitId', $detail->visitId);

                        $data = [
                            'code' => $detail->ucn,
                            'visitId' => $request->session()->get('visitId'),
                            'donorName' => $detail->donor_name,
                            'totalSuccessCount' => $detail->scanned_count,
                            'remaining' => $detail->remain_count,
                        ];
                        $dataArray = $request->session()->get('dataArray', []);
                        array_push($dataArray, $data);

                        $uniqueArray = [];
                        $seenCodes = [];

                        foreach ($dataArray as $element) {
                            $code = $element['code'];

                            $intersect = array_intersect([$code], $seenCodes);

                            if (empty($intersect)) {
                                $uniqueArray[] = $element;
                                $seenCodes[] = $code;
                            } else {
                                $lastIndex = array_search(end($intersect), $seenCodes);
                                $uniqueArray[$lastIndex] = $element;
                            }
                        }

                        $request->session()->put('dataArray', $uniqueArray);

                        $request->session()->save();
                    }
                }
            }
        }

        $manifest_details = [
            'manifest' => $manifest,
            'dataArray' => $request->session()->get('dataArray'),
        ];

        return $this->sendResponse($manifest_details, __('messages.flash.sample_status_updated'));
    }

    public function removeManifestDetail(Request $request)
    {
        $ucn = $request->input('ucn');

        // Remove data from the session
        $dataArray = session('dataArray', []);
        $updatedDataArray = array_filter($dataArray, function ($data) use ($ucn) {
            return $data['code'] !== $ucn;
        });

        // Update the session with the modified data array
        session(['dataArray' => $updatedDataArray]);

        // Update the status of the removed data in the database
        DonorSampleMaster::where('ucn', $ucn)->update(['status' => DonorSampleMaster::INVENTORY]);

        $manifest_details = [
            'dataArray' => $updatedDataArray,
        ];

        return $this->sendResponse($manifest_details, 'Data removed successfully.');
    }

    public function sampleCSV() {
        return view('screening.sample-csv');
    }

    public function uploadCSV(Request $request)
    {
        $file = $request->file('file');
        $errors = [];

        // if file is not selected
        if($file != null) {
            // selected file type is CSV and also extension is CSV
            if($file->getMimeType() == "text/csv" && $file->getClientOriginalExtension() == "csv") {
                // Store the uploaded file in a temporary location
                $path = $file->store('temp');

                // Open the file for reading
                $handle = fopen(public_path('uploads/'.$path), 'r');

                $importDataArray = array();
                $sample_csv_fields = config('sample_csv_fields');
                $headers = fgetcsv($handle);

                $i = 0;
                // Read the CSV file line by line
                while (($data = fgetcsv($handle)) !== false) {

                    $num = count($data);

                    //check the headers are proper with the sample csv file
                    if($headers !== $sample_csv_fields['sample_fields']){
                        $error = __('messages.flash.csv_imported_header');
                        array_push($errors, $error);
                    }

                    // Skip first row (Remove below comment if you want to skip the first row)
                    // if ($i == 0) {
                    //     $i++;
                    //     continue;
                    // }

                    for ($c = 0; $c < $num; $c++) {
                        $importDataArray[$i][] = $data[$c];
                    }
                    $i++;
                }

                // if errors then redirect back with those error.
                if(count($errors) > 0) {
                    return redirect()->back()->withErrors($errors);
                }

                // Close the file handle
                fclose($handle);

                foreach($importDataArray as $importData) {
                    try {
                        //get the donorID
                        $donor_id = getDonorId($importData[0], null);

                        if($donor_id) {
                            //update the donor status based negative and positive value
                            $this->servicesRepository->updateDonorStatus($donor_id->donor->id, $importData[4]);

                            //update the sample status based negative and positive value
                            $res = $this->phlebotomyScreeningRepo->updatePhlebotomySampleStatus($donor_id->visitId, $importData[4]);

                            //update the sample inventory status based negative and positive value
                            $this->sampleInventoryRepository->updateSampleInventoryStatus($donor_id->donor->id, $importData[4]);
                        }
                    } catch(\Exception $e) {
                        \Log::error($e->getMessage());
                        \DB::rollBack();
                    }
                }
                // Delete the temporary file
                unlink(public_path('uploads/'.$path));

                Flash::success(__('messages.flash.csv_imported'));
                return redirect()->back();
            } else {
                Flash::error(__('messages.flash.csv_imported_error'));
                return redirect()->back();
            }
        } else {
            Flash::error(__('messages.falsh.csv_imported_error'));
            return redirect()->back();
        }
    }

    public function showInventory() {
        return view('screening.inventory.show_inventory');
    }

    // change the sample status pending to Inventory
    public function scanSample(Request $request) {
        try {
            if($request->ucn != null) {
                $scanUcnNumber = $request->ucn;
                $sampleTypeArray = ['V'=>'1','N'=>'2','A'=>'3','S'=>'4','B'=>'5'];

                $lastCharacter = substr($scanUcnNumber, -1);
                if ($lastCharacter == 'V' || $lastCharacter == 'N' || $lastCharacter == 'A' || $lastCharacter == 'S') {
                    $request->ucn = substr($scanUcnNumber, 0, -1);
                    $type = $sampleTypeArray[$lastCharacter];
                } else {
                    $type = '5';
                }

                // if($request->type != null && $request->ucn != null) {
                $alreadyScanSample = DonorSampleMaster::where('ucn', $request->ucn)->where('type', $type)->where('status', DonorSampleMaster::CONFIRMED)->first();
                // $alreadyScanSample = DonorSampleMaster::where('ucn', $request->ucn)->where('type', $request->type)->where('status', DonorSampleMaster::INVENTORY)->first();

                if($alreadyScanSample) {
                    return $this->sendSuccess(__('messages.flash.sample_already_scanned'));
                } else {
                    $samples = DonorSampleMaster::where('ucn', $request->ucn)
                        ->where('type', $type)
                        ->get();

                    foreach($samples as $sample) {
                        $sample->status = DonorSampleMaster::CONFIRMED;
                        $sample->save();
                    }

                    if($samples && $samples != null) {
                        return $this->sendSuccess(__('messages.flash.sample_scanned'));
                    } else {
                        return $this->sendError(__('messages.flash.sample_not_scanned'), 500);
                    }
                }
            }
        } catch(\Exception $e) {
            return $this->sendError($e->getMessage(), 500);
        }
    }

    public function showDonorSuitabilityForm(Request $request) {
        $data = $request->all();
        $form = null;

        if($data) {
            //update the donor status as 'Deferred'
            $this->servicesRepository->updateDonorStatus(null, 'deferred', $data['donorId']);

            $formId = 'FORM-AS';
            $form = Forms::where('form_id', $formId)->first();
        }

        if($form && $form != null) {
            return $this->sendResponse($form, __('messages.flash.donor_suitability_form_found'));
        } else {
            return $this->sendError(__('messages.flash.donor_suitability_form_not_found'), 200);
        }
    }

    // Display the upload donor suitability form
    public function getDonorSuitabilityForm(Request $request, $visitId)
    {
        return view('screening.suitability_form.upload_suitability_form', compact( 'visitId'));
    }

    //uploading the donor suitability form and assign to the CMO(doctor)
    public function uploadDonorSuitabilityForm(Request $request)
    {
        $data = $request->all();

        if($data) {
            $associateForm = AssociateForms::with('media')->where('visitId', $data['visitId'])->first();
            $doctorUser = getDoctorUser();
            // echo "<pre>";
            // print_r($associateForm);die;
            if($associateForm) {
                $input = [
                    'visitId' => $data['visitId'] ?? '',
                    'suitability_send_to_cmo' => isset($doctorUser) ? $doctorUser->id : '',
                    'file' => $data['file'],
                    'sutaibility_form_status' => AssociateForms::SUBMITTED
                ];
                $response = $this->associateFormsRepo->update($input, $associateForm->id);
            } else {
                $input = [
                    'visitId' => $data['visitId'] ?? '',
                    'suitability_send_to_cmo' => isset($doctorUser) ? $doctorUser->id : '',
                    'file' => $data['file'],
                    'sutaibility_form_status' => AssociateForms::SUBMITTED
                ];
                $response = $this->associateFormsRepo->store($input);
            }

            if($response && $response !== null) {
                Flash::success(__('messages.flash.donor_suitability_form_upload'));
                return redirect(route('screening.get-donor-suitability-form', $data['visitId']));
            } else {
                Flash::error(__('messages.flash.something_went_wrong'));
                return redirect(route('screening.get-donor-suitability-form', $data['visitId']));
            }
        } else {
            Flash::error(__('messages.flash.something_went_wrong'));
            return redirect(route('screening.get-donor-suitability-form', $data['visitId']));
        }
    }

    // get frequencies for the pyhsical fields
    public function getFrequencies() {
        $frequencies = $this->equipmentRepository->getFrequencies();

        return $this->sendResponse($frequencies, 'Frequencies are found successfully!');
    }

    public function getMedications(Request $request, $visitId)
    {
        return view('screening.physical_medications_details.index', compact( 'visitId'));
    }

    // physical medications approve by the doctor
    public function updateMedicationStatus(Request $request, $visitId)
    {
        $data = $request->all();

        if($data) {
            $physicalScreening = PhysicalScreening::where('visitId', $visitId)->first();
            if($physicalScreening) {
                if($data['status'] == "1"){
                    $approveByDoctor = true;
                    $status = 'deferred';
                } elseif($data['status'] == "2") {
                    $approveByDoctor = false;
                    $status = null;
                }

                $input = [
                    'medication_status' => $data['status'],
                    'approve_by_doctor' => $approveByDoctor,
                ];

                $this->physicalScreeningRepo->update($input, $physicalScreening->id);

                //donor status updated as "Deferred"
                $donor = getDonorId(null, $visitId);
                if($donor) {
                    $this->servicesRepository->updateDonorStatus($donor->donor_id, $status);
                }
            }
        }
        Flash::success(__('messages.flash.medication_status'));
        return redirect(route('admin.dashboard'));
    }

    public function showPhysicalScreening(Request $request, $visitId)
    {
        $physicalScreening = PhysicalScreening::where('visitId', $visitId)->first();
        return view('screening.physical_screening_details', compact('visitId', 'physicalScreening'));
    }

    // physical screenings approve by the QA
    public function updatePhysicalScreening(Request $request)
    {
        $data = $request->all();

        if($data) {
            $physicalScreening = PhysicalScreening::where('visitId', $data['visitId'])->first();

            if($physicalScreening) {
                if($data['approveStatus'] == "1"){
                    $approveByQA = true;
                } elseif($data['approveStatus'] == "0") {
                    $approveByQA = false;
                }

                $input = [
                    'notes_by_qa' => $data['notes'],
                    'approve_by_qa' => $approveByQA,
                ];

                $this->physicalScreeningRepo->update($input, $physicalScreening->id);
            }
        }

        return $this->sendResponse(null, __('messages.flash.status_update'));
    }

    public function bodyparameters()
    {
        $bodyparameters = BodyParameters::select('*')->get();
        return view('screening.body_parameters.bodyparameters',compact('bodyparameters'));
    }

    public function addbodyparameters()
    {
        return view('screening.body_parameters.addbodyparameters');
    }

    public function editbodyparameters(Request $request,$id)
    {
        $bodyparameters = BodyParameters::find($id);
        // echo "<pre>";print_r($bodyparameters);die;

        if ($bodyparameters) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('screening.body_parameters.editbodyparameters', compact('bodyparameters'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('screening.body_parameters.bodyparameters')->with('error', 'Note type not found');
    }

    public function updatebodyparameters(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        // The collection exception name field is required.
        try {
            // Validate the request data
            $request->validate([
                'temperature_min' => 'required|numeric',
                'temperature_max' => 'required|numeric',
                'systolic_min' => 'required|numeric',
                'systolic_max' => 'required|numeric',
                'diastolic_min' => 'required|numeric',
                'diastolic_max' => 'required|numeric',
                'pulse_min' => 'required|numeric',
                'pulse_max' => 'required|numeric',
                'man_hematocrit_min' => 'required|numeric',
                'man_hematocrit_max' => 'required|numeric',
                'woman_hematocrit_min' => 'required|numeric',
                'woman_hematocrit_max' => 'required|numeric',
                'total_protein_min' => 'required|numeric',
                'total_protein_max' => 'required|numeric',
                'weight_min' => 'required|numeric',
                'weight_max' => 'required|numeric',
            ]);

            // Find the BodyParameters record by ID
            $bodyparameters = BodyParameters::find($request->id);

            // Check if the bodyparameters record exists
            if (!$bodyparameters) {
                return redirect()->route('screening.bodyparameters')->with('error', 'Body Parameters not found');
            }

            // Update the values with the request data
            $bodyparameters->update($request->all());

            // Redirect back with a success message
            return redirect()->route('screening.bodyparameters')->with('success', 'Body Parameters updated successfully');
        } catch (\Exception $e) {
            // Redirect back with an error message
            return redirect()->route('screening.bodyparameters')->with('error', 'Error updating Body Parameters: ' . $e->getMessage());
        }
    }

    public function deletebodyparameters(Request $request)
    {
       $data = $request->validate([
            'id' => 'required|exists:body_parameters,id',
        ]);

        $bodyparameters = BodyParameters::find($data['id']);

        // Check if the note exists
        if ($bodyparameters) {
            // Delete the note
            $bodyparameters->delete();

            return redirect()->route('screening.bodyparameters')->with('success', 'Body parameters deleted successfully');
        }

        return redirect()->route('screening.bodyparameters')->with('error', 'Body parameters not found');

    }

    public function screeningresult(Request $request,$visitId)
    {
        // $medicalScreeningData = MedicalScreening::where('visitId', $visitId)->first();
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

        $collectionExceptionForms = collectionScreeningForm::where('visit_id', $visitId)->get()->toArray();

        $inventory = InventoryForDonor::where('visitId', $visitId)->first();

        $queueStatus = QueueStatus::where('visitId', $visitId)->first();

        $getAllEvents = collectionScreeningForm::where('visit_id', $visitId)->get();

        $fetchAllCollectionExceptionEvents = Collectionexceptionevent::with('collectionEvent', 'collectionExceptions', 'createdBy')->where('visitId', $visitId)->get();

        return view('screening.components.screeningresult', compact('medicalScreeningData','visitId',
        'phlebotomyData','donorCollection','station', 'collectionExceptionForms', 'inventory', 'queueStatus',
        'getAllEvents', 'fetchAllCollectionExceptionEvents'));
    }

    public function worksheet(Request $request,$visitId)
    {
        // $medicalScreeningData = MedicalScreening::where('visitId', $visitId)->first();

        $medicalScreeningData = ScreeningVisitor::select('medical_screenings.*','donors.first_name','donors.last_name','screening_visitors.visit_datetime','donors.donor_status as applicant','donors.donor_status')
                                ->join('medical_screenings','medical_screenings.visitId','screening_visitors.visitId')
                                ->join('donors','donors.id','screening_visitors.donor_id')
                                ->where('screening_visitors.visitId',$visitId)
                                ->first();
        // echo "<pre>";print_r($medicalScreeningData);die;
        return view('screening.components.worksheet', compact('medicalScreeningData','visitId'));
    }

    public function unitinventoryinfo(Request $request,$visitId)
    {
        // $medicalScreeningData = MedicalScreening::where('visitId', $visitId)->first();

        $medicalScreeningData = ScreeningVisitor::select('medical_screenings.*','donors.first_name','donors.last_name','screening_visitors.visit_datetime','donors.donor_status as applicant','donors.donor_status')
                                ->join('medical_screenings','medical_screenings.visitId','screening_visitors.visitId')
                                ->join('donors','donors.id','screening_visitors.donor_id')
                                ->where('screening_visitors.visitId',$visitId)
                                ->first();
        // echo "<pre>";print_r($medicalScreeningData);die;
        return view('screening.components.unitinventoryinfo', compact('medicalScreeningData','visitId'));
    }

    public function lab_result($visitId)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        // echo "<pre>";print_r($donorData->manifest_id);die;
        $labresults = ScreeningVisitor::select('screening_visitors.manifest_id as sv_manifest_id', 'manifest_results_sftp.*', 'issue.id as issue_id','donor_lab_result_log.deferral_id','donor_lab_result_log.schedule_activities_id')
                    ->join('manifest_results_sftp', 'manifest_results_sftp.manifest_id', '=', 'screening_visitors.manifest_id')
                    ->leftJoin('issue', function ($join) {
                        $join->on('issue.manifest_id', '=', 'screening_visitors.manifest_id')
                            ->whereRaw('manifest_results_sftp.test_type = issue.test_type');
                    })
                    ->leftJoin('donor_lab_result_log', 'donor_lab_result_log.manifests_id', '=', 'screening_visitors.manifest_id')
                    ->where('screening_visitors.visitId', $visitId)
                    ->whereNotNull('donor_lab_result_log.schedule_activities_id')
                    ->distinct() // Add DISTINCT keyword here
                    ->groupBy('manifest_results_sftp.id')
                    ->orderBy('manifest_results_sftp.id','desc')
                    ->get();

        // $issues = Issue::select('*')->get();
        // $deferrals = Deferrals::select('*')->get();
        // $scheduleActivities = ScheduleActivities::select('*')->get();

        $donor_test_parameter = Donortestparameter::select('*')->orderBy('id','desc')->get();

            // echo "<pre>"; print_r($labresults); die;
        return view('screening.labresult.list', compact('labresults','visitId','donorData','donor_test_parameter'));

    }

    public function manifestidcreate(Request $request)
    {
        // echo "<pre>";print_r($request->all());die;
        $visitorId = $request->input('visitorId');

        // Find the visitor record with the matching visitorId
        $visitor = ScreeningVisitor::where('visitId', $visitorId)->first();
        // echo "<pre>";print_r($visitor);die;
        if ($visitor) {
            $donorSampleMaster = DonorSampleMaster::where('visitId',$visitorId)->where('status','2')->get();
            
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

            }
        }
        return response()->json(['message' => 'Manifest updated successfully']);
    }

    public function visitorPerformTest($visitId,Request $request)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        $donortestparameters = Donortestparameter::all();
        // echo "<pre>";print_r($donortestparameters);die;
        return view('screening.labresult.addvisitorPerformTest',compact('donorData','visitId','donortestparameters'));
    }

    public function storevisitorPerformTest(Request $request)
    {
        $input = $request->all();
        // echo $request->input('expected_result');die;
        // echo "<pre>";print_r($input);die;
        $body_parameter = new Manifestresultssftp;
        $body_parameter->test_type = $request->input('test_type');
        $body_parameter->test_result = $request->input('test_result');
        $body_parameter->manifest_id = $request->input('manifest_id');
        $body_parameter->test_status = $request->input('expected_result');
        $body_parameter->save();

        $visitId = $request->input('visitId');
        $testType = $request->input('test_type');

        if ($request->input('expected_result') == 2) {
            // echo "if";

            $visitorData = ScreeningVisitor::select('visitId','donor_id')->where('visitId',$visitId)->first();

            $donormocktestissuetype = Donortestparameter::where('parameter_name',$testType)->first();

            $donor = Donor::find($visitorData->donor_id);

            if(!empty($donormocktestissuetype->deferral_type)){
                if($donormocktestissuetype->deferral_type == 1) {
                    $donor->update([
                        'deferral_permanent' => '1',
                        'deferral_temporary' => '0',
                    ]);

                    $deferral = new Deferrals();
                    $deferral->donor_id = $visitorData->donor_id;
                    $deferral->deferral_start = date("Y-m-d H:i:s");

                    $deferralDays = $donormocktestissuetype->temporary_deferral_duration;
                    $currentDateTime = new DateTime();
                    $deferralEndDateTime = $currentDateTime->modify('+9999 days');
                    $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                    $deferral->deferral_days = 99999;
                    $deferral->status = '0';
                    $deferral->save();
                } else {
                    $donor->update([
                        'deferral_permanent' => '0',
                        'deferral_temporary' => '1',
                    ]);

                    $deferral = new Deferrals();
                    $deferral->donor_id = $visitorData->donor_id;
                    $deferral->deferral_start = date("Y-m-d H:i:s");

                    $deferralDays = $donormocktestissuetype->temporary_deferral_duration;
                    $currentDateTime = new DateTime();
                    $deferralEndDateTime = $currentDateTime->modify('+' . $deferralDays . ' days');
                    $deferral->deferral_end = $deferralEndDateTime->format('Y-m-d H:i:s');

                    $deferral->deferral_days = $deferralDays;
                    $deferral->status = '0';
                    $deferral->save();
                }
            }

            $donormocktesttasklists = IssuecollectionException::select('*')
                                    ->where('id',$donormocktestissuetype->issue_type)
                                    ->first();

            // echo "<pre>";print_r($donormocktesttasklists);die;
            $taskIds = [];

            foreach ($donormocktesttasklists->getAttributes() as $key => $value) {
                if (strpos($key, 'task_id_') === 0 && !empty($value)) {
                    $taskIds[] = $value;
                }
            }
            foreach ($taskIds as $taskId) {
                $createIssue = new Issue;
                $createIssue->visitId = $visitId;
                $createIssue->manifest_id = $request->input('manifest_id');
                $createIssue->test_type = $request->input('test_type');
                $createIssue->note = "Donor Mock Test Result Fail";
                $createIssue->date = date('Y-m-d H:i:s');
                $createIssue->date = date("Y-m-d H:i:s");
                $createIssue->task_id = $taskId;
                $createIssue->save();

                $donorcollectionissuetasklog = new Donorcollectionissuetasklog();
                $donorcollectionissuetasklog->visit_id = $visitId;
                $donorcollectionissuetasklog->donor_id = $visitorData->donor_id;
                $donorcollectionissuetasklog->manifest_id = $request->input('manifest_id');
                $donorcollectionissuetasklog->issue_id = $createIssue->id;
                $donorcollectionissuetasklog->collection_issue_id = $donormocktestissuetype->issue_type;
                $donorcollectionissuetasklog->test_type = $request->input('test_type');
                $donorcollectionissuetasklog->task_id = $taskId;
                $donorcollectionissuetasklog->save();
            }
// die;

        }
        // die;
        return redirect()->route('screening.lab_result', ['visitId' => $visitId])->with('success', 'Donor Test Added Successfully');
    }

    public function downloadmanifestresultdonorfile($fileName)
    {
        // echo $fileName;die;
        $server = '24.199.105.30';
        $username = 'root';
        $password = 'BNlY1M$h63uJJsIg';
        $remoteFilePath = '/root/qualtex_test/result/' . $fileName;

        // Connect to the server via SFTP
        $sftp = new SFTP($server);
        if (!$sftp->login($username, $password)) {
            // Handle login failure
            return response()->json(['error' => 'Failed to connect to the server']);
        }

        // Check if the file exists
        if (!$sftp->file_exists($remoteFilePath)) {
            // Handle file not found
            return response()->json(['error' => 'File not found on the server']);
        }

        // Get the file content
        $fileContent = $sftp->get($remoteFilePath);

        // Set the headers for file download
        $headers = [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        // Return the file content as response
        return Response::make($fileContent, 200, $headers);
    }

    public function downloadmanifestdonorfile($fileName)
    {
        // echo $fileName;die;
        $server = '24.199.105.30';
        $username = 'root';
        $password = 'BNlY1M$h63uJJsIg';
        $remoteFilePath = '/root/qualtex_test/manifest/' . $fileName;

        // Connect to the server via SFTP
        $sftp = new SFTP($server);
        if (!$sftp->login($username, $password)) {
            // Handle login failure
            return response()->json(['error' => 'Failed to connect to the server']);
        }

        // Check if the file exists
        if (!$sftp->file_exists($remoteFilePath)) {
            // Handle file not found
            return response()->json(['error' => 'File not found on the server']);
        }

        // Get the file content
        $fileContent = $sftp->get($remoteFilePath);

        // Set the headers for file download
        $headers = [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        // Return the file content as response
        return Response::make($fileContent, 200, $headers);
    }

    public function viewissueresult($visitId,Request $request,$issueId)
    {
        $issue = Issue::select('*')->where('id',$issueId)->first();
        // echo "<pre>";print_r($issue);die;
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        return view('screening.labresult.viewissueresult',compact('donorData','visitId','issue'));
    }

    public function paymentstagelog($visitId,Request $request)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        $donorpaymentstagelogs = Donorpaymentstag::select()->where('visitId',$visitId)->get();
        return view('screening.paymentstage.paymentstagelog',compact('donorData','visitId','donorpaymentstagelogs'));
    }

    public function paymentstage($visitId,Request $request)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        return view('screening.paymentstage.paymentform',compact('donorData','visitId'));
    }

    public function paymentstagestore(Request $request)
    {
        $data = $request->all();
        // Validate the form data
        // $validatedData = $request->validate([
        //     'amount' => 'required|numeric',
        //     'note' => 'nullable|string',
        //     'visitId' => 'required', // Add validation rules as needed
        //     'manifest_id' => 'required',
        // ]);

        // Create a new Visitor instance
        $donorpaymentstag = new Donorpaymentstag();
        $donorpaymentstag->amount = $data['amount'];
        $donorpaymentstag->note = $data['note'];
        $donorpaymentstag->visitId = $data['visitId'];
        $donorpaymentstag->payment_date = date('Y-m-d');
        $donorpaymentstag->save();

        $visitId = $data['visitId'];

        $visit_datetime = date('Y-m-d h:i:s');

        $donorData = ScreeningVisitor::select('donors.id as donorid', 'donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$data['visitId'])
                    ->first();

        QueueStatus::where('visitId', $visitId)->update([
            'stage'             =>  QueueStatus::PAYMENT_STAGE,
            'status'            =>  QueueStatus::COMPLETED_PAYMENT_COLLECTION,
            'visit_datetime'    =>  $visit_datetime,
            'donor_id'          =>  $donorData['donorid'],
        ]);

        // QueueStatus::create([
        //     'stage'             =>  QueueStatus::PAYMENT_STAGE,
        //     'status'            =>  QueueStatus::COMPLETED_PAYMENT_COLLECTION,
        //     'visitId'           =>  $visitId,
        //     'visit_datetime'    =>  $visit_datetime,
        //     'donor_id'          =>  $donorData['donorid'],
        // ]);

        // Optionally, you can redirect the user after saving the data
        return redirect()->route('screening.paymentstagelog', ['visitId' => $visitId])->with('success', 'Donor Payment Added Successfully');
    }

    public function pandingtestresult($visitId,Request $request)
    {
        $donorData = ScreeningVisitor::select('donors.first_name','donors.last_name','screening_visitors.visit_datetime','screening_visitors.manifest_id')
                    ->join('donors','donors.id','screening_visitors.donor_id')
                    ->where('screening_visitors.visitId',$visitId)
                    ->first();
        // $pandingtests =
        // $pandingtests = ScreeningVisitor::select('screening_visitors.id AS visitor_id', 'screening_visitors.donor_id', 'screening_visitors.visitId', 'donor_test_parameter.parameter_name AS test_not_performed')
        //             ->leftJoin('manifest_results_sftp', 'screening_visitors.manifest_id', '=', 'manifest_results_sftp.manifest_id')
        //             ->leftJoin('donor_test_parameter', 'manifest_results_sftp.test_type', '=', 'donor_test_parameter.parameter_name')
        //             // ->whereNull('manifest_results_sftp.id')
        //             ->where('screening_visitors.visitId',$visitId)
        //             ->groupBy('donor_test_parameter.parameter_name')
        //             ->get()
        //             ->toArray();
        // DB::connection()->enableQueryLog();
        // $pendingTests = ScreeningVisitor::select('donor_test_parameter.parameter_name')
        //                 ->leftJoin('manifest_results_sftp', function($join) {
        //                     $join->on('screening_visitors.manifest_id', '=', 'manifest_results_sftp.manifest_id')
        //                          ->where('manifest_results_sftp.test_type', '=', 'donor_test_parameter.parameter_name');
        //                 })
        //                 ->leftJoin('donor_test_parameter', 'manifest_results_sftp.test_type', '=', 'donor_test_parameter.parameter_name')
        //                 ->whereNull('manifest_results_sftp.id')
        //                 ->where('screening_visitors.visitId', $visitId)
        //                 ->groupBy('donor_test_parameter.parameter_name')
        //                 ->get()
        //                 // ->pluck('parameter_name')
        //                 ->toArray();
        // dd(DB::getQueryLog());


        $visitorTests = ScreeningVisitor::select('manifest_results_sftp.test_type')
                        ->leftJoin('manifest_results_sftp','manifest_results_sftp.manifest_id','screening_visitors.manifest_id')
                        ->where('screening_visitors.visitId',$visitId)
                        ->get();
                        // ->toArray();

        $donor_test_parameter = Donortestparameter::select('*')->get();

        // echo "<pre>";print_r($visitorTests);die;
        return view('screening.labresult.pandingtestresult',compact('donorData','visitId','donor_test_parameter','visitorTests'));
    }

    public function scheduleAppointment() {
        return view('screening.appointment');
    }

    public function medicalScreeningNotes(Request $request) {
        try {
            $request->validate([
                'donor_id' => 'required|string',
                'visit_id' => 'required',
                'field' => 'required',
                'note' => 'required',
            ]);

            $record = MedicalScreeningNotes::where('donor_id', $request->donor_id)
                                ->where('visit_id', $request->visit_id)
                                ->where('field', $request->field)
                                ->first();

            if(empty($record)) {
                MedicalScreeningNotes::create([
                    'donor_id' => $request->donor_id,
                    'visit_id' => $request->visit_id,
                    'field' => $request->field,
                    'note1' => $request->note,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                MedicalScreeningNotes::where([
                    'donor_id' => $request->donor_id,
                    'field' => $request->field,
                    'visit_id' => $request->visit_id,
                ])->update([
                    'note2' => $request->note,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }

            if(!empty($record->note1) && !empty($record->note2)) {
                $isShow = false;
            } else {
                $isShow = true;
            }

            return response()->json(['isShow' => $isShow], 200);
        } catch(\Exception $e) {
            \Log::info($e->getMessage());
        }
    }

    public function onedaytemporarydeferralmedicalfail(Request $request) {
        $screening_visitor = ScreeningVisitor::with('donor')->where('visitId', $request->visitId)->first();
        $donorId = $screening_visitor->donor_id;

        $donor = Donor::find($donorId);
        $donor->update([
            'deferral_temporary' => '1',
            'donor_status' => 'Defer',
        ]);

        $visitorId = $request->visitId;
        $visitor = ScreeningVisitor::select('*')->where('visitId',$visitorId)->first();
        $visitor->update([
            'visitor_active_status' => '1',
        ]);

        return response()->json(['message' => 'Deferral applied successfully']);
    }

    public function removeCollectionScreening(Request $request){
        $id = $request->id;
        $collectioneventid = $request->collectioneventid;
        if(!empty($id)){
            collectionScreeningForm::where('id', $id)->delete();
            collectionExceptionEvent::where('id', $collectioneventid)->delete();
        }
    }

    public function downloadCodePdf(){

        $ucnsList = ['SHB11903N', 'SHB11903V', 'SHB11903A', 'SHB11903S'];
        foreach($ucnsList as $ucns){
            $barcodeSVG = DNS1D::getBarcodeSVG($ucns, 'C128', 1.43, 100);
            $base64Barcode = 'data:image/svg+xml;base64,' . base64_encode($barcodeSVG);
            $barcodes[] = [
                'barcode' => $base64Barcode,
                'style' => ''
            ];
        }
        if(!empty($barcodes)){
            // Load the view and pass the generated HTML
            $pdf = Pdf::loadView('donor.components.barcodes', compact('barcodes'));
                
            // Return the generated PDF
            return $pdf->stream('compobarcode_list.pdf');

            //return $pdf->download('barcode_list.pdf');
        }
        else{
            return back()->with('message', 'No ucn\'s found');
        }
    }

    public function addCollections(Request $request){
        $val = $request->ucn_val;
        $visit_id = $request->visit_id;

        $data = json_encode(['added_at' => Carbon::now()->format('Y-m-d H:i:s'), 'added_by' => Auth::user()->id]);
        if($val == 'SHB11903A'){
            PhlebotomyScreening::where('visitId', $visit_id)->update(['aty' => $data]);
        }
        
        if($val == 'SHB11903S'){
            PhlebotomyScreening::where('visitId', $visit_id)->update(['spe' => $data]);
        }
        
        if($val == 'SHB11903V'){
            PhlebotomyScreening::where('visitId', $visit_id)->update(['vmt' => $data]);
        }
        
        if($val == 'SHB11903N'){
            PhlebotomyScreening::where('visitId', $visit_id)->update(['nat' => $data]);
        }

        $returnData = PhlebotomyScreening::where('visitId', $visit_id)->first();

        $html = '<div class="row">';
        if(!empty($returnData->aty)){
            $html .= '<div class="col mb-4">'.DNS1D::getBarcodeSVG('SHB11903A', 'C128', 1.43, 100).'</div>';
        }
        
        if(!empty($returnData->spe)){
            $html .= '<div class="col mb-4">'.DNS1D::getBarcodeSVG('SHB11903S', 'C128', 1.43, 100).'</div>';
        }
        
        if(!empty($returnData->vmt)){
            $html .= '<div class="col mb-4">'.DNS1D::getBarcodeSVG('SHB11903V', 'C128', 1.43, 100).'</div>';
        }
        
        if(!empty($returnData->nat)){
            $html .= '<div class="col mb-4">'.DNS1D::getBarcodeSVG('SHB11903N', 'C128', 1.43, 100).'</div>';
        }
        $html .= '</div>';

        $returnData = PhlebotomyScreening::where('visitId', $visit_id)->first();

        $samplesarr = [];
        if(empty($returnData->aty) && $returnData->aty == '0'){
            $samplesarr[] = 'SHB11903A';
        }

        if(empty($returnData->spe) && $returnData->spe == '0'){
            $samplesarr[] = 'SHB11903S';
        }

        if(empty($returnData->vmt) && $returnData->vmt == '0'){
            $samplesarr[] = 'SHB11903V';
        }

        if(empty($returnData->nat) && $returnData->nat == '0'){
            $samplesarr[] = 'SHB11903N';
        }

        return response()->json(['statusCode' => 200, 'html' => $html, 'remaining' => implode(', ', $samplesarr)]);
    }
}