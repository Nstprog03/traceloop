<?php

namespace App\Http\Controllers;

use App\Models\Forms;
use App\Models\AssociateForms;
use App\Models\FormSubmission;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Repositories\AssociateFormsRepository;

class FormSubmissionController extends Controller
{
    /** @var FormSubmission */
    private $formSubmission;

    /** @var AssociateFormsRepository */
    private $associateFormsRepo;

    public function __construct(FormSubmission $FormSubmission, AssociateFormsRepository $associateFormsRepository)
    {
        $this->formSubmission = $FormSubmission;
        $this->associateFormsRepo = $associateFormsRepository;
    }

    /**
     * Display a listing of the Equipment.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        $submissions = FormSubmission::query()
            ->select('form_submissions.*', 'forms.form_name as form_name', 'forms.form_id as form_id', 'screening_visitors.donor_id') // Alias the form_name field
            ->join('forms', 'form_submissions.form_id', '=', 'forms.id')
            ->join('screening_visitors', 'screening_visitors.visitId', '=', 'form_submissions.visit_id')
            ->get();
        return view('forms.submissions.index', compact('submissions'));
    }

    /**
     * @param  Forms  $forms
     * @return Application|Factory|View
     */
    public function show($id = null, $form_id = null, $associate_form_id = null)
    {
        if($form_id) {
            $submission = FormSubmission::where('form_id', $form_id)->orderBy('created_at', 'DESC')->first();
        } else {
            $submission = FormSubmission::findOrFail($id);
        }
        if($associate_form_id) {
            $associatedForm = AssociateForms::with('collectionExceptions')->find($associate_form_id);
            if($associatedForm !== null) {
                $donor = getDonorId(null, $associatedForm->visitId);
                $donorName = $donor->donor->salution . ' ' . $donor->donor->first_name . ' ' . $donor->donor->middle_name . ' ' .  $donor->donor->last_name;
            } else {
                $donorName = null;
            }
        } else {
            $associatedForm = null;
            $donorName = '';
        }
        return view('forms.submissions.show', compact( 'submission','associate_form_id', 'associatedForm', 'donorName'));
    }

    public function load($id = null, $form_id = null, $associate_form_id = null)
    {
        if($form_id) {
            $submission = FormSubmission::where('form_id', $form_id)->orderBy('created_at', 'DESC')->first();
        } else {
            $submission = FormSubmission::findOrFail($id);
        }
        if($associate_form_id) {
            $associatedForm = AssociateForms::with('collectionExceptions')->find($associate_form_id);
            if($associatedForm !== null) {
                $donor = getDonorId(null, $associatedForm->visitId);
                $donorName = $donor->donor->salution . ' ' . $donor->donor->first_name . ' ' . $donor->donor->middle_name . ' ' .  $donor->donor->last_name;
            } else {
                $donorName = null;
            }
        } else {
            $associatedForm = null;
            $donorName = '';
        }
        return view('forms.submissions.load', compact( 'submission','associate_form_id', 'associatedForm', 'donorName'));
    }


}
