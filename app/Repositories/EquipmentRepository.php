<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\Forms;
use App\Models\User;
use App\Models\Equipment;
use App\Models\EquipmentType;
use App\Models\EquipmentField;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class EquipmentRepository
 *
 * @version August 6, 2021, 10:17 am UTC
 */
class EquipmentRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'type',
        'certification_date',
        'expiration',
        'assign_to',
        'station_type',
        'status',
        'equipment_reason',
        'series_number',
        'model_number',
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable() {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model() {
        return Equipment::class;
    }

    /**
     * @return mixed
     */
    public function getStatus() {
        return [ 'active' => 'Active', 'deactive' => 'Deactive' ];
    }

    /**
     * @return mixed
     */
    public function getStationType() {
        return [
            'kiosk_questionairre' => ' Kiosk Questionairre',
            'medical_screening' => 'Medical Screening',
            'physical_screening' => 'Physical Screening',
            'phlebotomy_screening' => 'Phlebotomy Screening'
        ];
    }

    /**
     * @return mixed
     */
    public function getFrequencies() {
        return [
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
            'every_three_month' => 'Quarterly',
            'twice_a_year' => 'Bi Annual',
            'every_two_years' => 'Semi Annual',
        ];
    }

    /**
     * @return mixed
    */
    public function getWeekdays() {
        return [
            'sunday' => 'Sunday',
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
        ];
    }

    /**
     * @return mixed
    */
    public function getscheduleActivityStatuses()
    {
        return [
            '1' => 'Pass',
            '0' => 'Fail',
        ];
    }

    /**
     * @return mixed
     */
    public function getForms()
    {
        $forms = Forms::orderBy('id','DESC')->pluck('form_name', 'id');
        
        return $forms;
    }

    /**
     * @return mixed
     */
    public function getEquipments()
    {
        $equipments = Equipment::orderBy('id','DESC')->pluck('name', 'id');
        
        return $equipments;
    }

    public function getEquipmentType()
    {
        $equipments = EquipmentType::orderBy('id','DESC')->pluck('name', 'id');

        return $equipments;
    }

    /**
     * @return mixed
     */
    public function getUsers()
    {
        $users = User::whereHas('roles', function($q){
            return $q->where('roles.name', '!=', 'clinic_admin');
        })->pluck('email', 'id');
        
        return $users;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input) {
        try {
            DB::beginTransaction();

            $equipment = Equipment::create($input);
            EquipmentType::where('name', $input['type'])->increment('sequence');
            $uploadedDocuments = [];
            for ($i = 1; $i <= 6; $i++) {
                $documentKey = 'document_' . $i;

                if (isset($input[$documentKey]) && $input[$documentKey] instanceof \Illuminate\Http\UploadedFile) {
                    $uploadedFile = $input[$documentKey];
                    $destinationPath = public_path('equipment');
                    $filename = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move($destinationPath, $filename);

                    // Save file name to the database
                    $uploadedDocuments[$documentKey] = $filename;
                }
            }

            // Update equipment record with document filenames
            $equipment->update($uploadedDocuments);
            DB::commit();
            // die;
            return $equipment;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param  array  $input
     * @param  int  $id
     * @return bool
     */
    public function update($input, $id)
    {
        try {
            DB::beginTransaction();

            if($equipment = Equipment::find($id)) {
                
                $equipment->update($input);
                $uploadedDocuments = [];
                for ($i = 1; $i <= 6; $i++) {
                    $documentKey = 'document_' . $i;

                    // Check if a new file has been provided for the document
                    if (isset($input[$documentKey]) && $input[$documentKey] instanceof \Illuminate\Http\UploadedFile) {
                        $uploadedFile = $input[$documentKey];
                        $destinationPath = public_path('equipment');
                        $filename = time() . '_' . $uploadedFile->getClientOriginalName();
                        $uploadedFile->move($destinationPath, $filename);

                        // Save file name to the database
                        $uploadedDocuments[$documentKey] = $filename;
                    }
                }

                // Update equipment record with document filenames if new files were provided
                if (!empty($uploadedDocuments)) {
                    $equipment->update($uploadedDocuments);
                } 
            }

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function getRoleList(){
        $all_role = Role::orderBy('id','ASC')->pluck('display_name', 'id as role_id');

        return $all_role;
    }

}
