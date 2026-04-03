<?php

namespace App\Http\Controllers;

use App\Models\BetchModel;
use App\Models\CaseLog;
use App\Models\CaseModel;
use App\Models\DeviationSecond;
use App\Models\Donor;
use App\Models\Donorcase;
use App\Models\InventoryForBottle;
use App\Models\MedicalScreening;
use App\Models\packedCase;
use App\Models\ScreeningVisitor;
use App\Repositories\DonorRepository;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\PhlebotomyScreening;
use App\Models\ReceptionLog;
use App\Models\DonorSampleMaster;
use App\Models\InventoryForDonor;
use App\Models\CoringUnits;
use App\Models\LoosingUnits;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\ManifestRepository;
use DateTime;
use DNS1D;
class DonorInventoryController extends Controller
{
    /** @var DonorRepository */
    private $servicesRepository;

    /** @var ManifestRepository */
    private $manifestRepo;

    public function __construct(DonorRepository $servicesRepo, ManifestRepository $manifestRepo)
    {
        $this->servicesRepository = $servicesRepo;
        $this->manifestRepo = $manifestRepo;
    }

    public function changeHold(Request $request) {
        $id = $request->id;
        $donor = InventoryForDonor::find($id);
        $note = isset($request->note) ? $request->note : '';
        if(empty($donor->holds)){
            $holds = 1;
        }
        else{
            $holds = 0;
        }
        if ($donor) {
            $donor->holds = $holds;
            $donor->notes = $note;
            $donor->save();
            return response()->json([], 200);
        } else {
            return response()->json([], 404);
        }
    }

    public function addDonorInventory(Request $request) {
        $ucn = $request->ucn;
        InventoryForDonor::updateOrCreate(
            [
                'ucn' => $ucn
            ],[
                'ucn' => $ucn,
                'caseNumber' => '',
                'collectionDate' => date('Y-m-d'),
                'totalVolumn' => '',
                'unitStatus' => 'Applicant',
                'hazardous' => '2',
                'holds' => '1',
                'notes' => '',
                'releaseStatus' => 'Phlebotomy',
                'shipment' => '',
                'donorId' => $request->donorId,
                'visitId' => $request->visitId,
                'created_at' => date('Y-m-d H:i:s')
            ]
        );
        return response()->json([], 200);
    }

    public function index(Request $request) {
        $data = [];
        $inventoryDetails = [];

        $sortColumn = $request->input('sort_column', 'name'); // Default to sorting by name
        $sortDirection = $request->input('sort_direction', 'asc'); // Default to ascending
        $searchQuery = $request->input('search');

        $data = InventoryForBottle::where('releaseStatus', 'Pending Core')
                        ->where('releaseStatusUpdateAt', '>=', date('Y-m-d H:i:s', strtotime('-12 hours')))
                        ->latest()
                        ->get();

        foreach($data as $row) {
            $temp = InventoryForBottle::find($row->id);
            $temp->releaseStatus = 'LOOSE UNIT';
            $temp->releaseStatusUpdateAt = date('Y-m-d H:i:s');
            $temp->save();
        }

        $looseUnitWithPacked = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->where('packed_case_id', '!=', '')->pluck('id')->toArray();

        if(!empty($looseUnitWithPacked)){
            // InventoryForBottle::whereIn('id', $looseUnitWithPacked)->update(['releaseStatus' => 'Qualified']);
        }

        $cases = CaseModel::select('cases.*', 'packed_cases.ucn_json')->join('packed_cases', 'packed_cases.case_id', 'cases.id')->get();

        //$ucnspacked = [];

        $allcases = InventoryForBottle::get();

        foreach($cases as $case){
            if(isset($case->ucn_json)){

                $ucns = json_decode($case->ucn_json, true);

                $ucnspacked = $ucns;
            }

            foreach($allcases as $singlecase){
                if(in_array($singlecase->ucn, $ucnspacked)){
                    $keyget = array_search($singlecase->ucn, $ucnspacked);
                    InventoryForBottle::where('id', $singlecase->id)->update(['caseNumber' => $case->ucn]);
                }
            }
        }

        $searchQuery = $request->input('search');

        $inventory = InventoryForBottle::latest()->with('fetchDonor')->get();

        return view('donor.donor_inventory', compact('inventory', 'sortColumn', 'sortDirection', 'searchQuery'));
    }

    public function createcase1(Request $request)
    {
        $applicants = Donor::select('*')
                ->where('donor_status','Applicant')
                ->orderBy('id','desc')
                ->get();
        return view('donor.createcase',compact('applicants'));
    }

    public function createcase(Request $request)
    {
        $pheblotomy = InventoryForBottle::where('releaseStatus', 'Plasma')->where('unitStatus', 'Qualified')->get();

        $loosingUnits = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->where('unitStatus', 'Qualified')->get();

        $wasteUnits = InventoryForBottle::where('releaseStatus', 'Waste')->where('unitStatus', 'Qualified')->get();

        $wasteCaseCount = CaseModel::where('type','Waste')->count();


        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();
        
        return view('donor.createcase', compact('fetchPackedCases', 'wasteUnits','wasteCaseCount'));
    }
    public function shipmentarrival(Request $request)
    {

        $pheblotomy = InventoryForBottle::where('releaseStatus', 'Plasma')->where('unitStatus', 'Qualified')->get();

        $loosingUnits = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->where('unitStatus', 'Qualified')->get();

        $wasteUnits = InventoryForBottle::where('releaseStatus', 'Waste')->where('unitStatus', 'Qualified')->get();

        $wasteCaseCount = CaseModel::where('type','Waste')->count();


        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();
        
        return view('donor.shipmentarrival', compact('fetchPackedCases', 'wasteUnits','wasteCaseCount'));
    }
    
