<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Repositories\DashboardRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Equipment;
use App\Models\ScheduleActivities;
use App\Models\Forms;
use App\Models\Issue;
use App\Models\Donor;
use App\Models\ScreeningVisitor;
use Carbon\Carbon;
use App\Repositories\FormsRepository;
use App\Repositories\ScheduleActivitiesRepository;
use App\Repositories\EquipmentRepository;
use App\Models\User;
use App\Models\DonorSampleMaster;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Models\ConsumableItems;
use App\Models\Manifest;
use App\Models\Manifestresultssftp;


class DashboardController extends AppBaseController
{
    /* @var DashboardRepository */
    private $dashboardRepository;

    /* @var FormsRepository */
    private $formsRepository;

    /** @var ScheduleActivitiesRepository */
    private $scheduleActivitiesRepository;

    /** @var EquipmentRepository */
    private $equipmentRepository;

    /**
     * DashboardController constructor.
     *
     * @param  DashboardRepository  $dashboardRepo
     * @param  FormsRepository  $formsRepo
     * @param  ScheduleActivitiesRepository  $scheduleActivitiesRepo
     * @param  EquipmentRepository  $equipmentRepo
     */
    public function __construct(DashboardRepository $dashboardRepo, FormsRepository $formsRepo, ScheduleActivitiesRepository $scheduleActivitiesRepo, EquipmentRepository $equipmentRepo)
    {
        $this->dashboardRepository = $dashboardRepo;
        $this->formsRepository = $formsRepo;
        $this->scheduleActivitiesRepository = $scheduleActivitiesRepo;
        $this->equipmentRepository = $equipmentRepo;
    }

    public function getLab(Request $request) {
        $visitId = $request->visitId;
        $labresults = ScreeningVisitor::select('screening_visitors.manifest_id as sv_manifest_id', 'manifest_results_sftp.*', 'issue.id as issue_id','donor_lab_result_log.deferral_id','donor_lab_result_log.schedule_activities_id')
            ->join('manifest_results_sftp', 'manifest_results_sftp.manifest_id', '=', 'screening_visitors.manifest_id')
            ->leftJoin('issue', function ($join) {
                $join->on('issue.manifest_id', '=', 'screening_visitors.manifest_id')
                    ->whereRaw('manifest_results_sftp.test_type = issue.test_type');
            })
            ->leftJoin('donor_lab_result_log', 'donor_lab_result_log.manifests_id', '=', 'screening_visitors.manifest_id')
            ->where('screening_visitors.visitId', $visitId)
            ->distinct() // Add DISTINCT keyword here
            ->groupBy('manifest_results_sftp.id')
            ->orderBy('manifest_results_sftp.id','desc')
            ->get();

        return $this->sendResponse($labresults, '');
    }

