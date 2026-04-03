<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Requests\CreateEquipmentRequest;
use App\Http\Requests\CreateScheduleActivitiesRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Http\Requests\UpdateScheduleActivityRequest;
use App\Models\Equipment;
use App\Models\ScheduleActivities;
use App\Models\ScheduleActivitiesLog;
use App\Models\QualtextSentFiles;
use App\Models\Issue;
use App\Models\EquipmentIssueTaskLogs;
use App\Models\EquipmentIssueTaskMappingLogs;
use App\Models\IssuecollectionException;
use App\Repositories\EquipmentRepository;
use App\Repositories\ScheduleActivitiesRepository;
use Flash; 
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Http\Request;
use App\SftpConnector;
use App\Repositories\ConsumableItemsRespository;
use vendor\autoload;
use App\Models\ConsumableItems;
use App\Models\EquipmentType;
use App\Models\FieldsList;
use App\Models\Manifest;
use phpseclib3\Net\SFTP;
use App\Models\SftpFileData;
use phpseclib3\Crypt\PublicKeyLoader;
use DateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use App\Models\Tasks;
use App\Models\Donorcollectionissuetasklog;

class EquipmentController extends AppBaseController {
    /** @var EquipmentRepository */
    private $equipmentRepository;
    private $consumableItemsRepo;

    /** @var ScheduleActivitiesRepository */
    private $scheduleActivitiesRepo;

    public function __construct(EquipmentRepository $equipmentRepo, ScheduleActivitiesRepository $scheduleActivitiesRepo,ConsumableItemsRespository $consumableItemsRepo) {
        $this->equipmentRepository = $equipmentRepo;
        $this->scheduleActivitiesRepo = $scheduleActivitiesRepo;
        $this->consumableItemsRepo = $consumableItemsRepo;
    }