    public function fetchcase()
    {
        $applicants = Donor::select('*')
                ->where('donor_status','Applicant')
                ->orderBy('id','desc')
                ->get();

        $updateToLoose = InventoryForBottle::where('releaseStatus', 'Pending Core')->where('loose_time_move', '<=', date('Y-m-d H:i:s', strtotime('now')))->whereNotNull('ucn')->get();

        foreach($updateToLoose as $updateToLooseSingle){
            InventoryForBottle::where('id', $updateToLooseSingle->id)->update(['releaseStatus' => 'LOOSE UNIT', 'created_loose_unit' => date('Y-m-d H:i:s', strtotime('now')), 'collection_time_loose' => $updateToLooseSingle->loose_time_move]);
        }

        $moveToLoose = InventoryForBottle::where('releaseStatus', 'Phlebotomy')->whereNotNull('ucn')
            ->where('loose_time_move','>=',date('Y-m-d H:i:s', strtotime('now')))
            ->get();

        foreach($moveToLoose as $loosing){
            InventoryForBottle::where('id', $loosing->id)->update(['releaseStatus' => 'LOOSE UNIT']);
        }

        $coringUnits = InventoryForBottle::where('releaseStatus', 'Pending Core')->whereNotNull('ucn')
                        ->get();

        foreach($coringUnits as $coring){
            if(empty($coring->loose_time_move)){
                $created_at = $coring->created_at;
                $remaining_time = date('Y-m-d H:i:s', strtotime('+8 hours', strtotime($created_at)));
                InventoryForBottle::where('id', $coring->id)->update(['loose_time_move' => $remaining_time, 'created_coring' => date('Y-m-d H:i:s', strtotime('now'))]);
            }
        }

        $allcase = CaseModel::get()->toArray();

        $packedcases = packedCase::pluck('is_packed', 'case_id')->toArray();

        foreach($allcase as $key => $case){
            if(isset($packedcases[$case['id']]) && $packedcases[$case['id']] == 1){
                unset($allcase[$key]);
                /* if(count(array_filter($ucn_decode)) >= 12){
                    unset($allcase[$key]);
                } */
            }
        }

        $pheblotomy = InventoryForBottle::where('releaseStatus', 'Phlebotomy')->whereNotNull('ucn')
                        ->get();

        foreach($pheblotomy as $units){
            if(!empty($units->ucn)){
                $now = \Carbon\Carbon::now();
                $unitTime = \Carbon\Carbon::parse($units->created_at); // Assuming created_at is the date field
                $diffInMinutes = $now->diffInMinutes($unitTime);
                $remainingMinutes = 60 - $diffInMinutes;

                if($diffInMinutes > 60){
                    $dataUpdationForDeviation = [
                        'deviation_date' => \Carbon\Carbon::now()->format('Y-m-d'),
                        'created_by' => Auth::user()->id,
                        'error_code' => 'Time exceeds 60 minutes For<br>UCN : '.$units->ucn,
                        'deviation_category' => 'Minor',
                        'major_deviation' => 0,
                        'investigation_detail' => "A minor deviation has been detected after donation\r\nUCN is : ".$units->ucn,
                        'visitId' => $units->visitId
                    ];
                    $deviation = DeviationSecond::updateOrCreate(['error_code' => 'Time exceeds 60 minutes For<br>UCN : '.$units->ucn], $dataUpdationForDeviation);

                    // Update InventoryForBottle table with the deviation ID
                    InventoryForBottle::where('id', $units->id)->whereNotNull('ucn')
                        ->update(['deviation_id' => $deviation->id]);
                }
            }
        }

        $pheblotomy = InventoryForBottle::with('fetchCollection')->where('releaseStatus', 'Plasma')->whereNotNull('ucn')
                        ->get();
        $loosingUnits = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->whereNotNull('ucn')
                        ->get();
        // dd($loosingUnits);
        $wasteUnits = InventoryForBottle::where('releaseStatus', 'Waste')->whereNotNull('ucn')
                        ->get();

        $wasteCaseCount = CaseModel::where('type','Waste')->whereNotNull('ucn')->count();


        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();
        // dd(view('donor.components.casesall',compact('applicants','coringUnits','loosingUnits', 'pheblotomy', 'allcase', 'fetchPackedCases', 'wasteUnits','wasteCaseCount')));
        return view('donor.components.casesall',compact('applicants','coringUnits','loosingUnits', 'pheblotomy', 'allcase', 'fetchPackedCases', 'wasteUnits','wasteCaseCount'));
    }

    public function fetchshipments()
    {
        $applicants = Donor::select('*')
                ->where('donor_status','Applicant')
                ->orderBy('id','desc')
                ->get();

        $updateToLoose = InventoryForBottle::where('releaseStatus', 'Pending Core')->where('loose_time_move', '<=', date('Y-m-d H:i:s', strtotime('now')))->whereNotNull('ucn')->get();

        foreach($updateToLoose as $updateToLooseSingle){
            InventoryForBottle::where('id', $updateToLooseSingle->id)->update(['releaseStatus' => 'LOOSE UNIT', 'created_loose_unit' => date('Y-m-d H:i:s', strtotime('now')), 'collection_time_loose' => $updateToLooseSingle->loose_time_move]);
        }

        $moveToLoose = InventoryForBottle::where('releaseStatus', 'Phlebotomy')->whereNotNull('ucn')
            ->where('loose_time_move','>=',date('Y-m-d H:i:s', strtotime('now')))
            ->get();

        foreach($moveToLoose as $loosing){
            InventoryForBottle::where('id', $loosing->id)->update(['releaseStatus' => 'LOOSE UNIT']);
        }

        $coringUnits = InventoryForBottle::where('releaseStatus', 'Pending Core')->whereNotNull('ucn')
                        ->get();

        foreach($coringUnits as $coring){
            if(empty($coring->loose_time_move)){
                $created_at = $coring->created_at;
                $remaining_time = date('Y-m-d H:i:s', strtotime('+8 hours', strtotime($created_at)));
                InventoryForBottle::where('id', $coring->id)->update(['loose_time_move' => $remaining_time, 'created_coring' => date('Y-m-d H:i:s', strtotime('now'))]);
            }
        }

        $allcase = CaseModel::get()->toArray();

        $packedcases = packedCase::pluck('is_packed', 'case_id')->toArray();

        foreach($allcase as $key => $case){
            if(isset($packedcases[$case['id']]) && $packedcases[$case['id']] == 1){
                unset($allcase[$key]);
                /* if(count(array_filter($ucn_decode)) >= 12){
                    unset($allcase[$key]);
                } */
            }
        }

        $pheblotomy = InventoryForBottle::where('releaseStatus', 'Phlebotomy')->whereNotNull('ucn')
                        ->get();

        foreach($pheblotomy as $units){
            if(!empty($units->ucn)){
                $now = \Carbon\Carbon::now();
                $unitTime = \Carbon\Carbon::parse($units->created_at); // Assuming created_at is the date field
                $diffInMinutes = $now->diffInMinutes($unitTime);
                $remainingMinutes = 60 - $diffInMinutes;

                if($diffInMinutes > 60){
                    $dataUpdationForDeviation = [
                        'deviation_date' => \Carbon\Carbon::now()->format('Y-m-d'),
                        'created_by' => Auth::user()->id,
                        'error_code' => 'Time exceeds 60 minutes For<br>UCN : '.$units->ucn,
                        'deviation_category' => 'Minor',
                        'major_deviation' => 0,
                        'investigation_detail' => "A minor deviation has been detected after donation\r\nUCN is : ".$units->ucn,
                        'visitId' => $units->visitId
                    ];
                    $deviation = DeviationSecond::updateOrCreate(['error_code' => 'Time exceeds 60 minutes For<br>UCN : '.$units->ucn], $dataUpdationForDeviation);

                    // Update InventoryForBottle table with the deviation ID
                    InventoryForBottle::where('id', $units->id)->whereNotNull('ucn')
                        ->update(['deviation_id' => $deviation->id]);
                }
            }
        }

        $pheblotomy = InventoryForBottle::with('fetchCollection')->where('releaseStatus', 'Phlebotomy')->whereNotNull('ucn')
                        ->get();
        $loosingUnits = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->whereNotNull('ucn')
                        ->get();

        $wasteUnits = InventoryForBottle::where('releaseStatus', 'Waste')->whereNotNull('ucn')
                        ->get();

        $wasteCaseCount = CaseModel::where('type','Waste')->whereNotNull('ucn')->count();


        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();

        return view('donor.components.shipmentarrival',compact('applicants','coringUnits','loosingUnits', 'pheblotomy', 'allcase', 'fetchPackedCases', 'wasteUnits','wasteCaseCount'));
    }