    /**
     * @return Application|Factory|View|JsonResponse
     */
    public function index(Request $request)
    {
        // $data = $this->dashboardRepository->getData();
        // $activityValue = $this->scheduleActivitiesRepository->getValueActivities();

        // $user = auth()->user();

        // // Sorting parameters
        // $sortColumn = $request->input('sort_column', 'equipment_name');
        // $sortDirection = $request->input('sort_direction', 'asc');

        // $searchQuery = $request->input('search');

        // if($user) {

        //     $manifestData = Manifest::select('*')->get();
        //     $consumableItems = ConsumableItems::select('*')->where('in_use','0')->orderBy('id','desc')->get();
        //     $scheduleActivitiesDatas = ScheduleActivities::select('schedule_activities.*','manifests.bill_of_lading','manifests.manifest_number')
        //                                 ->join('manifests','manifests.id','schedule_activities.manifests_id')
        //                                 ->where('manifests_id','!=','')
        //                                 ->get();
        //     //dd($scheduleActivitiesDatas);
        //     $equipmentsDetails = [];
        //     $data = [];
        //     $activityData = [];

        //     $equipments = Equipment::with(['scheduleActivities' => function ($query) {
        //                         $query->select('*')
        //                             ->where('checked_status', 'pending')
        //                             ->orWhere('checked_status', 'in-progress')
        //                             ->orderBy('frequency_date_time', 'asc')
        //                             ->orderBy('frequency_time', 'asc');
        //                     }, 'scheduleActivities.forms'])
        //                     ->where('assign_to', $user->id)
        //                     ->get();

        //                     // echo "<pre>";print_r($equipments);die;
        //     if($equipments) {

        //         $perPage = 5; // Number of items per page
        //         $currentPage = $request->page ?? 1;

        //         foreach($equipments as $key => $equipment) {

        //             $data = [
        //                 'equipment_name' => $equipment->name ?? '',
        //                 'equipment_assign' => $user ? $user->first_name . ' ' . $user->last_name : '',
        //             ];

        //             foreach ($equipment->scheduleActivities as $key => $scheduleActivity) {

        //                 $activityData = [
        //                     'id' => $scheduleActivity->id ?? '',
        //                     'activity_name' => $scheduleActivity->activity_name ?? '',
        //                     'activity_frequency' => $scheduleActivity->activity_frequency ?? '',
        //                     'frequency_date_time' => $scheduleActivity->frequency_date_time ?? '',
        //                     'frequency_time' => $scheduleActivity->frequency_time ?? '',
        //                     'form_id' => $scheduleActivity->forms ? $scheduleActivity->forms->form_id : '',
        //                     'form_name' => $scheduleActivity->forms ? $scheduleActivity->forms->form_name : '',
        //                 ];

        //                 // Push the activity data to the equipment's data
        //                 $data['schedule_activities'][] = $activityData;
        //             }

        //             $equipmentsDetails[] = $data;
        //         }

        //         $collection = collect($equipmentsDetails);
        //         $direction = ($sortDirection === 'asc') ? 'asc' : 'desc';

        //         $customSort = function ($a, $b) use ($sortColumn, $direction) {
        //             $comparison = strnatcmp($a['equipment_name'], $b['equipment_name']);

        //             if ($comparison === 0 && isset($a['schedule_activities']) && isset($b['schedule_activities'])) {
        //                 // If equipment_name is the same, compare by schedule_activities
        //                 $aSchedule = $a['schedule_activities'];
        //                 $bSchedule = $b['schedule_activities'];

        //                 // Make sure both arrays have at least one element
        //                 if (count($aSchedule) > 0 && count($bSchedule) > 0) {
        //                     // Compare the first element within the schedule_activities array
        //                     $comparison = strnatcmp($aSchedule[0][$sortColumn], $bSchedule[0][$sortColumn]);
        //                 }
        //             }

        //             return ($direction === 'asc') ? $comparison : -$comparison;
        //         };

        //         $sortedCollection = $collection->sort($customSort);
        //         $equipmentsDetails = $sortedCollection->values()->all();

        //         if ($searchQuery) {
        //             $equipmentsDetails = array_filter($equipmentsDetails, function($item) use ($searchQuery) {
        //                 // Filter based on equipment_name
        //                 $matchesEquipment = stripos($item['equipment_name'], $searchQuery) !== false;

        //                 // Filter based on schedule_activities
        //                 $matchesScheduleActivities = false;
        //                 foreach ($item['schedule_activities'] as $activity) {
        //                     if (
        //                         stripos($activity['activity_name'], $searchQuery) !== false ||
        //                         stripos($activity['activity_frequency'], $searchQuery) !== false ||
        //                         stripos($activity['frequency_date_time'], $searchQuery) !== false ||
        //                         stripos($activity['frequency_time'], $searchQuery) !== false ||
        //                         stripos($activity['form_id'], $searchQuery) !== false ||
        //                         stripos($activity['form_name'], $searchQuery) !== false
        //                     ) {
        //                         $matchesScheduleActivities = true;
        //                         break; // No need to continue checking once a match is found
        //                     }
        //                 }

        //                 return $matchesEquipment || $matchesScheduleActivities;
        //             });
        //         }

        //         $currentPageItems = array_slice($equipmentsDetails, ($currentPage - 1) * $perPage, $perPage);
        //         $paginatedData = new LengthAwarePaginator($currentPageItems, count($equipments), $perPage);
        //         $paginatedData->setPath(request()->url());

        //     } else {
        //         Flash::success(__('messages.flash.equipments_not_found'));
        //         return redirect(route('admin.dashboard'));
        //     }

        //     $issues = Issue::select('issue.*','equipments.name as equipmentsName')
        //             ->join('equipments','equipments.id','issue.equipment_id')
        //             ->get();

        //     $donorsData = Donor::select('*')
        //             ->orderBy('id','desc')
        //             ->get();

        //     $sample = DonorSampleMaster::where('type', '4')->latest()->get();
        //     // echo "<pre>";print_r($sample);die;
        // }

        // $screenings = ScreeningVisitor::whereNotNull('manifest_id')->latest()->get();
        // foreach($screenings as $screening) {
        //     $donor = Donor::find($screening->donor_id);
        //     $manifest_id = $screening->manifest_id;
        //     $manifest_results = Manifestresultssftp::where('manifest_id', $manifest_id)->get();
        //     $manifest_screenings = [];

        //     if(!empty($manifest_results)) {
        //         foreach ($manifest_results as $result) {
        //             switch ($result->test_type) {
        //                 case 'ALBUM':
        //                     $screening->albumin = $result->test_result;
        //                     break;
        //                 case 'TPV':
        //                     $screening->tp = $result->test_result;
        //                     break;
        //                 case 'ALP1':
        //                     $screening->alpha1 = $result->test_result;
        //                     break;
        //                 case 'ALP2':
        //                     $screening->alpha2 = $result->test_result;
        //                     break;
        //                 case 'BETA':
        //                     $screening->beta = $result->test_result;
        //                     break;
        //                 case 'GAMMA':
        //                     $screening->gamma = $result->test_result;
        //                     break;
        //                 default:
        //                     break;
        //             }
        //             $screening->ucn = $manifest_id;
        //             $screening->date = date('m/d/Y', strtotime($result->created_at));
        //             $screening->donor_name = $donor->first_name.' '.$donor->last_name;
        //         }
        //     }
        // }

        // $data = json_decode($screenings, true);
        // foreach ($data as $key => $value) {
        //     if (!array_key_exists('alpha1', $value)) {
        //         unset($data[$key]);
        //     }
        // }
        // $spe_result = array_values($data); // re-index the array

        // $allActivities = DB::select("select DISTINCT e.equipment_status, sa.*, f.form_name, e.name AS equipment_name from schedule_activities sa left join equipment_type et on find_in_set (sa.id, et.schedule_activities_ids) left join equipments e on sa.equipment_id = e.id left join forms f on f.id = sa.form_id WHERE e.equipment_status = '0' order by sa.id desc");

        // // return view('dashboard.index', compact('data', 'paginatedData', 'sortColumn', 'sortDirection',
        // // 'activityValue','issues','scheduleActivitiesDatas','consumableItems','donorsData', 'sample',
        // // 'spe_result', 'allActivities'));
		
        return view('iculiveoptheat');
    }