    function updateEquipmentLogs(Request $request) {
        $request->validate([
            'field' => 'required|string',
            'value' => 'required',
        ]);

        $field = $request->input('field');
        $value = $request->input('value');
        $equipmentId = $request->input('equipmentId');
        $equipment = Equipment::find($equipmentId); 

        // if(empty($equipment)) {
        //     $equipment = Equipment::create([
        //         $field => $value
        //     ]);
        // }

        if ($equipment) {
            $equipment->$field = $value;
            $metadata = $equipment->metadata ? json_decode($equipment->metadata, true) : [];

            $metadata[$field] = [
                'updated_by' => Auth::user()->id,
                'updated_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $equipment->metadata = json_encode($metadata);
            $equipment->save();
            return response()->json(['message' => ucfirst($field) . ' updated successfully', 'value' => $value]);
        } else {
            $equipment = Equipment::create([
                $field => $value
            ]);
            return response()->json(['url' => route('equipments.edit', $equipment->id)], 200);
        }
    }

    function getEquipment(Request $request) {
        $id = $request->id;
        $data = Equipment::find($id);
        $response = [];

        if(empty($data)) {
            $response['statusCode'] = '204';
        } else {
            $type = EquipmentType::where('name', $data->type)
                        ->latest()
                        ->first();

            $ids = explode(',', $type->schedule_activities_ids);
            $activity = ScheduleActivities::whereIn('id', $ids)->get();

            $response['statusCode'] = '200';
            $response['data'] = $data;
            $response['activity'] = $activity;
        }

        return response()->json($response, 200);
    }

    function deleteImage($path) {
        if (File::exists($path)) {
            File::delete($path);
            return true;
        } else {
            return false;
        }
    } 

    public function deleteImages(Request $request) {
        $column = $request->column_id;
        $editID = $request->editID;
        $data = Equipment::find($editID);
        
        $path = public_path('equipment/' . $data[$column]);
        $response = array();
        $isDelete = $this->deleteImage($path);

        // Check if the file exists
        if ($isDelete == true) {
            $dataArray = [
                $column => null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->equipmentRepository->update($dataArray, $editID);
            
            $response['status'] = 'success';
            $response['message'] = "Image $data[$column] deleted successfully.";
        } else {
            $response['status'] = 'error';
            $response['message'] = "Image $data[$column] not found.";
        }
        return response()->json($response);
    }

    public function index() {
        return view('equipments.index');
    }

    public function create() {
        $status = $this->equipmentRepository->getStatus();
        $users = $this->equipmentRepository->getUsers();
        // $stationTypes = $this->equipmentRepository->getStationType();
        $stationTypes = FieldsList::select('*')->where('type','equipment_station_type')->get();
        $equipments = Equipment::where('status','active')->where('equipment_id', '')->latest()->get();
        $type = EquipmentType::where('is_active','1')->latest()->get();
        // echo "<pre>";print_r($stationTypes);die;
        $scheduleActivitiesStatuses = $this->equipmentRepository->getscheduleActivityStatuses();

        return view('equipments.create', compact('status', 'users', 'stationTypes','scheduleActivitiesStatuses', 'equipments', 'type'));
    }

    public function store(CreateEquipmentRequest $request) {
        $validatedData = $request->validate([
            'series_number' => 'required|max:255',
            'model_number' => 'required|max:255',
        ]);
        $input = $request->all();
        // $equipment = Equipment::create($input);

        $equipment = $this->equipmentRepository->store($input);
        Flash::success(__('messages.flash.equipment_create'));
        return redirect(route('equipments.index', $equipment->id));
    }

    public function show(Equipment $equipment) {
        $equipment = Equipment::findOrFail($equipment['id']);
        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment) {
        $status = $this->equipmentRepository->getStatus();
        $users = $this->equipmentRepository->getUsers();
        $equipments = Equipment::where('status','active')->where('equipment_id', '')->latest()->get();
        // $stationTypes = $this->equipmentRepository->getStationType();
        $stationTypes = FieldsList::select('*')->where('type','equipment_station_type')->get();
        $scheduleActivitiesStatuses = $this->equipmentRepository->getscheduleActivityStatuses();
        $type = EquipmentType::where('is_active','1')->latest()->get();

        return view('equipments.edit', compact('equipment', 'status', 'users', 'scheduleActivitiesStatuses', 'equipments', 'type', 'stationTypes'));
    }

    /**
     * Update the specified Equipment in storage.
     *
     * @param  UpdateEquipmentRequest  $request
     * @param  Equipment  $equipment
     * @return Application|RedirectResponse|Redirector
     */
    public function update(UpdateEquipmentRequest $request, Equipment $equipment)
    {
        $this->equipmentRepository->update($request->all(), $equipment->id);
        Flash::success(__('messages.flash.equipment_update'));
        return redirect(route('equipments.index'));
    }

    /**
     * Remove the specified Equipment from storage.
     *
     * @param  Equipment  $equipment
     * @return JsonResponse
     */
    public function destroy(Equipment $equipment) {
        $equipment->delete();
        return $this->sendSuccess(__('messages.flash.equipment_delete'));
    }


    public function additionalEquip(Request $request) {
        $equipmentIds = json_decode($request->input('equipment_ids'));
        $additionalEquip = Equipment::whereIn('id', $equipmentIds)
            ->select('id', 'name')
            ->get();
        return response()->json([
            'success' => true,
            'data' => [
                'additional_equip' => $additionalEquip,
            ],
        ]);
    }
    
    public function scheduleActivity(Request $request)
    {        
        // $scheduleActicities = ScheduleActivities::with('forms')
        //                     ->select('*', 'tasks.name as taskName', 'e.name AS equipmentName')
        //                     ->leftjoin('tasks','tasks.id','schedule_activities.task_id')
        //                     ->find($request->schedule_activity_id);

        $scheduleActicities = DB::select("select DISTINCT sa.*, e.name AS equipmentName, t.name as taskName, f.form_name as form_name from schedule_activities sa left join equipment_type et on sa.id IN (et.schedule_activities_ids) left join equipments e on e.type = et.name left join forms as f on f.id = sa.form_id left join tasks t on t.id = sa.task_id where sa.id = '".$request->schedule_activity_id."' order by sa.id desc");

        $scheduleActicitiesLog = ScheduleActivitiesLog::select('schedule_activities_log.activity_type', 'schedule_activities_log.created_by','schedule_activities_log.notes','schedule_activities_log.created_at','schedule_activities_log.activity_status_popup','schedule_activities_log.value_range','schedule_activities_log.value_range','schedule_activities.activity_status','consumable_items.id as consumable_items_id','consumable_items.fields as consumable_items_name','schedule_activities_log.pastDate')
                                ->leftjoin('schedule_activities','schedule_activities.id','schedule_activities_log.schedule_activities_id')
                                ->leftjoin('consumable_items', 'consumable_items.id', 'schedule_activities_log.consumable_items')
                                ->where('schedule_activities_log.schedule_activities_id',$request['schedule_activity_id'])
                                ->orderBy('schedule_activities_log.id', 'DESC')
                                ->get();

        $consumableItems =ConsumableItems::select('*')->get();
        $consumableItemsMapping = $this->consumableItemsRepo->getPhlebotomyfields();

        $combinedData = [
            'schedule_activities' => $scheduleActicities[0],
            'schedule_activities_log' => $scheduleActicitiesLog,
            'consumableItems' => $consumableItems,
            'consumableItemsMapping' => $consumableItemsMapping,
        ];
        return $this->sendResponse($combinedData, __('messages.flash.schedule_activity_details'));
    }

    // private function getNextFileSuffix($remotePath, $fileNamePrefix, $suffixPrefix)
    // {
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
    //     $sftp = new SFTP('sftp.biobridgeglobal.org');

    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     // Get a list of files in the specified remote directory with the given prefix
    //     $files = $sftp->nlist($remotePath, true);
    //     $matchingFiles = preg_grep('/^' . preg_quote($fileNamePrefix, '/') . '.*$/', $files);

    //     echo  "<pre>";print_r($matchingFiles);

    //     // Extract the existing suffixes
    //     $existingSuffixes = [];
    //     foreach ($matchingFiles as $file) {
    //         $matches = [];
    //         if (preg_match('/' . preg_quote($fileNamePrefix, '/') . '(.+)$/', $file, $matches)) {
    //             $existingSuffixes[] = $matches[1];
    //         }
    //     }
    //     echo  "<pre>";print_r($existingSuffixes);
    //     echo  "<pre>";print_r($matches);
    //     // die;

    //     // Determine the next available suffix
    //     $suffixCounter = 2;
    //     while (in_array($suffixPrefix . sprintf('%02d', $suffixCounter), $existingSuffixes)) {
    //         $suffixCounter++;
    //     }
    //     echo  "<pre>";print_r($suffixCounter);die;
    //     return $suffixPrefix . sprintf('%02d', $suffixCounter);
    // }

    private function getNextFileSuffix($remotePath, $fileNamePrefix, $suffixPrefix)
    {
        $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
        $sftp = new SFTP('sftp.biobridgeglobal.org');

        if (!$sftp->login('tsluser', $key)) {
            throw new \Exception('Login failed');
        }

        // Get a list of files in the specified remote directory with the given prefix
        $files = $sftp->nlist($remotePath, true);
        $matchingFiles = preg_grep('/^' . preg_quote($fileNamePrefix, '/') . '.*$/', $files);

        // echo  "<pre>";print_r($matchingFiles);

        // Extract the existing suffixes
        $existingSuffixes = [];
        foreach ($matchingFiles as $file) {
            $matches = [];
            if (preg_match('/' . preg_quote($fileNamePrefix, '/') . '_t(\d+)\.txt$/', $file, $matches)) {
                $existingSuffixes[] = $matches[1];
            }
        }
        // echo  "<pre>";print_r($existingSuffixes);

        // Determine the next available suffix
        $suffixCounter = empty($existingSuffixes) ? 1 : max($existingSuffixes) + 1;
        // echo  "<pre>";print_r($suffixCounter);
        return $suffixPrefix . sprintf('%02d', $suffixCounter);
    }


    private function uploadFileToSFTP($fileName, $fileContent)
    {
        // Configure SFTP connection
        $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
        $sftp = new SFTP('sftp.biobridgeglobal.org');

        if (!$sftp->login('tsluser', $key)) {
            throw new \Exception('Login failed');
        }

        // Specify the remote path on the SFTP server
        $remotePath = 'Production/' . $fileName;

        // Save the file content to a temporary file on the local server
        $localTempFile = tempnam(sys_get_temp_dir(), 'readytoship_');
        file_put_contents($localTempFile, $fileContent);

        // Upload the local file to the SFTP server
        if ($sftp->put($remotePath, $localTempFile, SFTP::SOURCE_LOCAL_FILE)) {
            // File uploaded successfully
            unlink($localTempFile); // Delete the temporary local file
        } else {
            throw new \Exception('Failed to upload file to SFTP');
        }
    }

    public function samplesubmissionformate(Request $request)
    {
        return view('samplesubmissionformate.samplesubmissionformate');
    }

    public function updatesamplesubmissionformate(Request $request)
    {
        // Generate file content
        $fileContent = $this->generateFileContent();

        // Generate file name
        $fileNamePrefix = 'SHB';
        $fileNameDatePart = Carbon::now()->format('YmdHis');
        $fileName = $fileNamePrefix . '_' . $fileNameDatePart . '.txt';

        // Upload file to SFTP server
        $this->uploadFileToSFTP($fileName, $fileContent);

        // You can save the file details or perform other actions as needed

        return redirect()->route('equipment.samplesubmissionformate')->with('success', 'File uploaded successfully');
    }

    private function generateFileContent()
    {
        // Modify this function to generate your desired file content
        $fileContent = "SHB000000001,20240203,ALBUM,AL1,AL2,BETA,GAMMA,HIV,HBS,HCV,ABO,CHAG,RPR,HBC,HCV\n";
        $fileContent .= "SHB000000002,20240204,ALBUM,AL1,AL2,BETA,GAMMA,HIV,HBS,HCV,ABO,CHAG,RPR,HBC,HCV\n";
        $fileContent .= "SHB000000003,20240204,ALBUM,AL1,AL2,BETA,GAMMA,HIV,HBS,HCV,ABO,CHAG,RPR,HBC,HCV\n";
        $fileContent .= "SHB000000004,20240203,ALBUM,AL1,AL2,BETA,GAMMA,HIV,HBS,HCV,ABO,CHAG,RPR,HBC,HCV\n";

        return $fileContent;
    }


    // public function updateStatus(Request $request)
    // {        
    //     $data = $request->all();

    //     if ($data) {
    //         $manifestData = Manifest::find($request->manifest_id);

    //         if ($manifestData) {
    //             // Update the note type data
    //             $manifestData->update([
    //                 'status' => '2',
    //                 // Add other fields as needed
    //             ]);

    //             // Generate the file name
    //             $fileNamePrefix = 'SHB_99';
    //             $fileNameDatePart = Carbon::now()->format('ymd');
    //             $fileNameSuffix = $this->getNextFileSuffix('Production/', $fileNamePrefix . $fileNameDatePart, '_t');
    //             $fileName = $fileNamePrefix . $fileNameDatePart . $fileNameSuffix . '.txt';
    //             $fileContent = '999,001l6Syl9s,ALBUM,HBC,HCV 
    //         999,001l6Syl9s,,HBC,HCV,ALP1
    //         999,001l6Syl9s,,HBC,HCV,ALP2
    //         999,001l6Syl9s,BETA,HBC,HCV 
    //         999,001l6Syl9s,GAMMA,HBC,HCV ';


    //             $this->uploadFileToSFTP($fileName, $fileContent);
    //             // echo $date = date('Y-m-d');
    //             $srNoFile = '0';
    //             $qualtextSentFiles = QualtextSentFiles::select('*')->where('created_date',$date)->orderby('sr_file_number','desc')->first();
    //             if (isset($qualtextSentFiles)) {
    //                 $srNoFile = $qualtextSentFiles->sr_file_number;
    //             }
    //             // echo "<pre>";print_r($qualtextSentFiles);

    //             $qualtextSentFilesData = new QualtextSentFiles();
    //             $qualtextSentFilesData->file_name = $fileName;
    //             $qualtextSentFilesData->sr_file_number = $srNoFile + 1;
    //             $qualtextSentFilesData->created_date = $date;
    //             $qualtextSentFilesData->save();

    //             // die;

    //             return response()->json(['success' => true, 'message' => 'Updating Manifest data'], 500);   
    //         } else{

    //             // $formattedPastDate = date('Y-m-d', strtotime($data['pastDate']));

    //             $input = [
    //                 'status' => '1',
    //                 'activity_status' => $data['activity_status_popup'],
    //                 'value_range' => $data['value_range'],
    //                 'notes' => $data['notes'],
    //                 'last_completed' => now()->format('Y-m-d H:m:s') . ', ' . Auth()->user()->first_name . ' ' . Auth()->user()->last_name,
    //             ];
    //             $response = $this->scheduleActivitiesRepo->update($input, $data['schedule_activity_id']);
    //             // echo "<pre>";
    //             // print_r($response);
    //             // die;

    //             //for by lot option only
    //             if($data['activities_result_type']==="2" && !empty($data['activities_result_type']))
    //             {
    //                 $value_range_get = ConsumableItems::select('min_value', 'max_value')
    //                             ->where('id', $data['consumable_item_id'])
    //                             ->first();

    //                 $min_value = $value_range_get->min_value;
    //                 $max_value = $value_range_get->max_value;
    //             }else{
    //                 $value_range_get = ScheduleActivities::select('min_value', 'max_value')
    //                             ->where('id', $data['schedule_activity_id'])
    //                             ->first();

    //                 $min_value = $value_range_get->min_value;
    //                 $max_value = $value_range_get->max_value;    
    //             }
                
    //             $scheduleTime = new DateTime($data['schedule_time']);

    //             // Format the DateTime object as a string
    //             $formattedScheduleTime = $scheduleTime->format('Y-m-d H:i:s');

    //             $activity_log = new ScheduleActivitiesLog();
    //             $activity_log->schedule_activities_id = $data['schedule_activity_id'];
    //             $activity_log->activity_type = '3';
    //             $activity_log->notes = $data['notes'];
    //             $activity_log->pastDate = $formattedScheduleTime; // Use the schedule_time directly
    //             $activity_log->consumable_items = $data['consumable_items'];

    //             if ($data['value_range'] !== "") {
    //                 // Check if the value_range is within the specified range
    //                 if ($data['value_range'] < $min_value || $data['value_range'] > $max_value) {
    //                     $activity_log->activity_status_popup = '0'; // Set activity_status_popup to '0' for Fail
    //                 } else {
    //                     $activity_log->activity_status_popup = '1'; // Set activity_status_popup to '1' for Pass
    //                 }
    //             }

    //             if ($data['activity_status_popup'] !== "") {
    //                 $activity_log->activity_status_popup = $data['activity_status_popup'];
    //             }

    //             $activity_log->value_range = $data['value_range'];
    //             $activity_log->save();

    //             // die;
    //             if($data['activity_status_popup'] == 0){
    //                 $activity_log = new Issue();
    //                 $activity_log->equipment_id = $data['equipment_id'];
    //                 $activity_log->schedule_activities_id = $data['schedule_activity_id'];
    //                 $activity_log->date =  date("Y-m-d");
    //                 // $activity_log->activity_status_popup = $data['activity_status_popup'];
    //                 $activity_log->note = 'Out of service';
    //                 $activity_log->save();

    //                 $equipment = Equipment::find($data['equipment_id']);
    //                 // echo "<pre>";print_r($equipment);die;
    //                 if ($equipment) {
    //                     // Update the 'status' field and save the changes
    //                     $equipment->status = 'deactive';
    //                     $equipment->save();

    //                 } 
    //             }
    //             else{
    //                 $equipment = Equipment::find($data['equipment_id']);
    //                 // echo "<pre>";print_r($equipment);die;
    //                 if ($equipment) {
    //                     // Update the 'status' field and save the changes
    //                     $equipment->status = 'active';
    //                     $equipment->save();

    //                 }
    //             }
    //             return $this->sendResponse($response, __('messages.flash.schedule_activity_status'));
    //         }
    //     }
    // }

    public function updateStatus(Request $request) {
        $data = $request->all();
        // echo "<pre>";print_r($data);
        // die;
        if($data) {
            $manifestData = Manifest::find($request->manifest_id);
            if ($manifestData) {
                $manifestData->update([
                    'status' => '2',
                ]);
                $date = date('Y-m-d');
                $srNoFile = '1';
                $qualtextSentFiles = QualtextSentFiles::select('*')->where('created_date',$date)->orderby('sr_file_number','desc')->first();
                if (isset($qualtextSentFiles)) {
                    $srNoFile = $qualtextSentFiles->sr_file_number;
                    ++$srNoFile;
                }

                $fileNamePrefix = 'SHB_99';
                $fileNameDatePart = Carbon::now()->format('ymd');
                $fileName = $fileNamePrefix . $fileNameDatePart .'_t'.$srNoFile;
                $fileContent = '999,001l6Syl9s,ALBUM,HBC,HCV 
                                999,001l6Syl9s,,HBC,HCV,ALP1
                                999,001l6Syl9s,,HBC,HCV,ALP2
                                999,001l6Syl9s,BETA,HBC,HCV 
                                999,001l6Syl9s,GAMMA,HBC,HCV ';

                $this->uploadFileToSFTP($fileName, $fileContent);
                
                // echo "<pre>";print_r($qualtextSentFiles);

                $qualtextSentFilesData = new QualtextSentFiles();
                $qualtextSentFilesData->file_name = $fileName;
                if (isset($qualtextSentFiles)) {
                    $qualtextSentFilesData->sr_file_number = $qualtextSentFiles->sr_file_number + 1;
                }
                else{
                    $qualtextSentFilesData->sr_file_number = $srNoFile;
                }
                $qualtextSentFilesData->created_date = $date;
                $qualtextSentFilesData->save();

                // die;
                return response()->json(['success' => true, 'message' => 'Updating Manifest data'], 500);   
            } else{
                // $formattedPastDate = date('Y-m-d', strtotime($data['pastDate']));
                $input = [
                    'status' => '1',
                    'activity_status' => $data['activity_status_popup'],
                    'value_range' => $data['value_range'],
                    'notes' => $data['notes'],
                    'last_completed' => now()->format('Y-m-d H:m:s') . ', ' . Auth()->user()->first_name . ' ' . Auth()->user()->last_name,
                ];
                $response = $this->scheduleActivitiesRepo->update($input, $data['schedule_activity_id']);
                // echo "<pre>";
                // print_r($response);
                // die;

                //for by lot option only
                if($data['activities_result_type']==="2" && !empty($data['activities_result_type']))
                {
                    $value_range_get = ConsumableItems::select('min_value', 'max_value')
                                ->where('id', $data['consumable_item_id'])
                                ->first();

                    $min_value = $value_range_get->min_value;
                    $max_value = $value_range_get->max_value;
                }else{
                    $value_range_get = ScheduleActivities::select('min_value', 'max_value')
                                ->where('id', $data['schedule_activity_id'])
                                ->first();

                    $min_value = $value_range_get->min_value;
                    $max_value = $value_range_get->max_value;    
                }

                if(!empty($data['consumable_item_id'])) {
                    $value_range_get1 = ConsumableItems::where('id', $data['consumable_item_id'])->first();
                    $min_value1 = $value_range_get1->min_value;
                    $max_value1 = $value_range_get1->max_value;

                    if ($data['value_range'] !== "") { 
                        $failNumber = ($value_range_get1->equipment_fail_number ?? '0') + 1;
    
                        if ($data['value_range'] < $min_value1 || $data['value_range'] > $max_value1) {
                            // return response()->json(['outside_range' => true]);
                            // return response()->json(['outside_range' => true, 'proceed' => false]);
                            if($value_range_get1->fields == 'hematacheck_(a)_lot_number' || $value_range_get1->fields == 'hematacheck_(n)_lot_number' || $value_range_get1->fields == 'hematacheck_(h)_lot_number') {
                                $value_range_get1->update([
                                    'equipment_fail_number' => $failNumber,
                                    'sublot_open' => '0',
                                    'in_use' => '0',
                                ]);
                            } else {
                                if($failNumber == 1) {
                                    $value_range_get1->update([
                                        'sublot_open' => '0',
                                        'equipment_fail_number' => $failNumber
                                    ]);
                                 } else if($failNumber >= 2) {
                                    $value_range_get1->update([
                                        'equipment_fail_number' => $failNumber,
                                        'sublot_open' => '0',
                                        'in_use' => '0',
                                    ]);
                                    
                                    $activity_log = new Issue();
                                    $activity_log->equipment_id = $data['equipment_id'];
                                    $activity_log->schedule_activities_id = $data['schedule_activity_id'];
                                    $activity_log->date =  date("Y-m-d");
                                    // $activity_log->activity_status_popup = $data['activity_status_popup'];
                                    $activity_log->note = 'Equipment Failure';
                                    $activity_log->save();
                                } else {
                                    $value_range_get1->update([
                                        'equipment_fail_number' => $failNumber,
                                        'sublot_open' => '0',
                                    ]);
                                }
                            }
    
                            $equipment = Equipment::find($data['equipment_id']);
                            $failNo = ($equipment->fail_number ?? '0') + 1;
    
                            if($failNo >= 3) {
                                $equipment->update([
                                    'fail_number' => $failNo,
                                    'status' => 'deactive',
                                ]);
    
                                $isExist = EquipmentIssueTaskLogs::where('equipment_id', $data['equipment_id'])->first();
    
                                if(empty($isExist)) {
                                    $taskLog = EquipmentIssueTaskLogs::create([
                                        'equipment_id' => $data['equipment_id'],
                                        'collection_issue_id' => 56,
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ]);
                                    $issues = IssuecollectionException::find(56);
    
                                    for($i = 1; $i <= 20; $i++) {
                                        $property = "task_id_$i";
                                        $tasks = Tasks::find($issues->$property);
    
                                        if(!empty($tasks)) {
                                            $newRecord = EquipmentIssueTaskMappingLogs::create([
                                                'equipment_id' => $data['equipment_id'],
                                                'equipment_issue_task_logs_id' => $taskLog->id,
                                                'tasks_id' => $tasks->id,
                                                'forms_id' => $tasks->form_id,
                                                'form_submission_id' => '0',
                                                'created_at' => date('Y-m-d H:i:s'),
                                            ]);

                                            if ($newRecord) {
                                                $donorCollectionIssueTaskLog = new Donorcollectionissuetasklog();
                                                $donorCollectionIssueTaskLog->equipment_issue_task_mapping_logs_id = $newRecord->id;
                                                $donorCollectionIssueTaskLog->save();
                                            }
                                        }
                                    }
                                }
                            } else {
                                $equipment->update([
                                    'fail_number' => $failNo,
                                ]);
                            }
                        }
                    }
                }
                
                $scheduleTime = new DateTime($data['schedule_time']);
                $formattedScheduleTime = $scheduleTime->format('Y-m-d H:i:s');

                $activity_log = new ScheduleActivitiesLog();
                $activity_log->schedule_activities_id = $data['schedule_activity_id'];
                $activity_log->activity_type = '3';
                $activity_log->notes = $data['notes'];
                $activity_log->pastDate = $formattedScheduleTime; // Use the schedule_time directly
                $activity_log->consumable_items = $data['consumable_items'];
                $activity_log->created_by = Auth::user()->first_name . ' ' . Auth::user()->last_name;

                if ($data['value_range'] !== "") {
                    if ($data['value_range'] < $min_value || $data['value_range'] > $max_value) {
                        $activity_log->activity_status_popup = '0'; // Set activity_status_popup to '0' for Fail
                    } else {
                        $activity_log->activity_status_popup = '1'; // Set activity_status_popup to '1' for Pass
                    }
                }

                if ($data['activity_status_popup'] !== "") {
                    $activity_log->activity_status_popup = $data['activity_status_popup'];
                }

                $activity_log->value_range = $data['value_range'];
                $activity_log->save();

                if($data['activity_status_popup'] == 0){
                    $activity_log = new Issue();
                    $activity_log->equipment_id = $data['equipment_id'];
                    $activity_log->schedule_activities_id = $data['schedule_activity_id'];
                    $activity_log->date =  date("Y-m-d");
                    // $activity_log->activity_status_popup = $data['activity_status_popup'];
                    $activity_log->note = 'Out of service';
                    $activity_log->save();

                    $equipment = Equipment::find($data['equipment_id']);
                    // echo "<pre>";print_r($equipment);die;
                    if ($equipment) {
                        $equipment->status = 'deactive';
                        $equipment->save();
                    } 
                } else {
                    $equipment = Equipment::find($data['equipment_id']);
                    // echo "<pre>";print_r($equipment);die;
                    if ($equipment) {
                        // Update the 'status' field and save the changes
                        $equipment->status = 'active';
                        $equipment->save();

                    }
                }
                return $this->sendResponse($response, __('messages.flash.schedule_activity_status'));
            }

        }
            // die;
            
    }

    // private function uploadFileToSFTP($fileName, $fileContent)
    // {
    //     // Configure SFTP connection
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
    //     $sftp = new SFTP('sftp.biobridgeglobal.org');

    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     // Specify the remote path on the SFTP server
    //     $remotePath = 'Production/' . $fileName;

    //     // Save the file content to a temporary file on the local server
    //     $localTempFile = tempnam(sys_get_temp_dir(), 'readytoship_');
    //     file_put_contents($localTempFile, $fileContent);

    //     // Upload the local file to the SFTP server
    //     if ($sftp->put($remotePath, $localTempFile, SFTP::SOURCE_LOCAL_FILE)) {
    //         // File uploaded successfully
    //         unlink($localTempFile); // Delete the temporary local file
    //     } else {
    //         throw new \Exception('Failed to upload file to SFTP');
    //     }
    // }






    // public function updateStatus(Request $request)
    // {
    //     $data = $request->all();

    //     if ($data) {
    //         $manifestData = Manifest::find($request->manifest_id);

    //         if ($manifestData) {
    //             // Update the note type data
    //             $manifestData->update([
    //                 'status' => '2',
    //                 // Add other fields as needed
    //             ]);

    //             // Generate the file name
    //             $fileNamePrefix = 'SHB_99';
    //             $fileNameDatePart = Carbon::now()->format('ymd');
    //             $fileNameSuffix = $this->getNextFileSuffix('Production/', $fileNamePrefix . $fileNameDatePart, '_t');
    //             $fileName = $fileNamePrefix . $fileNameDatePart . $fileNameSuffix;

    //             // Set the static file content
    //             $fileContent = "This is a test file for Ready to Ship.\n";

    //             // Create and upload the file to SFTP
    //             $this->uploadFileToSFTP($fileName, $fileContent);

    //             return response()->json(['success' => true, 'message' => 'Updating Manifest data and uploading file to SFTP'], 500);
    //         }
    //     }
    // }

    // private function getNextFileSuffix($remotePath, $fileNamePrefix, $suffixPrefix)
    // {
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
    //     $sftp = new SFTP('sftp.biobridgeglobal.org');

    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     // Get a list of files in the specified remote directory with the given prefix
    //     $files = $sftp->nlist($remotePath, true);
    //     $matchingFiles = preg_grep('/^' . preg_quote($fileNamePrefix, '/') . '.*$/', $files);

    //     // Extract the existing suffixes
    //     $existingSuffixes = [];
    //     foreach ($matchingFiles as $file) {
    //         $matches = [];
    //         if (preg_match('/' . preg_quote($fileNamePrefix, '/') . '(.+)$/', $file, $matches)) {
    //             $existingSuffixes[] = $matches[1];
    //         }
    //     }

    //     // Determine the next available suffix
    //     $suffixCounter = 1;
    //     while (in_array($suffixPrefix . sprintf('%02d', $suffixCounter), $existingSuffixes)) {
    //         $suffixCounter++;
    //     }

    //     return $suffixPrefix . sprintf('%02d', $suffixCounter);
    // }

    // private function uploadFileToSFTP($fileName, $fileContent)
    // {
    //     // Configure SFTP connection
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
    //     $sftp = new SFTP('sftp.biobridgeglobal.org');

    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     // Specify the remote path on the SFTP server
    //     $remotePath = 'Production/' . $fileName . '.txt'; // Add the file extension if needed

    //     // Save the file content to a temporary file on the local server
    //     $localTempFile = tempnam(sys_get_temp_dir(), 'readytoship_');
    //     file_put_contents($localTempFile, $fileContent);

    //     // Upload the local file to the SFTP server
    //     if ($sftp->put($remotePath, $localTempFile, SFTP::SOURCE_LOCAL_FILE)) {
    //         // File uploaded successfully
    //         unlink($localTempFile); // Delete the temporary local file
    //     } else {
    //         throw new \Exception('Failed to upload file to SFTP');
    //     }
    // }

    /** Display a listing of the schedule activities **/
    public function scheduleActivityList() {
        $data = DB::select("select DISTINCT sa.*, e.name AS equipmentName from schedule_activities sa left join equipment_type et on sa.id IN (et.schedule_activities_ids) left join equipments e on e.type = et.name order by sa.id desc");
        // return $data;
        return view('equipments.scheduleActivities.scheduleActivityList', compact('data'));
    }

    /** Show the form for creating a new schedule activity **/
    public function scheduleActivityCreate() {
        $frequencies = $this->equipmentRepository->getFrequencies();
        $forms = $this->equipmentRepository->getForms();
        $weekdays = $this->equipmentRepository->getWeekdays();
        $scheduleActivitiesStatuses = $this->equipmentRepository->getscheduleActivityStatuses();
        $equipments = $this->equipmentRepository->getEquipments();
        $roleList = $this->equipmentRepository->getRoleList();
        $taskList = Tasks::orderBy('id','desc')->pluck('name','id as task_id');
     
        return view('equipments.scheduleActivities.createScheduleActivity', compact('frequencies', 'forms', 'weekdays', 'scheduleActivitiesStatuses','equipments','roleList','taskList'));
    }

    /**
     * Store a newly created schedule activity in storage.
     */
    public function scheduleActivityStore(CreateScheduleActivitiesRequest $request) {
        $input = $request->all();
        // echo "<pre>";print_r($_REQUEST);die();
        // $selectedEquipments = $input['additionalequip'];
        // $selectedEquipmentsString = json_encode($selectedEquipments);
        if (isset($input['additionalequip'])) {
            $selectedEquipments = $input['additionalequip'];
            $selectedEquipmentsString = json_encode($selectedEquipments);
        }
        $input['what_do_next'] = '';
        $input['activity_status'] = '';
        $input['activity_reason'] = '';

        // Create a new schedule activity
        $scheduleActivity = $this->scheduleActivitiesRepo->store($input);

        // Assign the serialized string to the 'equipment_id' field of the $scheduleActivity model
        $scheduleActivity->equipment_id = $input['equipment_id'] ;

        $scheduleActivity->activities_result_type = $input['activities_result_type'];
        $scheduleActivity->min_value = $input['min_value'];
        $scheduleActivity->max_value = $input['max_value'];

        // echo "<pre>";print_r($scheduleActivity);die;
        // die;
        $scheduleActivity->save();
        $schedule_activities_id = $scheduleActivity->id;

        $activity_log = new ScheduleActivitiesLog();
        $activity_log->schedule_activities_id = $schedule_activities_id;
        $activity_log->activity_type = '1';
        if ($scheduleActivity->activity_status == 1) {
            $activity_log->notes = 'Activity status Pass ';
        } elseif ($scheduleActivity->activity_status == 0) {
            $activity_log->notes = 'Activity status Fail';
        }
        $activity_log->save();

        // Flash::success(__('messages.flash.schedule_activity_create'));
        return redirect(route('equipment.scheduleActivityList'));
    }

    /**
     * Show the form for editing the specified scheduleActivity.
     *
     * @param ScheduleActivities  $id
     * @return Application|Factory|View
     */
    public function scheduleActivityEdit(Request $request, ScheduleActivities $scheduleActivity)
    {
        $frequencies = $this->equipmentRepository->getFrequencies();
        $forms = $this->equipmentRepository->getForms();
        $weekdays = $this->equipmentRepository->getWeekdays();
        $scheduleActivitiesStatuses = $this->equipmentRepository->getscheduleActivityStatuses();
        $equipments = $this->equipmentRepository->getEquipments();
        $roleList = $this->equipmentRepository->getRoleList();
        $taskList = Tasks::orderBy('id','desc')->pluck('name','id');
        // echo "<pre>";print_r($scheduleActivity);die;

        return view('equipments.scheduleActivities.editScheduleActivity', compact('scheduleActivity', 'frequencies', 'forms', 'weekdays', 'scheduleActivitiesStatuses','equipments','roleList','taskList'));
    }

    /**
     * Update the specified scheduleActivity in storage.
     *
     * @param  UpdateScheduleActivityRequest $request
     * @param  ScheduleActivities  $scheduleActivity
     * @return Application|RedirectResponse|Redirector
     */
    public function scheduleActivityUpdate(UpdateScheduleActivityRequest $request, ScheduleActivities $scheduleActivity)
    {   
        // echo "<pre>";print_r($request->all());die;
        // $this->scheduleActivitiesRepo->update($request->all(), $scheduleActivity->id);

        $requestData = $request->all();

        // Check if activities_result_type is 0, then set min_value and max_value to null
        if ($requestData['activities_result_type'] == 0) {
            $requestData['value_range'] = null;
        }
        
        if ($requestData['activities_result_type'] == 1) {
            $requestData['activity_status_popup'] = null;
        }
        

        // Perform the update with modified data
        $this->scheduleActivitiesRepo->update($requestData, $scheduleActivity->id);
        // die;
        $schedule_activities_id = $scheduleActivity->id;
        
        $activity_log = new ScheduleActivitiesLog();
        $activity_log->schedule_activities_id = $schedule_activities_id;
        $activity_log->activity_type = '2';
        // if ($requestData['activities_result_type'] == 1) {
        //     $requestData['activity_status_popup'] = null;
        // }
        if ($request->activity_status == 1) {
            $activity_log->notes ='Activity status Pass ';
        }
        elseif($request->activity_status == 0) {
            $activity_log->notes ='Activity status Fail';
        }
        $activity_log->save();

        Flash::success(__('messages.flash.schedule_activity_update'));

        return redirect(route('equipment.scheduleActivityList'));
    }

    /**
     * Remove the specified scheduleActivity from storage.
     *
     * @param  ScheduleActivities $scheduleActivity
     * @return JsonResponse
     */
    public function scheduleActivityDelete(ScheduleActivities $scheduleActivity)
    {
        $scheduleActivity->delete();

        return $this->sendSuccess(__('messages.flash.schedule_activity_delete'));
    }

    // public function sftp(Request $request){
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');

    //     $sftp = new SFTP('sftp.biobridgeglobal.org');
    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     $subfolders = $sftp->nlist();
    //     $filesList = [];

    //     // Iterate through each subfolder
    //     foreach ($subfolders as $subfolder) {
    //         // Change to the subfolder
    //         if (!$sftp->chdir($subfolder)) {
    //             throw new \Exception("Failed to change directory to $subfolder");
    //         }

    //         // Get a list of files in the subfolder
    //         $files = $sftp->nlist();

    //         // Add the filenames in the subfolder to the $filesList array
    //         foreach ($files as $file) {
    //             $filesList[] = "$subfolder/$file";
    //         }

    //         // Change back to the parent directory
    //         $sftp->chdir('..');
    //     }

    //     // Pass the data to the view and return the view
    //     return view('equipments.sftp', ['filesList' => $filesList]);
    // }

    public function sftp(Request $request) {
        $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');

        $sftp = new SFTP('sftp.biobridgeglobal.org');
        if (!$sftp->login('tsluser', $key)) {
            throw new \Exception('Login failed');
        }

        $subfolders = $sftp->nlist();
        $filesList = [];

        // Iterate through each subfolder
        foreach ($subfolders as $subfolder) {
            // Change to the subfolder
            if (!$sftp->chdir($subfolder)) {
                throw new \Exception("Failed to change directory to $subfolder");
            }

            // Get a list of files in the subfolder
            $files = $sftp->nlist();

            // Add the filenames and content to the $filesList array
            foreach ($files as $file) {
                $filePath = "$subfolder/$file";
                $fileContent = $sftp->get($file);

                $filesList[] = [
                    'path' => $filePath,
                    'content' => $fileContent,
                ];
            }

            // Change back to the parent directory
            $sftp->chdir('..');
        }
        // echo "<pre>";print_r($filesList);die;
        foreach ($filesList as $file) {
                // Save the file information to the database only if it doesn't exist
                if (!$this->fileExistsInDatabase($file['path'])) {
                    $this->saveFileToDatabase($file['path'], $file['content']);
                }
            
        }

        // Pass the data to the view and return the view
        return view('equipments.sftp', ['filesList' => $filesList]);
    }

    public function uploadSftpFile(Request $request)
    {
        $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');

        $sftp = new SFTP('sftp.biobridgeglobal.org');
        if (!$sftp->login('tsluser', $key)) {
            throw new \Exception('Login failed');
        }

        $remotePath = 'Production/' . $request->file('file')->getClientOriginalName();
        $localPath = $request->file('file')->getPathname();

        if ($sftp->put($remotePath, $localPath, SFTP::SOURCE_LOCAL_FILE)) {
            // File uploaded successfully
            return redirect()->route('equipment.sftp')->with('success', 'File uploaded successfully');
        } else {
            throw new \Exception('Failed to upload file');
        }
    }

    private function saveFileToDatabase($fileName, $fileContent) {
        // Create a new file record in the database
        SftpFileData::create([
            'file_name' => $fileName,
            'file_content' => $fileContent,
        ]);
    }

    private function fileExistsInDatabase($filePath) {
        // Check if a file with the given path already exists in the database
        return SftpFileData::where('file_name', $filePath)->exists();
    }

    public function equipmentsIssues(Request $request) {
        $logs = EquipmentIssueTaskMappingLogs::select(
                'equipment_issue_task_mapping_log.*',
                'forms.*',
                'tasks.name as task_name',
                'equipments.name as equipmentsName'
            )
            ->leftJoin('tasks', 'tasks.id', '=', 'equipment_issue_task_mapping_log.tasks_id')
            ->leftJoin('forms', 'forms.id', '=', 'equipment_issue_task_mapping_log.forms_id')
            ->leftJoin('equipments', 'equipments.id', '=', 'equipment_issue_task_mapping_log.equipment_id')
            ->orderBy('equipment_issue_task_mapping_log.created_at', 'DESC')   
            ->get();
        return view('equipments.issues', compact('logs'));
    }

    // public function showFileContent(Request $request) {
    //     $filePath = $request->input('filePath');

    //     // Fetch the content of the selected file
    //     $fileContent = $this->getFileContent($filePath);

    //     return view('equipments.show_file_content', [
    //         'filePath' => $filePath,
    //         'fileContent' => $fileContent,
    //     ]);
    // }

    // private function getFileContent($filePath) {
    //     // Fetch the content of the file using the SFTP connection
    //     $key = PublicKeyLoader::load(file_get_contents('/var/www/html/dev/private.pem'), 'Superhero999$');
    //     $sftp = new SFTP('sftp.biobridgeglobal.org');

    //     if (!$sftp->login('tsluser', $key)) {
    //         throw new \Exception('Login failed');
    //     }

    //     // Fetch the content of the file
    //     $fileContent = $sftp->get($filePath);

    //     return $fileContent;
    // }




}
