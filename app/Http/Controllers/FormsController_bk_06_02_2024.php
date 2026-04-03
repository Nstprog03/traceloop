<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFormsRequest;
use App\Http\Requests\UpdateFormsRequest;
use Illuminate\Http\Request;
use App\Models\Forms;
use App\Repositories\FormsRepository;
use Flash;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class FormsController extends AppBaseController
{
    /** @var FormsRepository */
    private $formsRepository;

    public function __construct(FormsRepository $formsRepo)
    {
        $this->formsRepository = $formsRepo;
    }

    /**
     * Display a listing of the Equipment.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('forms.index');
    }

    /**
     * Show the form for creating a new Equipment.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();

        return view('forms.create', compact('status', 'users'));
    }

    /**
     * Store a newly created Equipment in storage.
     *
     * @param  CreateFormsRequest  $request
     * @return Application|Redirector|RedirectResponse
     */
    public function store(CreateFormsRequest $request)
    {
        $input = $request->all();
        $input['status']='active';
        $input['qr_code']=$input['form_id'].'.svg';
        $input['form_data']=$_POST['form_data'];
       
        $this->formsRepository->store($input);

        Flash::success(__('messages.flash.forms_create'));

        return redirect(route('forms.index'));
    }

    /**
     * Store a newly created Equipment in storage.
     *
     * @param  CreateFormsRequest  $request
     * @return Application|Redirector|RedirectResponse
     */
    public function apiStore(CreateFormsRequest $request)
    {
        $input = $request->all();

        $input['status'] = 1;
        $input['qr_code'] = $request['form_id'].'.svg';
        $input['form_data'] = $request['form_data'];

        $this->formsRepository->store($input);

        Flash::success(__('messages.flash.forms_create'));

        return response()->json([
            'status' => true,
            'message' => __('messages.flash.forms_create'),
            'redirect_to' => route('forms.index')
        ], 200);
    }

    /**
     * @param  Forms  $forms
     * @return Application|Factory|View
     */
    public function show(Forms $form)
    {
        // echo "CJ";die;
        $form = Forms::findOrFail($form['id']);
        return view('forms.show', compact('form'));
    }

    /**
     * Show the form for editing the specified Forms.
     *
     * @param  Forms  $forms
     * @return Application|Factory|View
     */
    public function apiEdit($id, Forms $form)
    {
        // echo "CJEDIT";die;
        $formData = $form->find($id);
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();

        return response()->json(compact('formData', 'status', 'users'));
    }

    /**
     * Show the form for editing the specified Forms.
     *
     * @param  Forms  $forms
     * @return Application|Factory|View
     */
    public function edit(Forms $form)
    {
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();

        return view('forms.edit', compact('form', 'status', 'users'));
    }

    /**
     * Update the specified Equipment in storage.
     *
     * @param  UpdateFormsRequest  $request
     * @param  Forms  $forms
     * @return Application|RedirectResponse|Redirector
     */
    public function apiUpdate($id, UpdateFormsRequest $request, Forms $forms)
    {
        // echo "updateCJ";die;
        $formData = $forms->find($id);
        $request['type'] =  $request['form_type'];
        $this->formsRepository->update($request->all(), $formData->id);

        Flash::success(__('messages.flash.equipment_update'));

        return response()->json([
            'status' => true,
            'message' => __('messages.flash.equipment_update'),
            'redirect_to' => route('forms.index')
        ], 200);
    }

    /**
     * Update the specified Equipment in storage.
     *
     * @param  UpdateFormsRequest  $request
     * @param  Forms  $forms
     * @return Application|RedirectResponse|Redirector
     */
    public function update(UpdateFormsRequest $request, Forms $forms)
    {
        $this->formsRepository->update($request->all(), $forms->id);

        Flash::success(__('messages.flash.equipment_update'));

        return redirect(route('forms.index'));
    }

    /**
     * Remove the specified Equipment from storage.
     *
     * @param  Forms  $forms
     * @return JsonResponse
     */
    public function destroy(Forms $form)
    {
        $form->delete();

        return $this->sendSuccess(__('messages.flash.form_delete'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function changeFormsStatus(Request $request)
    {
        $status = Forms::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);

        return $this->sendResponse($status, __('messages.flash.status_update'));
    }
    
    /**
     * @param  Request  $request
     * @return mixed
     */
    public function regenerateQRCode(Request $request)
    {
        $this->formsRepository->regenerateQRCode($request->id);

        return $this->sendResponse(true, 'QRCode Regerated successfully ');
    }
}