    public function index_lite_v2(Request $request)
    {	
        return view('index_lite_v2');
    }

     public function index_smart_stop(Request $request)
    {	
        return view('index_smart_stop');
    }

    public function changespeResultStatus(Request $request) {
        $value = $request->value;
        $role = $request->role;
        $id = $request->id;

        $sampleData = ScreeningVisitor::find($id);
        if($role == 6) {
            $sampleData->update([
                'nurse_spe_status' => $value,
            ]);
        } else if($role == 8) {
            $sampleData->update([
                'qa_spe_status' => $value,
            ]);
        }
    }

    public function changespeStatus(Request $request) {
        $data = $request->data;
        $id = $request->id;

        $sampleData = DonorSampleMaster::find($id);
        $sampleData->update([
            'spe_status' => $data,
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function getScheduleActivity(Request $request)
    {
        $today = Carbon::now();
        $currentDate = $today->format('Y-m-d');
        $currentTime = $today->format('h:i A');
        $currentYear = $today->format('Y');
        $currentDayOfWeek = $today->format('l');

        $finalEquipments = [];

        // get the schedule activities of equipment of the logged-in user
        $user = auth()->user();

        if($user) {

            $equipments = Equipment::with('scheduleActivities.forms')->where('assign_to', $user->id)->get();

            if($equipments) {
                foreach($equipments as $key => $equipment) {

                    if($equipment->scheduleActivities) {

                        foreach($equipment->scheduleActivities as $key => $scheduleActivity) {

                            $frequencyTime = getAMPMFromTime($scheduleActivity->frequency_time);

                            if($scheduleActivity->activity_frequency == 'daily') {

                                if($currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDate, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }

                            } else if($scheduleActivity->activity_frequency == 'weekly') {

                                $frequencyDateTime = convertFirstLetterCapitalString($scheduleActivity->frequency_date_time);

                                if($currentDayOfWeek == $frequencyDateTime && $currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDate, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }

                            } else if($scheduleActivity->activity_frequency == 'monthly') {

                                for ($month = 1; $month <= 12; $month++) {

                                    if($scheduleActivity->last_opened_at != null) {
                                        $frequencyDate = getDateAfterOneMonth($scheduleActivity->last_opened_at);
                                    } else {
                                        $frequencyDate = getDateAfterOneMonth($scheduleActivity->frequency_date_time);
                                    }

                                    $currentDates = now()->year($currentYear)->month($month)->format('Y-m-d');

                                    if($currentDates == $frequencyDate && $currentTime == $frequencyTime) {
                                        //update the last_opened_at with the current Date
                                        $response = $this->updateLastOpenedAt($currentDates, $scheduleActivity->id);

                                        $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                        $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                    }
                                }

                            } else if($scheduleActivity->activity_frequency == 'yearly') {

                                if($scheduleActivity->last_opened_at != null) {
                                    $frequencyDate = getDateAfterOneYear($scheduleActivity->last_opened_at);
                                } else {
                                    $frequencyDate = getDateAfterOneYear($scheduleActivity->frequency_date_time);
                                }

                                if($currentDate == $frequencyDate && $currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDate, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }

                            } else if($scheduleActivity->activity_frequency == 'every_two_years') {

                                if($scheduleActivity->last_opened_at != null) {
                                    $frequencyDate = getDateAfterTwoYear($scheduleActivity->last_opened_at);
                                } else {
                                    $frequencyDate = getDateAfterTwoYear($scheduleActivity->frequency_date_time);
                                }

                                if($currentDate == $frequencyDate && $currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDate, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }

                            } else if($scheduleActivity->activity_frequency == 'twice_a_year') {

                                if($scheduleActivity->last_opened_at != null) {
                                    $frequencyDate = getDateAfterSixMonth($scheduleActivity->last_opened_at);
                                } else {
                                    $frequencyDate = getDateAfterSixMonth($scheduleActivity->frequency_date_time);
                                }

                                if($currentDate == $frequencyDate && $currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDates, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }
                            } else if($scheduleActivity->activity_frequency == 'every_three_month') {

                                if($scheduleActivity->last_opened_at != null) {
                                    $frequencyDate = getDateAfterThreeMonth($scheduleActivity->last_opened_at);
                                } else {
                                    $frequencyDate = getDateAfterThreeMonth($scheduleActivity->frequency_date_time);
                                }

                                if($currentDate == $frequencyDate && $currentTime == $frequencyTime) {
                                    //update the last_opened_at with the current Date
                                    $response = $this->updateLastOpenedAt($currentDates, $scheduleActivity->id);

                                    $finalEquipments['equipment'] = getEquipmentDetails($equipment);
                                    $finalEquipments['scheduleActivity'] = $scheduleActivity;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $this->sendResponse($finalEquipments, '');
    }

    // update the last_opened_at field in schedule activities table
    public function updateLastOpenedAt($date, $id) {
        $inputScheduleActivity = [
            'last_opened_at' => $date
        ];

        $response = $this->scheduleActivitiesRepository->update($inputScheduleActivity, $id);

        return $response;
    }

    // update the status as in-progress or pending after clicking the yes or later button on modal
    public function updateStatus(Request $request)
    {
        // update the status of scheduleActivity
        $scheduleActivity = ScheduleActivities::find($request->scheduleActivityId);
        if($request->status == 'in-progress') {
            $newValue = now()->format('Y-m-d H:m:s') . ', ' . getUserFullName() . ', Schedule activity has been starting to fill';
        } else if($request->status == 'pending') {
            $newValue = now()->format('Y-m-d H:m:s') . ', ' . getUserFullName() . ', Schedule activity has been again in pending state';
        }

        $existingValue = $scheduleActivity->last_completed;
        if($existingValue !== "") {
            $updatedValue = $existingValue . ";" . $newValue;
        } else {
            $updatedValue = $newValue;
        }

        $inputScheduleActivity = [
            'checked_status' => $request->status,
            'last_completed' => $updatedValue ."<br>",
            'notes' => $request->status,
            'activity_value' => $request->activityValue,
        ];

        $this->scheduleActivitiesRepository->update($inputScheduleActivity, $request->scheduleActivityId);

        return $this->sendResponse(null, 'Your status has been updated');
    }

    // Daily After the 12 AM the activity status has been updated to 'pending'
    public function updateStatusPending(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::now();
        $response = [];

        if($user) {
            $equipments = Equipment::with(['scheduleActivities' => function ($query) {
                $query->select('*')
                    ->where('checked_status', 'completed');
            }, 'scheduleActivities.forms'])
                ->where('assign_to', $user->id)
                ->get();
            foreach ($equipments as $key => $equipment) {
                foreach ($equipment->scheduleActivities as $key => $scheduleActivity) {
                    // Check if it's 12 AM
                    if ($today->hour == 12) {
                        // If it's a new day (12 AM), update activity statuses to 'pending'
                        $input = ['checked_status' => 'pending'];
                        $scheduleActivity->update($input);
                    }
                }
            }
        }
        return $this->sendResponse([], 'Status updated');
    }

    public function submit(Request $request)
    {
        // $form = Forms::with('scheduleActivities.equipements')->where('form_id', $form_id)->firstOrFail();

        // $formSubmission = FormSubmission::create([
        //     'form_id' => $form->id,
        //     'user_id' => auth()->check() ? auth()->id() : null,
        //     'email' => $request->has('email') ? $request['email'] : null
        // ]);

        // if(!$formSubmission){
        //     return response()->json([
        //         'status' => false,
        //         'message' => __('Sorry, something went wrong.')
        //     ], 500);
        // }

        // // Get submitted form data values from request
        // $form_data = $request->get('form_data');

        // // Save submitted Form data inputs values
        // foreach ($form_data as $field_data){
        //     if ($field_data['type'] == 'signature' && $field_data['value'] != null) {
        //         $field_data['value'] = $this->saveBase64Image($field_data['value'], $formSubmission->id.'-'.$field_data['id']);
        //     }
        //     if ($field_data['type'] == 'checkbox' && is_array($field_data['value'])) {
        //         $field_data['value'] = json_encode($field_data['value']);

        //     }
        //     FormSubmissionData::create([
        //         'form_submissions_id' => $formSubmission->id,
        //         'form_id' => $form_id,
        //         'field_id' => $field_data['id'],
        //         'field_type' => $field_data['type'],
        //         'field_value' => $field_data['value']
        //     ]);
        // }

        //update the status of scheduleActivities after the submission of formData
        if($request->schedule_activity_id !== null) {
            $activity = ScheduleActivities::find($request->schedule_activity_id);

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

        // //associate form update the form_status and assign_to user
        // if($request->associate_form_id !== null) {
        //     $qaUser = getQAUser();
        //     $associateForm = AssociateForms::find($request->associate_form_id);
        //     if($associateForm) {
        //         $input = [
        //             'send_to_qa' => isset($qaUser) ? $qaUser->id : '',
        //             'notes_by_nurse' => $request->notes_by_nurse ? $request->notes_by_nurse : '',
        //             'form_status' => AssociateForms::SUBMITTED,
        //             'notes_by_qa' => $request->notes_by_qa ? $request->notes_by_qa : '',
        //         ];

        //         $response = $this->associateFormsRepo->update($input, $associateForm->id);
        //     }
        // }

        return response()->json([
            'status' => true,
            'message' => __('Thank you! The application was successfully submitted.')
        ]);
    }

    public function changeconsumableitemstatus(Request $request)
    {
        $data = $request->all();
        // echo "<pre>";print_r($data);die;

        try {
            // Find the note type by ID
            $consumableItem = ConsumableItems::find($request->consumable_item_id);

            // Check if the note type exists
            if ($consumableItem) {
                // Update the note type data
                $consumableItem->update([
                    'in_use' => '1',
                    // Add other fields as needed
                ]);

                return redirect()->route('admin.dashboard')->with('success', 'Consumable item status updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('admin.dashboard')->with('error', 'Consumable item not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('admin.dashboard')->with('error', 'Error updating Issue type: ' . $e->getMessage());
        }
    }

    public function changespesamplestatus(Request $request)
    {
        $data = $request->all();
        // echo "<pre>";print_r($data);die;

        try {
            // Find the note type by ID
            $donorData = Donor::find($request->donorId);

            // Check if the note type exists
            if ($donorData) {
                // Update the note type data
                $donorData->update([
                    'spe_sample' => '0',
                    // Add other fields as needed
                ]);

                return redirect()->route('admin.dashboard')->with('success', 'SPE sample status updated successfully');
            } else {
                // Handle the case where the note type is not found
                return redirect()->route('admin.dashboard')->with('error', 'SPE sample not found');
            }
        } catch (\Exception $e) {
            // Handle any exceptions that may occur during the update
            return redirect()->route('admin.dashboard')->with('error', 'Error updating Issue type: ' . $e->getMessage());
        }
    }
}