    public function fetchSampleInMovement($ucn){

        if(isset($_GET['type'])){
            $arr = [
                '3' => 'ATYA',
                '4' => 'SPE',
            ];
    
            $colors = [
                '1' => 'bg-success',    // Green
                '2' => 'bg-primary',    // Blue
                '3' => 'bg-warning',    // Yellow
                '4' => 'bg-info',       // Light Blue
                '5' => 'bg-danger',     // Red
                '6' => 'bg-secondary',  // Grey
                '7' => 'bg-dark',       // Dark Grey
                '8' => 'bg-light'       // Light Grey
            ];

            $getsamples = DonorSampleMaster::with('screening')->where('ucn', $ucn)->pluck('status', 'type')->toArray();
            $fetchOtherSample = MedicalScreening::with('screening')->where('ucn', $ucn)->first();
            $fetchFirstScreening = ScreeningVisitor::with('medical')->where('donor_id', $fetchOtherSample->screening->donor_id)->orderby('id', 'asc')->first();

            $previousSamplesAtya = DonorSampleMaster::where('type', 3)
                ->where('ucn', $fetchFirstScreening->medical->ucn)
                ->first();

            $previousSamplesSPE = DonorSampleMaster::where('type', 4)
                ->where('ucn', $fetchFirstScreening->medical->ucn)
                ->first();

            $colors = [
                '1' => 'bg-success',    // Green
                '2' => 'bg-primary',    // Blue
                '3' => 'bg-warning',    // Yellow
                '4' => 'bg-info',       // Light Blue
                '5' => 'bg-danger',     // Red
                '6' => 'bg-secondary',  // Grey
                '7' => 'bg-dark',       // Dark Grey
                '8' => 'bg-light'       // Light Grey
            ];

            $html = '';
            $html .= '<table class="table table-responsive table-striped text-center"><tr>
            <th class="text-center">Type</th>
            <th class="text-center">Status</th>
            </tr>';

            foreach ($arr as $key => $samplesingle) {
                $typeColor = $colors[$key] ?? 'bg-secondary'; // Default color
                $typeName = $samplesingle; // Default name
            
                $status = 'Pending';
                $color = 'bg-warning';
            
                if (isset($getsamples[$key]) && ($getsamples[$key] == 1 || $getsamples[$key] == 2)) {
                    // General case: Status is 'Added' if present in $getsamples
                    if ($key == 3 && !empty($previousSamplesAtya)) {
                        $latestUcnDataFetch = DonorSampleMaster::where('type', '3')->where('ucn', $ucn)->first();
                        if(!empty($latestUcnDataFetch)){
                            $checkdate = Carbon::parse($latestUcnDataFetch->collection_date);
                            $twoYearsAgo = Carbon::now()->subYears(2);
                        }
                        else{
                            $checkdate = Carbon::parse($previousSamplesAtya->collection_date);
                            $twoYearsAgo = Carbon::now()->subYears(2);
                        }
            
                        if ($checkdate->greaterThanOrEqualTo($twoYearsAgo)) {
                            $status = 'Added'; // Within the past 2 years
                            $color = 'bg-success';
                        } else {
                            $status = 'Pending'; // Older than 2 years
                            $color = 'bg-warning';
                        }
                    }
            
                    // Handle SPE (type 4)
                    if ($key == 4 && !empty($previousSamplesSPE)) {
                        $latestUcnDataFetch = DonorSampleMaster::where('type', '4')->where('ucn', $ucn)->first();
                        if(!empty($latestUcnDataFetch)){
                            $checkdatespe = Carbon::parse($latestUcnDataFetch->collection_date);
                            $sixMonthsAgo = Carbon::now()->subDays(160);
                        }
                        else{
                            $checkdatespe = Carbon::parse($previousSamplesSPE->collection_date);
                            $sixMonthsAgo = Carbon::now()->subDays(160);
                        }
 
                        if ($checkdatespe->greaterThanOrEqualTo($sixMonthsAgo)) {
                            $status = 'Added'; // Within the past 6 months
                            $color = 'bg-success';
                        } else {
                            $status = 'Pending'; // Older than 6 months
                            $color = 'bg-warning';
                        }
                    }
                } else {
                    // Handle ATYA (type 3)
                    if ($key == 3 && !empty($previousSamplesAtya)) {
                        $checkdate = Carbon::parse($previousSamplesAtya->collection_date);
                        $twoYearsAgo = Carbon::now()->subYears(2);
            
                        if ($checkdate->greaterThanOrEqualTo($twoYearsAgo)) {
                            $status = 'Added'; // Within the past 2 years
                            $color = 'bg-success';
                        } else {
                            $status = 'Pending'; // Older than 2 years
                            $color = 'bg-warning';
                        }
                    }
            
                    // Handle SPE (type 4)
                    if ($key == 4 && !empty($previousSamplesSPE)) {
                        $checkdatespe = Carbon::parse($previousSamplesSPE->collection_date);
                        $sixMonthsAgo = Carbon::now()->subDays(160);
            
                        if ($checkdatespe->greaterThanOrEqualTo($sixMonthsAgo)) {
                            $status = 'Added'; // Within the past 6 months
                            $color = 'bg-success';
                        } else {
                            $status = 'Pending'; // Older than 6 months
                            $color = 'bg-warning';
                        }
                    }
                }
            
                // Build the HTML row
                $html .= '<tr>
                    <td class="text-center">
                        <span class="badge my-1 me-1 ' . $typeColor . '">' . $typeName . '</span>
                    </td>
                    <td class="text-center">
                        <span class="badge ' . $color . '">' . $status . '</span>
                    </td>
                </tr>';
            }
            
            $html .= '</table>';
            
            return $html;
        }
        else{
            $getsamples = DonorSampleMaster::where('ucn', $ucn)->pluck('status', 'type')->toArray();

            $arr = [
                '1' => 'VMT',
                '2' => 'NAT',
                '5' => 'BACKUP',
            ];

            $colors = [
                '1' => 'bg-success',    // Green
                '2' => 'bg-primary',    // Blue
                '3' => 'bg-warning',    // Yellow
                '4' => 'bg-info',       // Light Blue
                '5' => 'bg-danger',     // Red
                '6' => 'bg-secondary',  // Grey
                '7' => 'bg-dark',       // Dark Grey
                '8' => 'bg-light'       // Light Grey
            ];

            $html = '';
            $html .= '<table class="table table-responsive table-striped text-center"><tr>
            <th class="text-center">Type</th>
            <th class="text-center">Status</th>
            </tr>';

            foreach ($arr as $key => $samplesingle) {
                $typeColor = $colors[$key] ?? 'bg-secondary'; // Default color
                $typeName = $samplesingle; // Default name

                if(isset($getsamples[$key]) && ($getsamples[$key] == 1 || $getsamples[$key] == 2)){
                    $status = 'Added';
                    $link = '-';
                    $color = 'bg-success';
                }
                else{
                    $status = 'Pending';
                    $color = 'bg-warning';
                }

                $html .= '<tr><td class="text-center"><span class="badge my-1 me-1 ' . $typeColor . '">
                ' . $typeName . '</span></td><td class="text-center"><span class="badge '.$color.'">'.$status.'</span></td></tr>';
            }

            $html .= '</table>';

            return $html;
        }

    }

