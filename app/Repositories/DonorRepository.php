<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\DonorController;
use App\Models\CheckIn;
use App\Models\Doctor;
use App\Models\Donor;
use App\Models\DonorCollection;
use App\Models\DonorSampleMaster;
use App\Models\Ethnicity;
use App\Models\InventoryForDonor;
use App\Models\Language;
use App\Models\DonorProgram;
use App\Models\PhlebotomyScreening;
use App\Models\PhysicalScreening;
use App\Models\Submition;
use App\Models\MedicalScreening;
use App\Models\BarcodeSequence;
use App\Models\Allergies;
use App\Models\DonorAllergies;
use App\Models\ScreeningVisitor;
use App\Models\QueueStatus;
use Auth;
use Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Storage;
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class DonorRepository
 *
 * @version August 2, 2021, 12:09 pm UTC
 */
class DonorRepository extends AppBaseController
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'status',
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Service::class;
    }

    /**
     * @param  array  $input
     * @return bool
     */
    public function random_create_donor($stages, $donorid = '')
    {
        DB::beginTransaction();

        try {
            
            $imagePath = public_path('assets/images/default_donor.jpeg'); 

            if (!File::exists($imagePath)) {
                return response()->json(['error' => 'Default image not found'], 404);
            }

            $extension = pathinfo($imagePath, PATHINFO_EXTENSION);

            // Generate a unique filename
            $imageName = time() . '.' . $extension;

            // Define the primary destination path
            $destinationPath = public_path('uploads/donor-faces');

            // Ensure the destination directory exists
            File::ensureDirectoryExists($destinationPath, 0755, true);

            // Copy the image to the primary destination
            $newImagePath = $destinationPath . '/' . $imageName;
            File::copy($imagePath, $newImagePath);

            // Define additional paths
            $destinationPathSecond = public_path('donor');
            $destinationPathThird = public_path('../../home/faceidimage');

            // Check if $destinationPathThird exists, otherwise adjust
            if (!File::isDirectory($destinationPathThird)) {
                $destinationPathThird = public_path('../../faceidimage');
            }

            // Ensure additional directories exist
            File::ensureDirectoryExists($destinationPathSecond, 0755, true);
            File::ensureDirectoryExists($destinationPathThird, 0755, true);

            // Copy the image to additional locations
            File::copy($newImagePath, $destinationPathSecond . '/' . $imageName);
            File::copy($newImagePath, $destinationPathThird . '/' . $imageName);

            $first_name = $this->generateRandomString();
            $middle_name = $this->generateRandomString();
            $last_name = $this->generateRandomString();
            $email = strtolower($first_name . '.' . $last_name . '@test.com');
            
            $donorID = strtoupper(Donor::generateDonorUniqueId());
            $createDonor = [
                "first_name" => 'test' . $first_name,
                "middle_name" => 'test' . $middle_name,
                "last_name" => 'test' . $last_name,
                "email" => 'test' . $email,
                "status" => '1',
                "phone" => '(415) 676-7676',
                "gender" => '1',
                "date_of_birth" => '1998-01-01',
                "address" => 'test',
                "street_no" => '12',
                "street_name" => 'test',
                "city" => 'test',
                "state" => 'test',
                "country" => 'test',
                "zip" => '12345',
                "ethnicity_id" => '3',
                "language_id" => '1',
                "donor_program_id" => '1',
                "doc_type" => 'SSN',
                "note" => '',
                "ssn_passport_number" => '123456789',
                "marketing_campaign" => 'test',
                "donorID" => $donorID,
                "doucment" => strtolower($donorID) . "doc.png",
                "image" => $imageName, // Assuming a default image if $imagename is not set
            ];

            if(!empty($donorid)){

                // Condition for new donors with < 200mL donation and return after > 7 days
                // dd($donor->donor_status);
                $donor = Donor::where('id', $donorid)->first();

                $isOneDayBefore = CheckIn::where('donor_id', $donorid)
                ->where('created_at', '>=', Carbon::now()->subDay()) // Check if created_at is within the last 24 hours
                ->where('fields_list_id', 14)
                ->latest()
                ->first();
                
                if($isOneDayBefore) {
                    echo json_encode(['type' => 'error', 'message' => 'Unable to chckin donor. 1 day in between donations is required']);
                    die;
                    // return response()->json();
                }
            }
            else{
                $donor = Donor::create($createDonor);
            }
            
            $visitId = generateVisitId();
            
            $visit_datetime = date('Y-m-d h:i:s');
            ScreeningVisitor::create([
                'donor_id'          =>  $donor->id,
                'visitId'           =>  $visitId,
                'visit_datetime'    =>  $visit_datetime,
                'status'            =>  1,
                'current_index'     =>  -1,
                'slug'              =>  QueueStatus::KIOSK_STAGE,
            ]);

            QueueStatus::create([
                'stage'             =>  QueueStatus::KIOSK_STAGE,
                'status'            => QueueStatus::PENDING_KIOSK_STAGE,
                'visitId'           =>  $visitId,
                'visit_datetime'    =>  $visit_datetime,
                'donor_id'          =>  $donor ? $donor->id : null,
            ]);
            DonorController::storeDummyCheckIn(14,$donor->id);
            // die;
            DB::commit();
            if(in_array('Kisok',$stages) || in_array('Medical',$stages) || in_array('Physical',$stages) || in_array('Phlebotomy',$stages)){
                $existingdonor = $donorid;
                $this->generateRandomKisok($donor->id,$visitId, $existingdonor);
            }
            if(in_array('Medical',$stages) || in_array('Physical',$stages) || in_array('Phlebotomy',$stages)){
                $this->generateRandomMedical($donor->id,$visitId);
            }
            if(in_array('Physical',$stages) || in_array('Phlebotomy',$stages)){
                $this->generateRandomPhysical($donor->id,$visitId);
            }
            if(in_array('Phlebotomy',$stages)){
                $this->generateRandomPhlebotomy($donor->id,$visitId);
            }
            echo json_encode(['type' => 'success', 'message' => 'Donor Created']);
            die;
            // return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function generateRandomKisok($donorId,$visitId, $existingdonor)
    {
        if(!empty($existingdonor)){
            return;
        }
        $lastScreeningVisitorId = Submition::max('screening_visitor_id');
        
        if ($lastScreeningVisitorId === null) {
            return "No records found to duplicate.";
        }
    
        
        $records = Submition::where('screening_visitor_id', $lastScreeningVisitorId)->get();
        if ($records->isEmpty()) {
            return "No records found for the given screening_visitor_id.";
        }
    
        $newRecords = $records->map(function ($record) use($donorId) {
            $newRecord = $record->replicate(); // Clone the record
            $newRecord->screening_visitor_id = $donorId; // Increment the ID
            return $newRecord->toArray();
        });
        // dd($newRecords);
    
        Submition::insert($newRecords->toArray());
        ScreeningVisitor::where('visitId',$visitId)->update([
            'slug'              =>  QueueStatus::MEDICAL_SCREENING_STAGE,
        ]);

        QueueStatus::where('visitId',$visitId)->update([
            'stage'             =>  QueueStatus::MEDICAL_SCREENING_STAGE,
            'status'            => QueueStatus::PENDING_MEDICAL_SCREENING_STAGE,
        ]);
        // $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        // $charactersLength = strlen($characters);
        // $randomString = '';
        // for ($i = 0; $i < $length; $i++) {
        //     $randomString .= $characters[rand(0, $charactersLength - 1)];
        // }
        // return $randomString;
    }
    public function generateRandomMedical($donorId,$visitId)
    {
        $record = MedicalScreening::whereNotNull('ucn')->latest()->first();
        $newRecord = $record->replicate();
        $barcode_sequence_data = BarcodeSequence::select('*')->orderBy('id','desc')->first();
        $barcode_last_number = $barcode_sequence_data->last_number;

        
        $barcode_sequence_all_data = BarcodeSequence::select('*')
        ->where('visitId',$visitId)
                                    ->orderBy('id','desc')
                                    ->first();
        if ($barcode_sequence_all_data == "" || is_null($barcode_sequence_all_data)) {
            $barcodeSequence = new BarcodeSequence;
            $barcodeSequence->last_number = ++$barcode_last_number;
            $barcodeSequence->visitId =$visitId;
            $barcodeSequence->save();
            $newRecord->ucn_barcode = $barcodeSequence->last_number;
        }

        
        
        $modifiedCode = "SHB".$barcode_last_number;
        
        $newRecord->visitId = $visitId;
        $newRecord->user_id = Auth::user()->id;
        $newRecord->ucn = $modifiedCode;

        $newRecord->save();

        ScreeningVisitor::where('visitId',$visitId)->update([
            'slug'              =>  QueueStatus::PHYSICAL_STAGE,
        ]);

        QueueStatus::where('visitId',$visitId)->update([
            'stage'             =>  QueueStatus::PHYSICAL_STAGE,
            'status'            => QueueStatus::PENDING_PHYSICAL_STAGE,
        ]);
    }

    public function generateRandomPhysical($donorId,$visitId)
    {
        $record = PhysicalScreening::whereNotNull(['donor_walk', 'rashes', 'heart_sounds'])->latest()->first();
        $newRecord = $record->replicate();

        $newRecord->visitId = $visitId;

        $newRecord->save();

        ScreeningVisitor::where('visitId',$visitId)->update([
            'slug'              =>  QueueStatus::PHLEBOTOMY_STAGE,
        ]);

        QueueStatus::where('visitId',$visitId)->update([
            'stage'             =>  QueueStatus::PHLEBOTOMY_STAGE,
            'status'            => QueueStatus::PENDING_PHLEBOTOMY_STAGE,
        ]);
    }

    public function generateRandomPhlebotomy($donorId,$visitId)
    {
        $fetchMedical = MedicalScreening::where('visitId', $visitId)->first();
        $record = PhlebotomyScreening::whereNotNull(['metadata', 'phebotomist_name', 'disconnect_name'])->latest()->first();
        $collection = DonorCollection::whereNotNull(['saline_lot_number', 'plasma_container', 'fenwal_kit', 'bottle'])->latest()->first();
        $newRecord = $record->replicate();

        $newRecord->visitId = $visitId;
        unset($newRecord->bleedlabel);
        $newRecord->bleedLabel = $fetchMedical->ucn;

        $newRecord->save();

        $newcollection = $collection->replicate();

        $newcollection->visitId = $visitId;
        $newcollection->donor_id = $donorId;

        $newcollection->save();
        
        $MedicalSc = MedicalScreening::where('visitId',$visitId)->first();
        InventoryForDonor::updateOrCreate(['donorId' => $donorId, 'ucn' => $MedicalSc->ucn], [
            'ucn' => $MedicalSc->ucn,
            'caseNumber' => '',
            'collectionDate' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
            'totalVolumn' => $newcollection->actual_volume,
            'donorId' => $donorId,
            'visitId' => $visitId,
            'unitStatus' => 'Applicant',
            'hazardous' => 1,
        ]);

        $screening_visitor = ScreeningVisitor::with('donor')->where('visitId', $visitId)->first();
        // dd($visitId);
        // $fetchScreeningAll = ScreeningVisitor::where('donor_id', $screening_visitor->donor->id)->get()->count();
        // if($fetchScreeningAll == 2){
        //     Donor::where('id', $screening_visitor->donor->id)->update(['donor_status' => 'Qualfied']);
        //     InventoryForDonor::where('donorId', $screening_visitor->donor->id)->update(['unitStatus' => 'Qualfied']);
        // }

        // DonorSampleMaster::firstOrCreate([
        //     'type' => '1',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ],[
        //     'sample_id'=>'VAT'.time(),
        //     'type'=>'1',
        //     'collection_date'=>date('Y-m-d H:i:s'),
        //     'ucn'=>$fetchMedical->ucn,
        //     'creation_order'=>'1',
        //     'status'=>'0',
        //     'visitId'=>$visitId,
        // ]);
        // DonorSampleMaster::firstOrCreate([
        //     'type' => '2',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ],[
        //     'sample_id'=>'NAT'.time(),
        //     'type'=>'2',
        //     'collection_date'=>date('Y-m-d H:i:s'),
        //     'ucn'=>$fetchMedical->ucn,
        //     'creation_order'=>'2',
        //     'status'=>'0',
        //     'visitId'=>$visitId,
        // ]);
        // DonorSampleMaster::firstOrCreate([
        //     'type' => '5',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ],[
        //     'sample_id'=>'BACKUP'.time(),
        //     'type'=>'5',
        //     'collection_date'=>date('Y-m-d H:i:s'),
        //     'ucn'=>$fetchMedical->ucn,
        //     'creation_order'=>'3',
        //     'status'=>'0',
        //     'visitId'=>$visitId,
        // ]);

        // // If first time donor or 3 years passed
        // DonorSampleMaster::firstOrCreate([
        //     'type' => '3',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ], [
        //     'sample_id' => 'ATYA' . time(),
        //     'collection_date' => date('Y-m-d H:i:s'),
        //     'creation_order' => '4',
        //     'status' => '0',
        //     'type' => '3',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ]);

        // // If first time donor  or 6 months passed
        // DonorSampleMaster::firstOrCreate([
        //     'type' => '4',
        //     'ucn' => $fetchMedical->ucn,
        //     'visitId' => $visitId,
        // ], [
        //     'sample_id' => 'SPE' . time(),
        //     'collection_date' => date('Y-m-d H:i:s'),
        //     'creation_order' => '5',
        //     'status' => '1',
        // ]);

        ScreeningVisitor::where('visitId',$visitId)->update([
            'slug'              =>  QueueStatus::PHLEBOTOMY_STAGE,
        ]);

        QueueStatus::where('visitId',$visitId)->update([
            'stage'             =>  QueueStatus::PHLEBOTOMY_STAGE,
            'status'            => QueueStatus::COMPLETED_PHLEBOTOMY_STAGE,
        ]);
    }

    private function generateRandomString($length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }


    public function store(array $input): bool
    {
        // echo "<pre>";
        // print_r($input['image']);
        // die;
        try {

            if (isset($input['image']) && !empty($input['image'])) {

                $image = $input['image'];

                // Generate a unique filename based on the current timestamp and file extension
                $imagename = time().'.'.$image->getClientOriginalExtension();

                // Define the destination path within the public directory
                $destinationPath = public_path('/uploads/donor-faces');

                // Move the uploaded image to the destination path with the generated filename
                $image->move($destinationPath, $imagename);

                // Define additional paths
                $destinationPathSecond = public_path('/donor');
                $destinationPathThird = public_path('../../home/faceidimage');

                // Check if $destinationPathThird exists, otherwise adjust the path
                if (!is_dir($destinationPathThird)) {
                    $destinationPathThird = public_path('../../faceidimage');
                }

                // Copy the uploaded image to the additional paths
                copy($destinationPath . '/' . $imagename, $destinationPathSecond . '/' . $imagename);
                copy($destinationPath . '/' . $imagename, $destinationPathThird . '/' . $imagename);
            } else {
                // If 'image' key is not set or empty, set a default or do nothing depending on your requirements
                $imagename = null; // Set a default or set it to null based on your needs
            }
            DB::beginTransaction();
            $donorID =  strtoupper(Donor::generateDonorUniqueId());
            $createDonor = [
                // "salution"=> $input['salution'],
                "first_name"=> $input['first_name'],
                "middle_name"=> $input['middle_name'],
                "last_name"=> $input['last_name'],
                "email"=> $input['email'],
                "phone"=> $input['phone'],
                "gender"=> $input['gender'],
                "date_of_birth"=> $input['date_of_birth'],
                //"address"=> $input['address'],
                "street_no"=> $input['street_no'],
                "street_name"=> $input['street_name'],
                "city"=> $input['city'],
                "state"=> $input['state'],
                "country"=> $input['country'],
                "zip"=> $input['zip'],
                "ethnicity_id"=> $input['ethnicity_id'],
                "language_id"=> $input['language_id'],
                "donor_program_id"=> $input['donor_program_id'],
                "doc_type"=> $input['doc_type'],
                "note" => isset($input['note']) ? $input['note'] : '',
                "address1"=> $input['address1'],
                // "nddr_status"=> $input['nddr_status'],
                // "nddr_data"=> $input['nddr_data'],
                "ssn_passport_number"=> $input['ssn_passport_number'],
                "marketing_campaign"=> $input['marketing_campaign'],
                "donorID"=>$donorID,
                "doucment"=> strtolower($donorID)."doc.png",
                "image"=> $imagename,
                "donor_category"=> isset($input['donor_category']) ? $input['donor_category'] : '',
            ];

            $donor = Donor::create($createDonor);

            if (isset($input['allergies']) && !empty($input['allergies'])) {
                foreach($input['allergies'] as $key=>$value) {
                    DonorAllergies::create([
                        'allergy_id'=>$value,
                        'donor_id'=>$donor->id,
                    ]);
                } 
            }
            
            // $image = $input['image'];

            $doucment = $input['doucment'];
            // if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
            //     $data = substr($image, strpos($image, ',') + 1);
            //     $data = base64_decode($data);
            //     echo Storage::disk('local')->put($createDonor['image'], $data);
                

            //     // $path = Storage::disk('s3')->put('images', $data);
            //     // $path = Storage::disk('s3')->url($path);
            // }
            if (preg_match('/^data:image\/(\w+);base64,/', $doucment)) {
                $data = substr($doucment, strpos($doucment, ',') + 1);
                $data = base64_decode($data);
                Storage::disk('local')->put($createDonor['doucment'], $data);
            }
            
            $visitId = generateVisitId();
            $visit_datetime = date('Y-m-d h:i:s');
            /*ScreeningVisitor::create([
                'donor_id'          =>  $donor->id,
                'visitId'           =>  $visitId,
                'visit_datetime'    =>  $visit_datetime,
                'status'            =>  1,
                'current_index'     =>  -1,
                'slug'              =>  QueueStatus::KIOSK_STAGE,
            ]);*/

            /*QueueStatus::create([
                'stage'             =>  QueueStatus::KIOSK_STAGE,
                'status'            => QueueStatus::PENDING_KIOSK_STAGE,
                'visitId'           =>  $visitId,
                'visit_datetime'    =>  $visit_datetime,
                'donor_id'          =>  $donor ? $donor->id : null,
            ]);*/

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            // dd($e->getMessage());
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param $input
     * @param $service
     * @return bool
     */
    public function update($input, $service): bool
    {
        //try {
            DB::beginTransaction();

            if (isset($input['image']) && !empty($input['image'])) {
                // Handle uploaded image
                $image = $input['image'];
                $time = time();
        
                // Generate a unique filename based on the current timestamp and file extension
                $imagename = $time . '.' . $image->getClientOriginalExtension();
        
                // Define the destination path within the public directory
                $destinationPath = public_path('/uploads/donor-faces');
        
                // Move the uploaded image to the destination path with the generated filename
                $image->move($destinationPath, $imagename);
        
                // Define additional paths
                $destinationPathSecond = public_path('/donor');
                $destinationPathThird = public_path('../../home/faceidimage');

                // Check if $destinationPathThird exists, otherwise adjust the path
                if (!is_dir($destinationPathThird)) {
                    $destinationPathThird = public_path('../../faceidimage');
                }

                // Copy the uploaded image to the additional paths
                copy($destinationPath . '/' . $imagename, $destinationPathSecond . '/' . $imagename);
                copy($destinationPath . '/' . $imagename, $destinationPathThird . '/' . $imagename);
        
                $input['image'] = $imagename; // Store the filename
            }
            else{
                // Check if the image is a base64 string
                if (strpos($input['donor_image_base'], 'data:image/') === 0) {
                    // Handle base64 image
                    $imageData = explode(',', $input['donor_image_base'])[1]; // Get the base64 data
                    $imageData = base64_decode($imageData); // Decode the base64 data
            
                    // Generate a unique filename based on the current timestamp
                    $time = time();
                    $imagename = $time . '.png'; // Set extension as needed
            
                    // Define the destination path within the public directory
                    $destinationPath = public_path('/uploads/donor-faces');
            
                    // Save the base64 image to the destination path
                    file_put_contents($destinationPath . '/' . $imagename, $imageData);
            
                    // Define additional paths
                    $destinationPathSecond = public_path('/donor');
                    $destinationPathThird = public_path('../../home/faceidimage');

                    // Check if $destinationPathThird exists, otherwise adjust the path
                    if (!is_dir($destinationPathThird)) {
                        $destinationPathThird = public_path('../../faceidimage');
                    }

                    // Copy the uploaded image to the additional paths
                    copy($destinationPath . '/' . $imagename, $destinationPathSecond . '/' . $imagename);
                    copy($destinationPath . '/' . $imagename, $destinationPathThird . '/' . $imagename);
            
                    $input['image'] = $imagename; // Store the filename
                }
            }

            if (strpos($input['doucment'], 'data:image/') === 0) {
                // Handle base64 image
                $imageData = explode(',', $input['doucment'])[1]; // Get the base64 data
                $imageData = base64_decode($imageData); // Decode the base64 data
        
                // Generate a unique filename based on the current timestamp
                $time = time();
                $imagename = $time . '.png'; // Set extension as needed
        
                // Define the destination path within the public directory
                $destinationPath = public_path('/uploads/documents');
        
                // Save the base64 image to the destination path
                file_put_contents($destinationPath . '/' . $imagename, $imageData);
        
                // Define additional paths
                $destinationPathSecond = public_path('/donor');
                $destinationPathThird = public_path('../../home/faceidimage');

                // Check if $destinationPathThird exists, otherwise adjust the path
                if (!is_dir($destinationPathThird)) {
                    $destinationPathThird = public_path('../../faceidimage');
                }

                // Copy the uploaded image to the additional paths
                copy($destinationPath . '/' . $imagename, $destinationPathSecond . '/' . $imagename);
                copy($destinationPath . '/' . $imagename, $destinationPathThird . '/' . $imagename);
        
                $input['doucment'] = $imagename; // Store the filename
            }

            $service->update($input);
            
            DonorAllergies::where('donor_id', $service->id)->delete();

            if (isset($input['allergies'])) {
                foreach ($input['allergies'] as $allergyId) {
                    // Update or create allergy record
                    DonorAllergies::create(
                        ['donor_id' => $service->id, 'allergy_id' => $allergyId],
                        // Any additional fields to update can be included here
                    );
                }
            }            

            DB::commit();

            return true;
        /*} catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }*/
    }

    /**
     * @return array
     */
    public function prepareData()
    {

        return null;
        // $data['doctors'] = Doctor::with('user')->get()->where('user.status', true)->pluck('user.full_name', 'id');

        // return $data;
    }
    public function getEthnicity(){
        return Ethnicity::where('status','1')->get()->pluck('name', 'id');
    }
    public function getLanguage(){
        return Language::where('status','1')->get()->pluck('name', 'id');
    }
    public function getDonorprogram(){
        return DonorProgram::where('status','1')->get()->pluck('name', 'id');
    }
    public function getAllergies(){
        return Allergies::where('status','1')->get()->pluck('name', 'id');
    }
    public function getSaluation(){
        return ["mr"=>"Mr","mrs"=>"Mrs","miss"=>"Miss","ms"=>"Ms","dr"=>"Dr"];
    }
    public function getdocumentType(){
        return ["BSSN"=>"Border Crossing Number","SSN"=>"Social Security Number","CSIN"=>"Canadian Social Insurance Number"];
    }

    public function newAllergies($input)
    {
        try {
            DB::beginTransaction();
            
            $res = Allergies::create([
                'name'=>$input['name'],
                'status'=>'1',
                'created_by'=>getLogInUserId()
            ]);

            DB::commit();

            return $res;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function updateDonorStatus($id = null, $status = null, $donorId = null)
    {
        try {
            DB::beginTransaction();

            if($id != null) {
                $res = Donor::find($id);
            } elseif($donorId != null) {
                $res = Donor::where('donorID', $donorId)->first();
            }
            
            if(trim($status) == "positive" || trim($status) == "deferred"){
                $donor_status = Donor::DEFER;
            } elseif(trim($status) == "negative") {
                $donor_status = Donor::QUALIFIED;
            } else {
                $donor_status = Donor::APPLICANT;
            }

            $res->donor_status = $donor_status;
            $res->save();

            DB::commit();

            return $res;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
     
}
