<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFormsRequest;
use App\Http\Requests\UpdateFormsRequest;
use Illuminate\Http\Request;
use App\Models\Forms;
use App\Models\Role;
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

    public function formupload()
    {
        // echo "formupload";
        return view('forms.formupload');
    }

    public function uploadformsubmite(Request $request)
    {
        $request->validate([
            'form' => 'required', // Adjust the max file size as needed
        ]);

        // Check if the request has a file
        if ($request->hasFile('form')) {
            // Get the file from the request
            $file = $request->file('form');

            // Generate a unique filename based on the current timestamp and file extension
            $fileName = time().'.'.$file->getClientOriginalExtension();

            // Define the destination path within the public directory
            $destinationPath = public_path('/form');

            // Move the uploaded file to the destination path with the generated filename
            $file->move($destinationPath, $fileName);

            // You can also get the original name, size, etc. of the file if needed
            $originalName = $file->getClientOriginalName();
            // $fileSize = $file->getSize();

            // Add your logic to save the file path or perform any additional actions
            // For example, you might save the file path in the database
            // YourModel::create(['file_path' => $destinationPath.'/'.$fileName, 'original_name' => $originalName, 'file_size' => $fileSize]);

            $forms = new Forms;
            $forms->form_name = $request->input('formName');
            $forms->form_id = $request->input('formId');
            $forms->type = $request->input('formType');
            $forms->upload_form_name = $fileName;
            $forms->upload_type = '1';
            $forms->status = '1';
            $forms->save();

            // Return a response or redirect as needed
            return redirect()->back()->with('success', 'File uploaded successfully!');
        }

        // If no file was provided, handle the error accordingly
        return redirect()->back()->with('error', 'No file provided for upload.');
    }

    public function old_forms() {
        return view('forms.old_forms');
    }

    public function index() {
        $data = Forms::latest()->get();
        return view('forms.index', compact('data'));
    }

    public function create() {
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();
        return view('forms.create', compact('status', 'users'));
    }

    public function store(CreateFormsRequest $request) {
        $input = $request->all();
        $input['status']='active';
        $input['qr_code']=$input['form_id'].'.svg';
        $input['form_data']=$_POST['form_data'];
       
        $this->formsRepository->store($input);
        Flash::success(__('messages.flash.forms_create'));
        return redirect(route('forms.index'));
    }

    public function apiStore(CreateFormsRequest $request) {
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
    
    public function show($id, $visitId = '') {
        $form = Forms::where('id', $id)->first();
        $formId = $id;

        // if(empty($form)) {
        //     $form = Forms::where('id', $visitId)->first();
        // }

        if(!empty($form)) {
            return view('forms.show', compact('form','formId', 'visitId'));
        } else {
            return 'No Form found!';
        }
    }
    
    public function showSingle($id) {
        $form = Forms::find($id);
        $formId = $id;
        if(!empty($form)) {
            return view('forms.show', compact('form','formId'));
        } else {
            return 'No Form found!';
        }        
    }

    public function show1(Forms $form) {
        echo $form->id;die;
        // $formId = $form->id;
        // $form = Forms::findOrFail($form['id']);
        // return view('forms.show', compact('form','formId'));
    }

    public function showTask(Forms $form, $taskId) {
        $form = Forms::findOrFail($form['id']);
        return view('forms.show', compact('form', 'taskId'));
    }

    public function showEquipmentTask(Forms $form, $equipment) {
        $form = Forms::findOrFail($form['id']);
        return view('forms.showequipmentform', compact('form', 'taskId'));
    }

    public function showTraining(Forms $form, $trainingId) {
        $form = Forms::findOrFail($form['id']);
        return view('forms.show', compact('form', 'trainingId'));
    }

    public function apiEdit($id, Forms $form) {
        $formData = $form->find($id);
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();
        return response()->json(compact('formData', 'status', 'users'));
    }

    public function edit(Forms $form) {
        $status = $this->formsRepository->getStatus();
        $users = $this->formsRepository->getUsers();
        return view('forms.edit', compact('form', 'status', 'users'));
    }

    public function accessby($id) {
        $roles = Role::select('*')
                ->where('name','nurse')
                ->orwhere('name','doctor')
                ->orwhere('name','phlebotomist')
                ->orwhere('name','qa')
                ->orwhere('name','management')
                ->get();
                
        $formData = Forms::select('accessBy')->where('id', $id)->first();
        return view('forms.accessby', compact('id','roles','formData'));
    }

    public function accessbyupdate(Request $request) {
        $formId = $request->input('formId');
        $roles = implode(',', $request->input('roles'));
        $form = Forms::find($formId);
        $form->update(['accessBy' => $roles]);
        return redirect(route('forms.index'));
    }
    
    public function apiUpdate($id, UpdateFormsRequest $request, Forms $forms) {
        $formData = $forms->find($id);
        $request['type'] =  $request['form_type'];
        unset($request['form_type']);
        $this->formsRepository->update($request->all(), $formData->id);
        Flash::success(__('messages.flash.equipment_update'));
        return response()->json([
            'status' => true,
            'message' => __('messages.flash.equipment_update'),
            'redirect_to' => route('forms.index')
        ], 200);
    }

    public function update(UpdateFormsRequest $request, Forms $forms) {
        $this->formsRepository->update($request->all(), $forms->id);
        Flash::success(__('messages.flash.equipment_update'));
        return redirect(route('forms.index'));
    }

    public function destroy(Forms $form) {
        $form->delete();
        return $this->sendSuccess(__('messages.flash.form_delete'));
    }

    public function changeFormsStatus(Request $request) {
        $status = Forms::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);
        return $this->sendResponse($status, __('messages.flash.status_update'));
    }
    
    public function regenerateQRCode(Request $request) {
        $this->formsRepository->regenerateQRCode($request->id);
        return $this->sendResponse(true, 'QRCode Regerated successfully ');
    }

    public function searchForms(Request $request) {
        return view('forms.search');
    }

    public function searchFormsContent(Request $request) {
        $search = $request->search;
        $data = Forms::where('form_data', 'like', '%'.$search.'%')->get();
        return response()->json(compact('data'));
    }
}