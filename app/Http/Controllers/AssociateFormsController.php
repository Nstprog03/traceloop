<?php

namespace App\Http\Controllers;

use Flash;
use Illuminate\Http\Request;
use App\Models\AssociateForms;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Repositories\AssociateFormsRepository;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use App\Repositories\DonorRepository;
use Illuminate\Contracts\Foundation\Application;

class AssociateFormsController extends AppBaseController
{
    /** @var AssociateFormsRepository */
    private $associateFormsRepo;

    /** @var UserRepository */
    private $userRepository;

    /** @var DonorRepository */
    private $donorRepository;

    public function __construct(AssociateFormsRepository $associateFormsRepository, UserRepository $userRepo, DonorRepository $servicesRepo)
    {
        $this->associateFormsRepo = $associateFormsRepository;
        $this->userRepository = $userRepo;
        $this->donorRepository = $servicesRepo;
    }

    // Submit the associate form details
    public function associateForms(Request $request)
    {
        $data = $request->all();

        if($data) {

            $alreadyAssociatedForm = AssociateForms::where('collection_event_id', $data['collection_event_id'])->orWhere('collection_exception_id', $data['collection_exception_id'])->orWhere('visitId', $data['visitId'])->first();

            if(!$alreadyAssociatedForm) {
                $input = [
                    'collection_event_id' => $data['collection_event_id'],
                    'collection_exception_id' => $data['collection_exception_id'],
                    'form_id' => $data['form_id'],
                    'send_to_nurse' => $data['send_to_nurse'],
                    'form_status' => AssociateForms::PENDING,
                    'visitId' => $data['visitId'],
                ];

                $response = $this->associateFormsRepo->store($input);
            } else {
                $input = [
                    'collection_event_id' => $data['collection_event_id'],
                    'collection_exception_id' => $data['collection_exception_id'],
                    'form_id' => $data['form_id'],
                    'send_to_nurse' => $data['send_to_nurse'],
                    'form_status' => AssociateForms::PENDING,
                    'visitId' => $data['visitId'],
                ];

                $response = $this->associateFormsRepo->update($input, $alreadyAssociatedForm->id);
            }
        }

        return $this->sendResponse($response, __('messages.flash.form_associated'));
    }

    // for approved by QA and CMO after submission of associate forms
    public function approve(Request $request)
    {
        $data = $request->all();

        if($data) {
            $associatedForm = AssociateForms::find($data['associate_form_id']);
            $cmoUser = getDoctorUser();
            if($data['userType'] == User::QA) {
                $input = [
                    'send_to_cmo' => isset($cmoUser) ? $cmoUser->id : '',
                    'notes_by_qa' => $data['notes_by_qa'] ?? '',
                    'approve_by_qa' => true,
                ];
            } else if($data['userType'] == User::CMO) {
                $input = [
                    'notes_by_cmo' => $data['notes_by_cmo'] ?? '',
                    'approve_by_cmo' => true,
                ];
            }

            $response = $this->associateFormsRepo->update($input, $associatedForm->id);
        }

        return $this->sendResponse($response, __('messages.flash.approved'));
    }

    //Display the uploaded form image with the two fields
    public function displayDonorSuitabilityForm($associate_id)
    {
        $associatedForm = AssociateForms::with('media')->find($associate_id);
        return view('screening.suitability_form.donor_suitability_form', compact('associatedForm'));
    }

    // approve the form with adding the notes
    public function approveDonorSuitabilityForm(Request $request, $associate_id) 
    {
        $data = $request->all();
        if($data) {
            $associatedForm = AssociateForms::with('media')->find($associate_id);
            $qaUser = getQAUser();

            if(!$associatedForm) {
                Flash::error(__('messages.flash.something_went_wrong'));
                return redirect(route('admin.dashboard'));
            } else {
                if(getLogInUser()->hasRole('cmo')) {
                    $input = [
                        'suitability_approve_by_cmo' => true,
                        'suitability_send_to_qa' => isset($qaUser) ? $qaUser->id : '',
                        'suitability_notes_by_cmo' => $data['notes_by_cmo'],
                    ];
                }

                if(getLogInUser()->hasRole('qa')) {
                    $input = [
                        'suitability_approve_by_qa' => true,
                        'suitability_notes_by_qa' => $data['notes_by_qa'],
                    ];

                    $donorId = getDonorId(null, $associatedForm->visitId);
                    if($donorId) {
                        $this->donorRepository->updateDonorStatus($donorId->donor_id, null, null);
                    }
                }

                $response = $this->associateFormsRepo->update($input, $associatedForm->id);

                Flash::success(__('messages.flash.donor_suitability_form_approved'));
                return redirect(route('admin.dashboard'));
            }
        } else {
            Flash::error(__('messages.flash.something_went_wrong'));
            return redirect(route('admin.dashboard'));
        }
    }
}