    public function updateSampleStatus(Request $request, $scannedCode)
    {
        // Assuming $scannedCode corresponds to the type key
        $ucn = session('current_ucn'); // Retrieve the current UCN (or pass it via AJAX)
        $getsamples = DonorSampleMaster::where('ucn', $ucn)->pluck('status', 'type')->toArray();
        $getvisitid = InventoryForDonor::where('ucn', $ucn)->first();

        // Mark the sample as "Added" in the database
        DonorSampleMaster::updateOrCreate(
            ['ucn' => $ucn, 'type' => $scannedCode],
            ['status' => 1] // Set status as added
        );

        // Re-generate the HTML table
        $arr = [
            '1' => 'VMT',
            '2' => 'NAT',
            '5' => 'BACKUP',
        ];

        $colors = [
            '1' => 'bg-success',
            '2' => 'bg-primary',
            '3' => 'bg-warning',
            '4' => 'bg-info',
            '5' => 'bg-danger',
            '6' => 'bg-secondary',
            '7' => 'bg-dark',
            '8' => 'bg-light'
        ];

        $html = '<table class="table table-responsive table-striped text-center"><tr>
            <th class="text-center">Type</th>
            <th class="text-center">Status</th>
            <th class="text-center">Action</th>
            </tr>';

        foreach ($arr as $key => $samplesingle) {
            $typeColor = $colors[$key] ?? 'bg-secondary'; // Default color
            $typeName = $samplesingle; // Default name

            if (isset($getsamples[$key]) && $getsamples[$key] == 1) {
                $status = 'Added';
                $link = '-';
                $color = 'bg-success';
            } else {
                $status = 'Pending';
                $link = '<a class="btn btn-link sample_update" href="' . url('admin/cases/scansample/' . $key . '/' . $samplesingle . '/' . $getvisitid->visitId) . '">Add to samples</a>';
                $color = 'bg-warning';
            }

            $html .= '<tr><td class="text-center"><span class="badge my-1 me-1 ' . $typeColor . '">' . $typeName . '</span></td><td class="text-center"><span class="badge ' . $color . '">' . $status . '</span></td><td class="text-center">' . $link . '</td></tr>';
        }

        $html .= '</table>';

        // Return the updated HTML as JSON
        return response()->json(['html' => $html]);
    }
    public function scanSampleMovement(Request $request){

        //for second time donation this code will be execute
        // if(isset($request->type)){

        //     $getvisitid = MedicalScreening::where('ucn', $request->ucn)->first();

        //     $sample = $request->sample;

        //     if(strpos($sample, ', ') !== false){
        //         foreach(explode(', ', $sample) as $singlesample){
        //             $removeUCN = str_replace($request->ucn, '', $singlesample);
        //             if($removeUCN == 'A'){
        //                 $id = 3;
        //                 $samplename = 'ATY';
        //             }
        //             if($removeUCN == 'S'){
        //                 $id = 4;
        //                 $samplename = 'SPE';
        //             }
    
        //             DonorSampleMaster::updateOrCreate([
        //                 'type' => $id,
        //                 'ucn' => $request->ucn,
        //                 'visitId' => $getvisitid->visitId,
        //             ],[
        //                 'sample_id'=>$samplename.time(),
        //                 'type'=>$id,
        //                 'collection_date'=>date('Y-m-d H:i:s'),
        //                 'ucn'=>$request->ucn,
        //                 'creation_order'=>$id,
        //                 'status'=>'1',
        //                 'visitId'=>$getvisitid->visitId,
        //             ]);
        //         }
        //     }
        //     else{
        //         $removeUCN = str_replace($request->ucn, '', $sample);
        //         if($removeUCN == 'A'){
        //             $id = 3;
        //             $samplename = 'ATY';
        //         }
        //         if($removeUCN == 'S'){
        //             $id = 4;
        //             $samplename = 'SPE';
        //         }

        //         DonorSampleMaster::updateOrCreate([
        //             'type' => $id,
        //             'ucn' => $request->ucn,
        //             'visitId' => $getvisitid->visitId,
        //         ],[
        //             'sample_id'=>$samplename.time(),
        //             'type'=>$id,
        //             'collection_date'=>date('Y-m-d H:i:s'),
        //             'ucn'=>$request->ucn,
        //             'creation_order'=>$id,
        //             'status'=>'1',
        //             'visitId'=>$getvisitid->visitId,
        //         ]);
        //     }
        // }
        // else{
        //     $vnb = ['V','N',''];
        //     $getvisitid = InventoryForBottle::where('ucn', $request->ucn)->first();
        //     // dd($request->ucn);
        //     $sample = $request->sample;

        //     if(strpos($sample, ', ') !== false){
        //         foreach(explode(', ', $sample) as $singlesample){
        //             foreach ($vnb as $removeUCN) {
        //                 # code...
        //                 if($removeUCN == 'V'){
        //                     $id = 1;
        //                     $samplename = 'VMT';
        //                 }
        //                 if($removeUCN == 'N'){
        //                     $id = 2;
        //                     $samplename = 'NAT';
        //                 }
        //                 if($removeUCN == ''){
        //                     $id = 5;
        //                     $samplename = 'BACKUP';
        //                 }
    
        //                 DonorSampleMaster::updateOrCreate([
        //                     'type' => $id,
        //                     'ucn' => $request->ucn,
        //                     'visitId' => $getvisitid->visitId,
        //                 ],[
        //                     'sample_id'=>$samplename.time(),
        //                     'type'=>$id,
        //                     'collection_date'=>date('Y-m-d H:i:s'),
        //                     'ucn'=>$request->ucn,
        //                     'creation_order'=>$id,
        //                     'status'=>'1',
        //                     'visitId'=>$getvisitid->visitId,
        //                 ]);
        //             }
        //             // $removeUCN = str_replace($request->ucn, '', $singlesample);
        //         }
        //     }
        //     else{
        //         // $removeUCN = str_replace($request->ucn, '', $sample);
        //         foreach ($vnb as $removeUCN) {
        //             if($removeUCN == 'V'){
        //                 $id = 1;
        //                 $samplename = 'VMT';
        //             }
        //             if($removeUCN == 'N'){
        //                 $id = 2;
        //                 $samplename = 'NAT';
        //             }
        //             if($removeUCN == ''){
        //                 $id = 5;
        //                 $samplename = 'BACKUP';
        //             }

        //             DonorSampleMaster::updateOrCreate([
        //                 'type' => $id,
        //                 'ucn' => $request->ucn,
        //                 'visitId' => $getvisitid->visitId,
        //             ],[
        //                 'sample_id'=>$samplename.time(),
        //                 'type'=>$id,
        //                 'collection_date'=>date('Y-m-d H:i:s'),
        //                 'ucn'=>$request->ucn,
        //                 'creation_order'=>$id,
        //                 'status'=>'1',
        //                 'visitId'=>$getvisitid->visitId,
        //             ]);
        //         }
        //     }

        //     $fetchDonorSample = DonorSampleMaster::where('ucn', $request->ucn)->where('status','>=', '1')->whereIn('type', [1,2,5])->get();
            
            // if($fetchDonorSample->count() == 3){
                $checkrec = InventoryForBottle::where('releaseStatus', 'Plasma')->where('ucn', $request->ucn)->first();
                if(empty($checkrec)){
                    exit;
                }
                else{
                    $created_at = date('Y-m-d H:i:s', strtotime('now'));
                    $remaining_time = date('Y-m-d H:i:s', strtotime('+8 hours', strtotime($created_at)));
                    InventoryForBottle::where('ucn', $request->ucn)->update(['created_at' => $created_at, 'loose_time_move' => $remaining_time, 'releaseStatus' => 'Pending Core', 'created_coring' => date('Y-m-d H:i:s', strtotime('now'))]);
                    return response()->json(['message' => $checkrec->id, 'statusCode' => 200], 200);
                }
            // }
        // }
    }

