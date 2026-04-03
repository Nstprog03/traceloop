<?php

namespace App\Http\Controllers;

use App\Models\QueueStatus;
use Flash;
use Illuminate\Http\Request;
use App\Models\ConsumableItems;
use App\Models\ConsumableItemsList;
use App\Models\FieldsList;
use App\Models\ScheduleActivities;
use App\Models\MedicalScreening;
use App\Models\Equipment;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Redirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use App\Repositories\ConsumableItemsRespository;
use Illuminate\Support\Facades\File;

class ConsumableItemsInventoryController extends AppBaseController
{
    /** @var ConsumableItemsRespository */
    private $consumableItemsRepo;

    public function __construct(ConsumableItemsRespository $consumableItemsRepo)
    {
        $this->consumableItemsRepo = $consumableItemsRepo;
    }

    function deleteImage($path) {
        if (File::exists($path)) {
            File::delete($path); // Delete the file
            return true;
        } else {
            return false;
        }
    }
    
    /*
        Delete additional images
    */
    public function deleteImages(Request $request) {
        $column = $request->column_id;
        $editID = $request->editID;
        $data = ConsumableItems::find($editID);
        
        $path = public_path('consumable_documents/' . $data[$column]);
        $response = array();
        $isDelete = $this->deleteImage($path);

        // Check if the file exists
        if ($isDelete == true) {
            $dataArray = [
                $column => null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->consumableItemsRepo->update($dataArray, $editID);
            
            $response['status'] = 'success';
            $response['message'] = "Image $data[$column] deleted successfully.";
        } else {
            $response['status'] = 'error';
            $response['message'] = "Image $data[$column] not found.";
        }
        return response()->json($response);
    }

    /**
     * Display a listing of the consumable items.
    */

    public function increaseSublot(Request $request) {
        $id = $request->id;
        $record = ConsumableItems::find($id);
        if(!empty($record)) {
            $existingValue = $record->sublot_number ?? 0;
            $newValue = $existingValue + 1;
            if($newValue <= $record->total_received) {
                $sublot_expire_date = date('Y-m-d', strtotime('+14 days'));
                // $record->update(['sublot_number' => $newValue, 'sublot_expire_date' => $sublot_expire_date, 'equipment_fail_number' => 0]);
                $record->update(['sublot_number' => $newValue, 'sublot_expire_date' => $sublot_expire_date]);
            }
            
            $existingCurrent = $record->current ?? 0;
            $newCurrent = $existingCurrent - 1;
            if($newCurrent >= 0) {
                $record->update(['current' => $newCurrent]);
            }

            if($record->current == 0) {
                $statusCode = 500;
            } else {
                $statusCode = 200;
            }

            $record->sublot_open = 1;
            $record->save();

            return response()->json(['statusCode' => $statusCode, 'newValue' => $newValue]);
        }
    }

    public function sublotclose(Request $request)
    {
        $id = $request->input('rowId'); // Assuming the ID is passed as 'id' in the request

        // echo "<pre>";print_r($id); die;
        // Retrieve the record from the database
        $record = ConsumableItems::find($id);

        // Check if the record exists
        if ($record) {
            // Update the necessary fields
            $record->sublot_open = 0; // Assuming 'sublot_open' is the field you want to update
            // You can update other fields here if needed

            // Save the changes to the database
            $record->save();

            // Optionally, return a response indicating success
            return response()->json(['success' => true, 'message' => 'Sublot closed successfully']);
        } else {
            // If the record doesn't exist, return an error response
            return response()->json(['success' => false, 'message' => 'Record not found'], 404);
        }
    }

    public function index() {
        return view('consumable_items_inventory.index');
    }

    /**
     * Show the form for creating a new consumable items.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        // $fields = $this->consumableItemsRepo->getPhlebotomyfields();
        $fields = FieldsList::select('*')->where('type','consumable_items_list')->get();
        // echo "<pre>";print_r($fields);die;
        return view('consumable_items_inventory.create', compact('fields'));
    }

    /**
     * Store a newly created consumable items in storage.
     *
     * @return Application|Redirector|RedirectResponse
     */
    public function store(Request $request)
    {
        $input = $request->all();
        // echo "<pre>";
        // print_r($input['document_1']);die;
        if($input) {
            // echo "CJ";
            // die;
            // $data = [
            //     'fields' => $input['fields'],
            //     'number' => $input['number'],
            //     'total_received' => $input['total_received'],
            //     'current' => $input['total_received'],
            // ];
            // $input['fields'] = 'Needle';

            $data['manifest_image'] = null; // Initialize manifest_image
            $data['document_1'] = null; // Initialize document_1

            if ($input['fields'] == 'Needle') {
                $fieldsValue = 'needle_lot_number';
            }
            elseif ($input['fields'] == 'AC') {
                $fieldsValue = 'AC_lot_number';
            }
            elseif ($input['fields'] == 'Saline') {
                $fieldsValue = 'saline_lot_number';
            }
            elseif ($input['fields'] == 'Fenwal kit') {
                $fieldsValue = 'fenwal_kit_lot_number';
            }
            elseif ($input['fields'] == 'Bottle') {
                $fieldsValue = 'bottle_lot_number';
            }elseif ($input['fields'] == 'Refractrol (A)' || $input['fields'] == 'Refractrol (N)' || $input['fields'] == 'Refractrol (H)' || $input['fields'] == 'Hematacheck (N)' || $input['fields'] == 'Hematacheck (A)' || $input['fields'] == 'Hematacheck (H)' || $input['fields'] == 'Test 1') {
                // Add more conditions as needed
                $fieldsValue = strtolower(str_replace(' ', '_', $input['fields'])) . '_lot_number';
            } else {
                // Default case if none of the above conditions match
                $fieldsValue = '';
            }

            
            if ($request->hasFile('manifest_image')) {
                $uploadedFile = $request->file('manifest_image');

                // Generate a 5-digit random number
                $randomNumber = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);

                // Original filename without extension
                $originalFilename = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);

                // Concatenate the random number, original filename, and extension to create a unique file name
                $fileName = $fieldsValue . '_' . $randomNumber . '_' . $originalFilename . '.' . $uploadedFile->getClientOriginalExtension();

                // Save the file to public/uploads/manifest_images folder
                $filePath = $uploadedFile->storeAs('uploads/manifest_images', $fileName, 'public');
                

                // Add the file path to your data array
                $data['manifest_image'] = $filePath;
            }

            $fileName_document_1 = null;
            $fileName_document_2 = null;
            $fileName_document_3 = null;
            $fileName_document_4 = null;
            $fileName_document_5 = null;
            
            if(isset($input['document_1']) && !empty($input['document_1'])) {

                $file = $input['document_1'];
                $fileName_document_1 = 'document_1'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_1);
                $originalName = $file->getClientOriginalName();
            }

