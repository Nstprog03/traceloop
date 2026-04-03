<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Laracasts\Flash\Flash;
use Illuminate\Http\Request;
use App\Models\PhysicalNotes;
use App\Models\PhysicalNotesType;
use App\Repositories\DonorRepository;
use App\Repositories\PhysicalNotesRepository;
use App\Repositories\PhysicalNoteTypeRepository;

class PhysicalNotesController extends AppBaseController
{
    /** @var PhysicalNoteTypeRepository */
    private $physicalNoteTypeRepository;

    /** @var PhysicalNotesRepository */
    private $physicalNotesRepository;

    /** @var DonorRepository */
    private $donorRepository;

    public function __construct(PhysicalNoteTypeRepository $physicalNoteTypeRepository, PhysicalNotesRepository $physicalNotesRepository, DonorRepository $donorRepo)
    {
        $this->physicalNoteTypeRepository = $physicalNoteTypeRepository;
        $this->physicalNotesRepository = $physicalNotesRepository;
        $this->donorRepository = $donorRepo;
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function newPhysicalNoteType(Request $request)
    {
        $input = $request->all();
        if($input) {
            $res = $this->physicalNoteTypeRepository->store($input);
            return $this->sendSuccessData(['success'=>true,'message','success','data'=>['text'=>$res->name,'id'=>$res->id]]);
        }
    }
    
    // store the communication logs as notes
    public function store(Request $request) 
    {
        $input = $request->all();
        $doctorUser = getDoctorUser();
        if($input) {
            $physicalNoteType = PhysicalNotesType::find($input['note_type']);
            if(empty($physicalNotes)){
                $physicalNoteType = $this->physicalNoteTypeRepository->store(['name' => $input['note_type']]);
            }
            
            $res = PhysicalNotes::updateOrCreate([
                    'visitId' => $input['visitId'],
                ], [
                    'donor_id' => $input['donor_id'],
                    'visitId' => $input['visitId'],
                    'note_type' => $physicalNoteType->id,
                    'note_description' => $input['note_description'],
                    'note_action' => $input['note_action'],
                    'assign_to_doctor' => isset($doctorUser) ? $doctorUser->id : null,
                ]);
            // $input = [
            //     'donor_id' => $input['donor_id'],
            //     'visitId' => $input['visitId'],
            //     'note_type' => $input['note_type'],
            //     'note_description' => $input['note_description'],
            //     'note_action' => $input['note_action'],
            //     'assign_to_doctor' => isset($doctorUser) ? $doctorUser->id : null,
            // ];
            // $res = $this->physicalNotesRepository->store($input);
            
            if($res) {
                Flash::success(__('messages.flash.communication_logs_added'));
                return redirect()->route('donor.screening',['slug' => 'physical', 'visitId' => $input['visitId']]);
            } else {
                Flash::error(__('messages.flash.something_went_wrong'));
                return redirect()->route('donor.screening',['slug' => 'physical', 'visitId' => $input['visitId']]);
            }
        }
    }

    /**
     * @return JsonResponse
    */
    public function showPhysicalNotes(Request $request)
    {
        if($request->physical_note_id != null) {
            $physicalNotes = PhysicalNotes::with('physicalNotesType', 'users')->find($request->physical_note_id);
        }
        
        return $this->sendResponse($physicalNotes, '');
    }

    public function updatePhysicalStatus(Request $request) 
    {
        $data = $request->all();

        if($data) {
            $physical_note = PhysicalNotes::find($data['id']);

            if($physical_note) {
                if($data['approveStatus'] == "1"){
                    $approveByDoctor = true;
                    $status = null;
                } elseif($data['approveStatus'] == "0") {
                    $approveByDoctor = false;
                    $status = 'deferred';
                }
    
                $input = [
                    'approve_by_doctor' => $approveByDoctor,
                    'notes_by_doctor' => $data['notes'],
                ];
                
                $response = $this->physicalNotesRepository->update($input, $physical_note->id);

                //donor status updated as "Deferred"
                $this->donorRepository->updateDonorStatus(null, $status, $physical_note->donor_id);

                return $this->sendSuccess(__('messages.flash.communication_log_approve'));
            } else {
                return $this->sendError(__('messages.flash.something_went_wrong'), 200);
            }
        }
    }
}