    public function createCoringUnits(Request $request) {
        $input = $request->all();

        $barcodeCode = $request->input('scanCode');
        $data = InventoryForDonor::where('ucn', $barcodeCode)->first();

        if(!empty($data)) {
            $storecase = new CoringUnits;
            $storecase->scanCode = $request->input('scanCode');
            $storecase->isActive = 'yes';
            $storecase->created_at = date('Y-m-d H:i:s');
            $storecase->updated_at = date('Y-m-d H:i:s');
            $storecase->save();

            $data->releaseStatus = 'Pending Core';
            $data->releaseStatusUpdateAt = date('Y-m-d H:i:s');
            $data->save();
            return response()->json(['message' => 'UCN is allow', 'statusCode' => 200], 200);
        } else {
            return response()->json(['message' => 'UCN is not allow', 'statusCode' => 204], 200);
        }
    }

    public function createLoosingUnits(Request $request) {
        $input = $request->all();

        $storecase = new LoosingUnits;
        $storecase->scanCode = $request->input('scanCode');
        // $storecase->sampleType = $request->input('sampleType');
        $storecase->isActive = 'yes';
        $storecase->created_at = date('Y-m-d H:i:s');
        $storecase->updated_at = date('Y-m-d H:i:s');
        $storecase->save();
        return response()->json([], 200);

        // return redirect()->route('donor.inventory.createcase')->with('success', 'Loosing Units added successfully');
    }

    public function printInventory(Request $request) {
        return view('donor.printInventory');
    }

    public function storecase(Request $request) {
        $input = $request->all();
        $storecase = new Donorcase;
        $storecase->donorID = $request->input('donorID');
        $storecase->qualifed_status = $request->input('qualifed_status');
        $storecase->waste_type_id = $request->input('waste_type_id');
        $storecase->save();
        return redirect()->route('donor.inventory')->with('success', 'Donor Case added successfully');
    }

    public function createpackcase(Request $request) {
        return view('donor.createpackcase');
    }