            if(isset($input['document_2']) && !empty($input['document_2'])) {
                $file = $input['document_2'];
                $fileName_document_2 = 'document_2'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_2);
                $originalName = $file->getClientOriginalName();
            }

            if(isset($input['document_3']) && !empty($input['document_3'])) {
                $file = $input['document_3'];
                $fileName_document_3 = 'document_3'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_3);
                $originalName = $file->getClientOriginalName();
            }

            if(isset($input['document_4']) && !empty($input['document_4'])) {
                $file = $input['document_4'];
                $fileName_document_4 = 'document_4'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_4);
                $originalName = $file->getClientOriginalName();
            }

            if(isset($input['document_5']) && !empty($input['document_5'])) {
                $file = $input['document_5'];
                $fileName_document_5 = 'document_5'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_5);
                $originalName = $file->getClientOriginalName();
            }
            // die;
            // $documentKeys = ['document_1', 'document_2', 'document_3', 'document_4', 'document_5'];

            // foreach ($documentKeys as $documentKey) {
            //     if ($request->hasFile($documentKey)) {
            //         $uploadedFile = $request->file($documentKey);

            //         // Generate a unique filename using the current timestamp and original filename
            //         $filename = time() . '_' . $uploadedFile->getClientOriginalName();

            //         // Move the uploaded file to the public/consumable_documents folder
            //         $uploadedFile->move(public_path('equipment'), $filename);

            //         // Save the file name to the $uploadedDocuments array
            //         $uploadedDocuments[$documentKey] = $filename;
            //     }
            // }

            // foreach ($documentKeys as $documentKey) {
            //     if (isset($uploadedDocuments[$documentKey])) {
            //         $data[$documentKey] = $uploadedDocuments[$documentKey];
            //     }
            // }
            // echo "CJ";
            // $data['manifest_image'];
            // $data['document_1'];
            // die;


            $consumableItems = ConsumableItems::select('id','number','fields','current')
                            ->where('number', $input['number'])
                            ->where('fields', $fieldsValue)
                            ->first();
            // echo "<pre>";print_r($consumableItems);
            // die;

            if ($consumableItems) {

                $current = $consumableItems->current + $input['total_received'];

                $consumableItems = ConsumableItems::find($consumableItems->id);
                $consumableItems->update([
                    'current' => $current,
                    'expiry_date' => $input['expiry_date'],
                ]);
                return redirect()->route('consumable-items-inventory.index')->with('success', 'Consumable Items added successfully');
                
            }
            else{
                $data = ConsumableItems::where('fields', $input['fields'])->where('in_use', 1)->first();
            
                $in_use = 1;
                if(!$data) {
                    $consumableItem = ConsumableItems::where('fields', $input['fields'])->first();
                    if($consumableItem) {
                        if($input['in_use'] == true) {
                            $in_use = 1;
                        }
                        if($input['in_use'] == false) {
                            $in_use = 0;
                        }
                    } else {
                    }
                } else {
                    if($input['in_use'] === 'true') {
                        // $updateData = [
                        //     'in_use' => 1,
                        //     'fields' => $input['fields'] ?? '',
                        // ];
                        // ConsumableItems::where('id', $input['id'])->update($updateData);
                    }
                    if($input['in_use'] === 'false') {
                        $in_use = 0;
                    }
                }
                
                $data = [
                    'fields' => $fieldsValue,
                    'number' => $input['number'],
                    'min_value' => $input['min_value'],
                    'max_value' => $input['max_value'],
                    'cost' => $input['cost'],
                    'total_received' => $input['total_received'],
                    'current' => $input['total_received'],
                    'note' => $input['note'],
                    'expiry_date' => $input['expiry_date'],
                    'manifest_image' => isset($data['manifest_image']) ? $data['manifest_image'] : null,
                    'document_1' => $fileName_document_1,
                    'document_2' => $fileName_document_2,
                    'document_3' => $fileName_document_3,
                    'document_4' => $fileName_document_4,
                    'document_5' => $fileName_document_5,
                    'in_use' => $in_use
                    
                ];
                // $data = array_merge($data, $uploadedDocuments);
            }
            
            $consumableItem = $this->consumableItemsRepo->store($data);
            $lastInsertedId = $consumableItem->id;

            // ScheduleActivities::create([
            //     'activity_name' => 'Lot Temporal Tracking for FIFO FORM',
            // ]);

            // die;
            Flash::success(__('messages.flash.consumable_items_create'));
        } else {
            
            Flash::error(__('messages.flash.something_went_wrong'));
        }
        return redirect(route('consumable-items-inventory.index'));
    }

    /**
     * Show the form for editing the specified consumable items.
     *
     * @param  ConsumableItems $consumableItems
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $consumableItems = ConsumableItems::find($id);
        // $fields = $this->consumableItemsRepo->getPhlebotomyfields();
        $fields = FieldsList::select('*')->where('type','consumable_items_list')->get();
        // echo "<pre>";print_r($consumableItems);die;
        return view('consumable_items_inventory.edit', compact('consumableItems', 'fields'));
    }

    /**
     * Update the specified consumable items in storage.
     *
     * @param  UpdateEquipmentRequest  $request
     * @param  ConsumableItems $consumableItems
     * @return Application|RedirectResponse|Redirector
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();
        $data = ConsumableItems::find($id);
        
        if($input) {
            $this->consumableItemsRepo->update($input, $id);

            if(isset($input['manifest_image'])) {
                if(isset($input['manifest_image'])){
                    $this->deleteImage(public_path('uploads/manifest_images/' . $data['manifest_image']));
                }
                $file = $input['manifest_image'];
                $faleName_menifest_image = 'manifest_image'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('uploads/manifest_images/');
                $file->move($destinationPath, $faleName_menifest_image);
                $data = [
                    'manifest_image' => 'manifest_images/'.$faleName_menifest_image,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }
            if(isset($input['document_1'])) {
                if(isset($data['document_1'])){
                    $this->deleteImage(public_path('consumable_documents/' . $data['document_1']));
                }
                $file = $input['document_1'];
                $fileName_document_1 = 'document_1'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_1);
                $originalName = $file->getClientOriginalName();
                $data = [
                    'document_1' => $fileName_document_1,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }
            if(isset($input['document_2'])) {
                if(isset($data['document_2'])){
                    $this->deleteImage(public_path('consumable_documents/' . $data['document_2']));
                }
                $file = $input['document_2'];
                $fileName_document_2 = 'document_2'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_2);
                $originalName = $file->getClientOriginalName();
                $data = [
                    'document_2' => $fileName_document_2,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }
            if(isset($input['document_3'])) {
                if(isset($data['document_3'])){
                    $this->deleteImage(public_path('consumable_documents/' . $data['document_3']));
                }
                $file = $input['document_3'];
                $fileName_document_3 = 'document_3'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_3);
                $originalName = $file->getClientOriginalName();
                $data = [
                    'document_3' => $fileName_document_3,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }
            if(isset($input['document_4'])) {
                if(isset($data['document_4'])){
                    $this->deleteImage(public_path('consumable_documents/' . $data['document_4']));
                }
                $file = $input['document_4'];
                $fileName_document_4 = 'document_4'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_4);
                $originalName = $file->getClientOriginalName();
                $data = [
                    'document_4' => $fileName_document_4,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }
            if(isset($input['document_5'])) {
                if(isset($data['document_5'])){
                    $this->deleteImage(public_path('consumable_documents/' . $data['document_5']));
                }
                $file = $input['document_5'];
                $fileName_document_5 = 'document_5'.'_'.time().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('/consumable_documents');
                $file->move($destinationPath, $fileName_document_5);
                $originalName = $file->getClientOriginalName();
                $data = [
                    'document_5' => $fileName_document_5,
                ];
                $this->consumableItemsRepo->update($data, $id);
            }

            Flash::success(__('messages.flash.consumable_items_update'));
        } else {
            Flash::error(__('messages.flash.something_went_wrong'));
        }

        return redirect(route('consumable-items-inventory.index'));
    }

    /**
     * Remove the specified consumable items from storage.
     *
     * @param  ConsumableItems $consumableItems
     * @return JsonResponse
    */
    public function destroy($id)
    {
        $data = ConsumableItems::find($id);
        $data->delete();

        return $this->sendSuccess(__('messages.flash.consumable_items_delete'));
    }

    /**
     * verify the IN_USE consumable items fields from storage and decrease the value by 1 of current field and also the validation for the bleedlabel with the UCN number.
     *
    */
    public function verifyFields(Request $request)
    {
        try {
            $input = $request->all();
            // echo "<pre>";print_r($input);die;
            if($input) {
                //check the validation for the bleedlabel with the UCN number
                if($input['fields'] === 'bleedlabel') {
                    $visitId = $input['visitId'];
                    $data = MedicalScreening::where('visitId', $visitId)->where('ucn', $input['value'])->first();
                    if($data) {
                        return $this->sendSuccess('The Bleed label number is valid');
                    } else {
                        return $this->sendError('The Bleed label number is not valid. Please try again with the new number.', 200);
                    }
                } else {
                    //check the validation for the all lot input fields
                    $data = ConsumableItems::where('fields', $input['fields'])->where('number', $input['value'])->where('in_use', 1)->first();
                    if($data) {
                        if($data->current > 0) {
                            // decrease the current value by 1
                            $updateData = [
                                'current' => $data->current - 1,
                            ];
                            $this->consumableItemsRepo->update($updateData, $data->id);
                            QueueStatus::where('visitId', $input['visitId'])->update(['stage' => 'phlebotomy', 'status' => 11]);
                            return $this->sendSuccess('You can used this lot');
                        } else {
                            return $this->sendError('The lot limit has been reached please choose another lot', 200);
                        }
                    } else {
                        return $this->sendError('This lot not In USE', 200);
                    }
                }
            } else {
                return $this->sendError('Something went wrong', 500);
            }
        } catch(\Exception $e) {
            return $this->sendError($e->getMessage(), 500);
        }
    }

    // allow admin to use lots manually
    public function addInUseLotsManually(Request $request)
    {
        $input = $request->all();
        if($input) {
            $data = ConsumableItems::where('fields', $input['fields'])->where('in_use', 1)->first();
            
            if(!$data) {
                $consumableItem = ConsumableItems::find($input['id']);
                if($consumableItem) {
                    if($input['in_use'] == true) {
                        $updateData = [
                            'in_use' => 1,
                            'fields' => $input['fields'] ?? '',
                        ];
                        $this->consumableItemsRepo->update($updateData, $consumableItem->id);
                        return $this->sendSuccess('You can used this lot');
                    }
                    if($input['in_use'] == false) {
                        $updateData = [
                            'in_use' => 0,
                            'sublot_open' => '0',
                            'fields' => $input['fields'] ?? '',
                        ];
                        $this->consumableItemsRepo->update($updateData, $consumableItem->id);
                        return $this->sendSuccess('This lot is disabled');
                    }
                } else {
                    return $this->sendError('Something went wrong!', 200);
                }
            } else {
                if($input['in_use'] === 'true') {
                    return $this->sendError('Please release the in used lots, after you select the new one', 200);
                    // $updateData = [
                    //     'in_use' => 1,
                    //     'fields' => $input['fields'] ?? '',
                    // ];
                    // ConsumableItems::where('id', $input['id'])->update($updateData);
                }
                if($input['in_use'] === 'false') {
                    $updateData = [
                        'in_use' => 0,
                        'sublot_open' => '0',
                        'fields' => $input['fields'] ?? '',
                    ];
                    ConsumableItems::where('id', $input['id'])->update($updateData);
                }
                return $this->sendError('Please release the in used lots, after you select the new one', 200);
            }
        }
    }
}