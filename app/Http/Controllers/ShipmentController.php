<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\InventoryForDonor;
use App\Models\packedCase;
use App\Models\Shipment;
use App\Models\shipmentActivities;
use App\Models\shipmentCaseUcnCheck;
use App\Models\shipmentCheckLog;
use App\Models\shipmentLogs;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\EquipmentRepository;
use App\Models\Tasks;
use App\Models\ScheduleActivities;
use Milon\Barcode\DNS1D;

class ShipmentController extends AppBaseController
{
    /** @var EquipmentRepository */
    private $equipmentRepository;

    public function __construct(EquipmentRepository $equipmentRepo) {
        $this->equipmentRepository = $equipmentRepo;
    }
    public function index() {
        return view('shipment.index');
    }

    public function list() {
        $allshipment = Shipment::where('ucn', NULL)->get();

        foreach($allshipment as $shipment){
            if(empty($shipment->ucn)){
                $id = $shipment->id;
                if($shipment->id < 10){
                    $id = '0'.$shipment->id;
                }
                Shipment::where('id', $shipment->id)->update(['ucn' => 'SHIP'.$id]);
            }
        }
        return view('shipment.indexlist');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $fetchpacked_case = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->where('packed_cases.is_packed', 1)->get();
        $fetchpacked_case = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();
        return view('shipment.create',compact('fetchpacked_case'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipment_type' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'tagret_ship_date' => 'required|date',
            'carrier' => 'required|string|max:255',
            'bol_number' => 'nullable|integer',
        ]);

        $data = $request->all();

        $data['packed_case_ids'] = !empty($request->packed_case) ? implode(',', $request->packed_case) : '';
		unset($data['packed_case']);

        Shipment::create($data);

        return redirect()->route('shipment.shipmentList')->with('success', 'Shipment created successfully.');
    }