    public function pheblotomySearch(Request $request){
        $checkrec = InventoryForDonor::where('releaseStatus', 'Phlebotomy')->where('ucn', $request->scanCode)->first();
        if(empty($checkrec)){
            return response()->json(['message' => 'UCN is not available', 'statusCode' => 404], 200);
        }
        else{
            $created_at = date('Y-m-d H:i:s', strtotime('now'));
            $remaining_time = date('Y-m-d H:i:s', strtotime('+8 hours', strtotime($created_at)));
            InventoryForDonor::where('ucn', $request->scanCode)->update(['created_at' => $created_at, 'loose_time_move' => $remaining_time, 'releaseStatus' => 'Pending Core', 'created_coring' => date('Y-m-d H:i:s', strtotime('now'))]);
            return response()->json(['message' => $checkrec->id, 'statusCode' => 200], 200);
        }
    }

    public function findLoosingUnit(Request $request){
        if($request->type == 'Waste'){
            $checkrec = InventoryForDonor::where('releaseStatus', 'Waste')->where('ucn', $request->scanCode)->first();
        }
        else{
            $checkrec = InventoryForDonor::where('releaseStatus', 'LOOSE UNIT')->where('unitStatus', $request->type)->where('ucn', $request->scanCode)->first();
        }
        if(empty($checkrec)){
            return response()->json(['message' => 'UCN is not available', 'statusCode' => 404], 200);
        }
        else{
            $pattern = $request->scanCode;
            $checkrec = InventoryForDonor::where('packed_case_id', $pattern)->first();
            if(empty($checkrec)){
                return response()->json(['message' => 'You can add it!', 'statusCode' => 200], 200);
            }
            else{
                return response()->json(['message' => 'UCN already added in another case', 'statusCode' => 404], 200);
            }
        }
    }

    public function addToPackedCase(Request $request){
        $loosing_unit = $request->cases_loosing;
        array_walk_recursive($loosing_unit, function(&$item, $key) {
            if ($item == null) $item = '';
        });
        $is_packed = [];
        if(count(array_filter($loosing_unit)) != 12){
            $is_packed = ['is_packed' => 0];
        }
        if(isset($request->delete)){
            InventoryForDonor::where('ucn', $request->scanCode)->update(['packed_case_id' => '']);
        }
        else{
            InventoryForDonor::where('ucn', $request->scanCode)->update(['packed_case_id' => $request->scanCode]);
        }
        packedCase::updateOrCreate(['case_id' => $request->case_id], ['case_id' => $request->case_id, 'ucn_json' => json_encode($loosing_unit), $is_packed]);

        return response()->json(['message' => 'deleted successfully']);
    }

    public function fetchCoring()
    {
        $coringUnits = InventoryForDonor::where('releaseStatus', 'Pending Core')->whereNotNull('ucn')->get();

        $data = [];

        foreach($coringUnits as $units) {
            $specifiedTime = new DateTime($units->loose_time_move);
            $now = new DateTime();
            $interval = $specifiedTime->diff($now);

            if ($specifiedTime < $now) {
                $timeDifference = $interval->format('%hh %im %ss');
            } else {
                $timeDifference = $interval->format('%hh %im %ss');
            }

            $data[] = [
                'ucn' => $units->ucn.'('.substr($units->releaseStatus, 0, 1).')',
                'created_at' => (!empty($units->created_coring)) ? date('m/d/Y H:i', strtotime($units->created_coring)) : '',
                'timeDifference' => $timeDifference
            ];
        }

        return response()->json($data);
    }
    
    public function fetchWaste()
    {
        $wasteUnits = InventoryForBottle::where('releaseStatus', 'Waste')
                        ->get();

        $data = [];

        foreach($wasteUnits as $units) {

            $data[] = [
                'ucn' => $units->ucn.'('.substr($units->releaseStatus, 0, 1).')',
                'packed_case_id' => $units->packed_case_id,
                'reason_waste' => $units->reason_waste
            ];
        }

        return response()->json($data);
    }

    public function createCasePost(Request $request){

        $fetchLastCase = CaseModel::latest()->first();

        $type = substr($request->type, 0, 1);
        if($fetchLastCase->id < 9){
            $addzero = 0;
        }
        else{
            $addzero = '';
        }

        $increaseone = ($fetchLastCase->id + 1);

        CaseModel::create(['name' => 'case '. $increaseone, 'type' => $request->type, 'ucn' => 'SHBCASE'.$addzero.$increaseone.$type]);

        return back();
    }

    public function packCase(Request $request){
        $loosing_unit = $request->cases_loosing;
        array_walk_recursive($loosing_unit, function(&$item, $key) {
            if ($item == 'null') $item = NULL;
        });

        CaseModel::where('id', $request->case_id)->update(['type' => 'Qualified']);
        $checkrec = packedCase::updateOrCreate(['case_id' => $request->case_id], ['case_id' => $request->case_id, 'ucn_json' => json_encode($loosing_unit), 'is_packed' => 1]);

        if(empty($checkrec->id)){
            return response()->json(['message' => 'Case can\'t added please try again later!', 'statusCode' => 404], 200);
        }
        else{
            return response()->json(['message' => 'Case added successfully', 'statusCode' => 200], 200);
        }
    }

    public function fetchCaseSingle(Request $request){
        $case_id = $request->case_id;
        $checkcase = packedCase::where('case_id', $case_id)->first();
        if(!empty($checkcase->ucn_json)){
            $decode_ucn = json_decode($checkcase->ucn_json, true);
            $decode_ucn_chunk = array_chunk($decode_ucn, 3);

            return response()->json($decode_ucn_chunk);
        }
        else{
            return response()->json(['message' => 'Not working', 'statusCode' => 400], 200);
        }
    }

    public function createCaseAuto(){
        $fetchLastCase = CaseModel::latest()->first();

        $createcase = CaseModel::create(['name' => 'case '.$fetchLastCase->id + 1]);

        if(isset($createcase->id)){
            return response()->json(['message' => 'case created', 'statusCode' => 200], 200);
        }
    }

    public function fetchPackedCasesTable(){
       $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')
        ->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')
        ->where('cases.type', 'Qualified')
        ->whereNotIn('cases.ucn', function ($query) {
            $query->selectRaw('CONVERT(caseNumber USING utf8mb4) COLLATE utf8mb4_unicode_ci')
                ->from('inventory_for_bottle');
        })->get();

        foreach($fetchPackedCases as $cases){
            if(empty($cases->ucn)){
                $type = substr($cases->type, 0, 1);
                if($cases->id < 10){
                    $addzero = 0;
                }
                else{
                    $addzero = '';
                }
                CaseModel::where('id', $cases->id)->update(['ucn' => 'SHBCASE'.$addzero.$cases->id.$type]);
            }
        }

        return view('donor.components.packed_case', compact('fetchPackedCases'));
    }