    public function shipmentLogStore(Request $request)
    {
        $request->validate([
            'shipment_type' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'tagret_ship_date' => 'required|date',
            'carrier' => 'required|string|max:255',
            'bol_number' => 'nullable|integer',
        ]);

        $data = $request->all();

        $data['shipment_date'] = $current_date_time = Carbon::now()->toDateTimeString();

        shipmentLogs::create($data);

        return redirect()->to('admin/shipment/historical_logs')->with('success', 'Shipment created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function show(Shipment $shipment)
    {
        return view('shipments.show', compact('shipment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
    */
    public function edit(Shipment $shipment)
    {
        // echo "<pre>";print_r($shipment);die;
        // dd($shipment);
        $shipmentTypes = [
            'Waste' => 'Waste',
            'NSP' => 'NSP',
            'Non-Injectable' => 'Non-Injectable',
            'Orphans' => 'Orphans',
        ];
        $destinations = [
            'Stericycle' => 'Stericycle',
            'BPL' => 'BPL',
        ];

        // $fetchpacked_case = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->where('packed_cases.is_packed', 1)->get();
        $fetchpacked_case = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->get();

        return view('shipment.edit', compact('shipment','shipmentTypes','destinations', 'fetchpacked_case'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shipment $shipment)
    {
        $request->validate([
            'shipment_type' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'tagret_ship_date' => 'required|date',
            'carrier' => 'required|string|max:255',
            'bol_number' => 'nullable|integer',
        ]);

        $data = $request->all();

        $data['packed_case_ids'] = !empty($request->packed_case) ? implode(',', $request->packed_case) : '';
		unset($data['packed_case']);
		
		unset($data['_token']);
        $shipment->where('id', $request->id)->update($data);

        return redirect()->route('shipment.shipmentList')->with('success', 'Shipment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return $this->sendSuccess('Shipment deleted successfully');
    }

    public function historicalLogsShow(){
        return view('shipment.historical_logs');
    }

    public function shipmentLogCreateView(){
        return view('shipment.shipment_log_create');
    }

    public function shipmentView($id){
        $getLog = shipmentLogs::where('id', $id)->get();

        return view('shipment.shipment_log_view', compact('getLog'));
    }

    public function shipmentsView($id){

        $getCheckShipmentLog = shipmentCheckLog::where('shipment_id', $id)->where('created_at', '<=', Carbon::now()->subDay())->pluck('checked_id')->toArray();

        if(!empty($getCheckShipmentLog)){
            shipmentCaseUcnCheck::whereIn('case_id', $getCheckShipmentLog)->delete();

            shipmentCheckLog::where('shipment_id', $id)->where('created_at', '<=', Carbon::now()->subDay())->delete();
        }

        $getLog = shipment::where('id', $id)->get();

        $allpackedCases = shipment::where('id', '!=', $id)->pluck('packed_case_ids')->toArray();
        
        $allCases = [];
        foreach($allpackedCases as $packed){
            $explodeCase = explode(',',$packed);
            foreach($explodeCase as $excases){
                if(!empty($excases)){
                    $allCases[] = $excases;
                }
            }
        }

        $frequencies = $this->equipmentRepository->getFrequencies();

        $forms = $this->equipmentRepository->getForms();

        $weekdays = $this->equipmentRepository->getWeekdays();

        $scheduleActivitiesStatuses = $this->equipmentRepository->getscheduleActivityStatuses();

        $equipmentType = $this->equipmentRepository->getEquipmentType();

        $roleList = $this->equipmentRepository->getRoleList();

        $taskList = Tasks::orderBy('id','desc')->pluck('name','id as task_id');

        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->where('cases.type', 'Qualified')->whereNotIn('cases.id', $allCases)->get();
        // $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->where('cases.type', 'Qualified')->where('packed_cases.is_packed', 1)->get();

        $allShipmentActivities = shipmentActivities::where('shipment_id', $id)->get();

        $shipmentCheckLog = shipmentCheckLog::where('shipment_id', $id)
                            ->select('checked_by', 'created_at', 'checked_id')
                            ->get()
                            ->keyBy('checked_id')
                            ->toArray();
                            
        $shipmentCheckLogFinal = shipmentCheckLog::where('shipment_id', $id)->pluck('final_check_by', 'final_check')->toArray();

        $checkedUcn = shipmentCaseUcnCheck::pluck('case_id', 'ucn')->toArray();

        return view('shipment.shipments_log_view', compact('getLog', 'fetchPackedCases', 
        'allShipmentActivities', 'shipmentCheckLog', 'shipmentCheckLogFinal', 
        'frequencies', 'forms', 'weekdays', 'scheduleActivitiesStatuses', 
        'equipmentType','roleList','taskList', 'checkedUcn'));
    }

    public function shipmentsViewSave(Request $request){
        if(!empty($request->packed_case_ids)){
            $currentRec = Shipment::where('id', $request->case_id)->first();
            $explodeOld = explode(',',$currentRec->packed_case_ids);
            $getRec = CaseModel::whereIn('id', $explodeOld)->pluck('ucn')->toArray();
            Shipment::where('id', $request->case_id)->update(['packed_case_ids' => implode(',', $request->packed_case_ids)]);
            $getNewRec = CaseModel::whereIn('id', $request->packed_case_ids)->pluck('ucn')->toArray();
            $removedCase = !empty($getRec) ? 'old cases removed ('.implode(', ', $getRec).'), ' : '';
            $addedCase = !empty($getNewRec) ? 'new cases added ('.implode(',', $getNewRec).')' : '';
            $data = [
                'shipment_id' => $request->case_id,
                'user_id' => Auth::user()->id,
                'text' => $removedCase.$addedCase,
            ];
            shipmentActivities::updateOrCreate($data, $data);
        }
        else{
            Shipment::where('id', $request->case_id)->update(['packed_case_ids' => '']);
        }
        return back();
    }

    public function caseCheck(Request $request){
        if(!empty($request->case_id)){
            shipmentCheckLog::whereNotIn('checked_id', $request->case_id)->where('shipment_id', $request->shipment_id)->delete();
            foreach($request->case_id as $ids){

                $checkrec = shipmentCheckLog::where('checked_id', $ids)->where('shipment_id', $request->shipment_id)->first();

                if(empty($checkrec->id)){
                    $getCase = CaseModel::where('id', $ids)->first();

                    shipmentCheckLog::create(['checked_id' => $ids, 'checked_by' => Auth::user()->id, 'shipment_id' => $request->shipment_id]);

                    shipmentActivities::create(['shipment_id' => $request->shipment_id, 'user_id' => Auth::user()->id, 'text' => 'shipment daily case('.$getCase->ucn.') check performed ']);
                }
            }
        }
        else{
            shipmentCheckLog::where(['shipment_id' => $request->shipment_id])->delete();
        }
    }

    public function finalCaseCheck(Request $request){
        $getCase = CaseModel::where('ucn', $request->case_name)->first();
        
        if(!empty($getCase->id)){
            $shipmentCheckLog = shipmentCheckLog::where(['shipment_id' => $request->shipment_id, 'checked_id' => $getCase->id])->first();
            if(!empty($shipmentCheckLog->id)){
                shipmentCheckLog::where(['shipment_id' => $request->shipment_id, 'checked_id' => $getCase->id])->update(['final_check' => $getCase->id, 'final_check_by' => Auth::user()->id]);

                shipment::where('id', $request->shipment_id)->update(['is_shipment_release_done' => 0]);

                return response()->json(['type' => 'success', 'message' => 'case checked successfully!']);
            }
            else{
                return response()->json(['type' => 'error', 'message' => 'No case found on this shipment']);
            }
        }
        else{
            return response()->json(['type' => 'error', 'message' => 'No case found on this shipment']);
        }
    }

    public function packingListShow($id){

        $getLog = shipment::where('id', $id)->first();

        $fetchPackedCases = CaseModel::leftJoin('packed_cases', 'packed_cases.case_id', 'cases.id')->select('cases.*', 'packed_cases.ucn_json', 'packed_cases.is_packed')->where('cases.type', 'Qualified')->get();

        $shipmentCheckLog = shipmentCheckLog::where('shipment_id', $id)->whereDate('created_at', Carbon::now())->pluck('checked_by', 'checked_id')->toArray();

        return view('shipment.packing_list', compact('getLog', 'fetchPackedCases', 'shipmentCheckLog'));
    }

    public function shipmentStepDone(Request $request){
        
        shipment::where('id', $request->shipment_id)->update(['is_shipment_release_done' => 1]);

        //shipmentActivities::create(['shipment_id' => $request->shipment_id, 'user_id' => Auth::user()->id, 'text' => 'shipment final release performed ']);
    }

    public function approveShipment($id){
        shipment::where('id', $id)->update(['is_shipment_release_done' => 2]);

        shipmentActivities::create(['shipment_id' => $id, 'user_id' => Auth::user()->id, 'text' => 'Shipment Release Approved ']);
        return back();
    }

    public function scanUcnDaily(Request $request){
        $checkRec = shipmentCaseUcnCheck::where(['case_id' => $request->case_id, 'ucn' => $request->ucn_val, 'checked_by' => Auth::user()->id])->first();
        if(empty($checkRec)){
            $data = InventoryForDonor::where('packed_case_id', $request->ucn_val)->first();
            if(empty($data)){
                return response()->json(['statusCode' => 400, 'message' => 'UCN is not in list!']);
            }
            else{
                $checkInCaseTable = packedCase::where('case_id', $request->case_id)->where('ucn_json', 'LIKE', '%'.$request->ucn_val.'%')->first();
                if(empty($checkInCaseTable)){
                    return response()->json(['statusCode' => 400, 'message' => 'This ucn is in another case or not exist.!']);
                }
                else{
                    shipmentCaseUcnCheck::create([
                        'case_id' => $request->case_id,
                        'ucn' => $request->ucn_val,
                        'checked_by' => Auth::user()->id
                    ]);

                    $countTotal = shipmentCaseUcnCheck::where('case_id', $request->case_id)->count();

                    if($countTotal >= 12){
                        $case = CaseModel::where('id', $request->case_id)->first();
                        shipmentActivities::create(['shipment_id' => $request->shipment_id, 'user_id' => Auth::user()->id, 'text' => 'Shipment case('.$case->ucn.') check performed ']);
                    }
    
                    return response()->json(['statusCode' => 200, 'message' => 'ucn added successfully!']);
                }
            }
        }
    }

    public function generatePdfForCase($id){
        $packedCaseList = packedCase::where('case_id', $id)->get();
    
        $html = '';
        if (!$packedCaseList->isEmpty()) {
            foreach ($packedCaseList as $units) {
                $ucnsList = json_decode($units->ucn_json, true);
                foreach($ucnsList as $ucns){
                    $barcodeSVG = DNS1D::getBarcodeSVG($ucns, 'C128', 1.43, 100);
                    $base64Barcode = 'data:image/svg+xml;base64,' . base64_encode($barcodeSVG);
                    $barcodes[] = [
                        'barcode' => $base64Barcode,
                        'style' => ''
                    ];
                }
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
            return back()->with('message', 'No ucn\'s found');
        }
    }
}