    public function fetchPackedBatchTable(){
        $fetchPackedCases = BetchModel::get();

        foreach($fetchPackedCases as $cases){
                $cases->bottles = InventoryForBottle::where('betch_id', $cases->betch_id)
                ->pluck('ucn')
                ->implode(',');
        }

        return view('donor.components.packed_batch', compact('fetchPackedCases'));
    }

    public function removeFromLooseUnitTbl(Request $request){
        $checkrec = InventoryForBottle::where('releaseStatus', 'LOOSE UNIT')->where('ucn', $request->loose_unit)->first();
        if(empty($checkrec)){
            return response()->json(['message' => 'UCN is not available', 'statusCode' => 404], 200);
        }
        else{
            InventoryForBottle::where('ucn', $request->loose_unit)->update(['releaseStatus' => 'Waste', 'reason_waste' => $request->reason]);
            return response()->json(['message' => 'Removed from loose unit', 'statusCode' => 200], 200);
        }
    }

    public function AddToBatch(Request $request){

        $fetchLastCase = BetchModel::latest()->first();
        $createBetch = 0;
        $betchId = '000001'; // Default starting batch ID

        if (empty($fetchLastCase)) {
            $createBetch = 1;
        } else {
            $count = InventoryForBottle::where('betch_id', $fetchLastCase->betch_id)->count();
            if ($count >= 5) {
                $createBetch = 1;
                // Increment the last batch id by 1
                $lastBetchId = $fetchLastCase->betch_id;
                $betchId = str_pad($lastBetchId + 1, 6, '0', STR_PAD_LEFT);
            } else {
                $betchId = $fetchLastCase->betch_id; // Use existing if not creating a new one
            }
        }

        if ($createBetch == 1) {
            $fetchLastCase = BetchModel::create([
                'name' => 'case ' . $betchId,
                'type' => 'Applicant',
                'betch_id' => $betchId
            ]);
        }

        // Update Inventory with new batch
        InventoryForBottle::where('ucn', $request->loose_unit)->update([
            'releaseStatus' => 'Betch',
            'betch_id' => $betchId
        ]);

        $count = InventoryForBottle::where('betch_id', $betchId)->count();
        if ($count >= 5) {
            BetchModel::where('betch_id', $betchId)->update([
                'type' => 'Qualified'
            ]);
        }

        return response()->json(['message' => 'Added to Batch', 'statusCode' => 200], 200);
    }

    public function newBatch(Request $request){

        $fetchLastCase = BetchModel::latest()->first();
        $betchId = '000001'; // Default starting batch ID

        if ($fetchLastCase) {
            $lastBetchId = $fetchLastCase->betch_id;
            $betchId = str_pad($lastBetchId + 1, 6, '0', STR_PAD_LEFT);
        }

            $fetchLastCase = BetchModel::create([
                'name' => 'case ' . $betchId,
                'type' => 'Applicant',
                'betch_id' => $betchId
            ]);

        // Update Inventory with new batch
        return response()->json(['message' => 'Batch Created', 'statusCode' => 200], 200);
    }

    public function AddToThaw(Request $request){
        BetchModel::where('betch_id', $request->loose_unit)->update([
            'type' => 'Qualified',
            'stage' => 'plasma-thawing-&-pre-treatment'
        ]);
        $batch = BetchModel::where('betch_id', $request->loose_unit)->first();

            \App\Models\StageLog::create([
                'batch_id'   => $batch->id,
                'betch_id'   => $batch->betch_id,
                'from_stage' => '',
                'to_stage'   => 'plasma-thawing-&-pre-treatment',
                'changed_at' => now(),
            ]);
             \App\Models\Stages\PlasmaThawingPreTreatment::create([
                'batch_id'   => $batch->id,
                // 'start_time' => now(),
            ]);

        return response()->json(['message' => 'Added to Batch', 'statusCode' => 200], 200);
    }

    public function barcodeList($type){
        if($type == 'loosing_units'){
            $unitsAll = $loosingUnits = InventoryForDonor::where('releaseStatus', 'LOOSE UNIT')->get();
        }
    
        $html = '';
        if (!$unitsAll->isEmpty()) {
            foreach ($unitsAll as $units) {
                $checkcaseid = empty($units->packed_case_id) ? "" : "style=display:none";
                $barcodeSVG = DNS1D::getBarcodeSVG($units->ucn, 'C128', 1.43, 100);
                $base64Barcode = 'data:image/svg+xml;base64,' . base64_encode($barcodeSVG);
                $barcodes[] = [
                    'barcode' => $base64Barcode,
                    'style' => $checkcaseid
                ];
            }
        }
    
        if(!empty($barcodes)){
            // Load the view and pass the generated HTML
            $pdf = Pdf::loadView('donor.components.barcodes', compact('barcodes'));
                
            // Return the generated PDF
            //return $pdf->stream('compobarcode_list.pdf');

            return $pdf->download('barcode_list.pdf');
        }
        else{
            return back()->with('message', 'No loosing units found');
        }
    }

    public function removeFromCoringUnitTbl(Request $request){
        // dd($request->coring_unit);
        $checkrec = InventoryForDonor::where('releaseStatus', 'Pending Core')->where('ucn', $request->coring_unit)->first();
        if(empty($checkrec)){
            return response()->json(['message' => 'UCN is not available', 'statusCode' => 404], 200);
        }
        else{
            InventoryForDonor::where('ucn', $request->coring_unit)->update(['releaseStatus' => 'Waste', 'reason_waste' => $request->reason, 'waste_moved_by' => Auth::user()->id, 'waste_move_time' => Carbon::now()->format('Y-m-d H:i:s')]);
            return response()->json(['message' => 'Removed from loose unit', 'statusCode' => 200], 200);
        }
    }

    public function wasteUnits(){
        return view('inventory.waste_units');
    }

    public function scanCase(Request $request){
        $sample = $request->sample;
        $donorInventories = InventoryForDonor::where('caseNumber',$sample)->get();
        
        // dd($donorInventories);
        // Loop through each row and insert into inventory_for_bottle
        foreach ($donorInventories as $donorInventory) {
            $newInventory = $donorInventory->replicate(); // Clone the row
            $newInventory->releaseStatus = 'Plasma';
            $newInventory->setTable('inventory_for_bottle'); // Change table
            $newInventory->save();
           
        }
        $caseModel = CaseModel::where('ucn',$sample)->first();
        // dd([$caseModel,$donorInventories]);
         CaseLog::create([
            'case_id'   => $caseModel->id,
            'case_name' => $sample,
            'status'    => 'Scanned from Arrival',
            'log_date'  => now(),
        ]);
        $receptionLog = new ReceptionLog();
        $receptionLog->received_date = now();
        $receptionLog->visual_inspection = $request->visual_inspection;
        $receptionLog->ucn = $sample;
        $receptionLog->received_temperature = $request->received_temperature;
        $receptionLog->inventory_bottle_id =$caseModel->id;
        $receptionLog->save();

        //for second time donation this code will be execute
        // if(isset($request->type)){

        //     $getvisitid = MedicalScreening::where('ucn', $request->ucn)->first();

        //     $sample = $request->sample;

        //     if(strpos($sample, ', ') !== false){
        //         foreach(explode(', ', $sample) as $singlesample){
        //             $removeUCN = str_replace($request->ucn, '', $singlesample);
        //             if($removeUCN == 'A'){
        //                 $id = 3;
        //                 $samplename = 'ATY';
        //             }
        //             if($removeUCN == 'S'){
        //                 $id = 4;
        //                 $samplename = 'SPE';
        //             }
    
        //             DonorSampleMaster::updateOrCreate([
        //                 'type' => $id,
        //                 'ucn' => $request->ucn,
        //                 'visitId' => $getvisitid->visitId,
        //             ],[
        //                 'sample_id'=>$samplename.time(),
        //                 'type'=>$id,
        //                 'collection_date'=>date('Y-m-d H:i:s'),
        //                 'ucn'=>$request->ucn,
        //                 'creation_order'=>$id,
        //                 'status'=>'1',
        //                 'visitId'=>$getvisitid->visitId,
        //             ]);
        //         }
        //     }
        //     else{
        //         $removeUCN = str_replace($request->ucn, '', $sample);
        //         if($removeUCN == 'A'){
        //             $id = 3;
        //             $samplename = 'ATY';
        //         }
        //         if($removeUCN == 'S'){
        //             $id = 4;
        //             $samplename = 'SPE';
        //         }

        //         DonorSampleMaster::updateOrCreate([
        //             'type' => $id,
        //             'ucn' => $request->ucn,
        //             'visitId' => $getvisitid->visitId,
        //         ],[
        //             'sample_id'=>$samplename.time(),
        //             'type'=>$id,
        //             'collection_date'=>date('Y-m-d H:i:s'),
        //             'ucn'=>$request->ucn,
        //             'creation_order'=>$id,
        //             'status'=>'1',
        //             'visitId'=>$getvisitid->visitId,
        //         ]);
        //     }
        // }
        // else{
        //     $vnb = ['V','N',''];
        //     $getvisitid = InventoryForDonor::where('ucn', $request->ucn)->first();
        //     // dd($request->ucn);
        //     $sample = $request->sample;

        //     if(strpos($sample, ', ') !== false){
        //         foreach(explode(', ', $sample) as $singlesample){
        //             foreach ($vnb as $removeUCN) {
        //                 # code...
        //                 if($removeUCN == 'V'){
        //                     $id = 1;
        //                     $samplename = 'VMT';
        //                 }
        //                 if($removeUCN == 'N'){
        //                     $id = 2;
        //                     $samplename = 'NAT';
        //                 }
        //                 if($removeUCN == ''){
        //                     $id = 5;
        //                     $samplename = 'BACKUP';
        //                 }
    
        //                 DonorSampleMaster::updateOrCreate([
        //                     'type' => $id,
        //                     'ucn' => $request->ucn,
        //                     'visitId' => $getvisitid->visitId,
        //                 ],[
        //                     'sample_id'=>$samplename.time(),
        //                     'type'=>$id,
        //                     'collection_date'=>date('Y-m-d H:i:s'),
        //                     'ucn'=>$request->ucn,
        //                     'creation_order'=>$id,
        //                     'status'=>'1',
        //                     'visitId'=>$getvisitid->visitId,
        //                 ]);
        //             }
        //             // $removeUCN = str_replace($request->ucn, '', $singlesample);
        //         }
        //     }
        //     else{
        //         // $removeUCN = str_replace($request->ucn, '', $sample);
        //         foreach ($vnb as $removeUCN) {
        //             if($removeUCN == 'V'){
        //                 $id = 1;
        //                 $samplename = 'VMT';
        //             }
        //             if($removeUCN == 'N'){
        //                 $id = 2;
        //                 $samplename = 'NAT';
        //             }
        //             if($removeUCN == ''){
        //                 $id = 5;
        //                 $samplename = 'BACKUP';
        //             }

        //             DonorSampleMaster::updateOrCreate([
        //                 'type' => $id,
        //                 'ucn' => $request->ucn,
        //                 'visitId' => $getvisitid->visitId,
        //             ],[
        //                 'sample_id'=>$samplename.time(),
        //                 'type'=>$id,
        //                 'collection_date'=>date('Y-m-d H:i:s'),
        //                 'ucn'=>$request->ucn,
        //                 'creation_order'=>$id,
        //                 'status'=>'1',
        //                 'visitId'=>$getvisitid->visitId,
        //             ]);
        //         }
        //     }

        //     $fetchDonorSample = DonorSampleMaster::where('ucn', $request->ucn)->where('status','>=', '1')->whereIn('type', [1,2,5])->get();

        //     if($fetchDonorSample->count() == 3){
        //         $checkrec = InventoryForDonor::where('releaseStatus', 'Phlebotomy')->where('ucn', $request->ucn)->first();
        //         if(empty($checkrec)){
        //             exit;
        //         }
        //         else{
        //             $created_at = date('Y-m-d H:i:s', strtotime('now'));
        //             $remaining_time = date('Y-m-d H:i:s', strtotime('+8 hours', strtotime($created_at)));
        //             InventoryForDonor::where('ucn', $request->ucn)->update(['created_at' => $created_at, 'loose_time_move' => $remaining_time, 'releaseStatus' => 'Pending Core', 'created_coring' => date('Y-m-d H:i:s', strtotime('now'))]);
        //             return response()->json(['message' => $checkrec->id, 'statusCode' => 200], 200);
        //         }
        //     }
        // }
    }
    
    public function caseLogs()
    {
        $logs = CaseLog::with('receptionLog')->orderBy('log_date', 'desc')->get();
        return view('donor.case_logs', compact('logs'));
    }
}