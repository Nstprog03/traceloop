<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\Doctor;
use App\Models\ScreeningVisitor;
use App\Models\Ethnicity;
use App\Models\Language;
use App\Models\Allergies;
use Illuminate\Support\Facades\Storage;
 
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class ScreeningVisitorRepository
 *
 * @version August 2, 2021, 12:09 pm UTC
 */
class ScreeningVisitorRepository extends AppBaseController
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
    public function store(array $input): bool
    {
        try {

            DB::beginTransaction();
            $donorID =  strtoupper(ScreeningVisitor::generateScreeningVisitorUniqueId());
            $createScreeningVisitor=[
            "salution"=> $input['salution'],
            "first_name"=> $input['first_name'],
            "middle_name"=> $input['middle_name'],
            "last_name"=> $input['last_name'],
            "email"=> $input['email'],
            "phone"=> $input['phone'],
            "gender"=> $input['gender'],
            "date_of_birth"=> $input['date_of_birth'],
            "address"=> $input['address'],
            "city"=> $input['city'],
            "state"=> $input['state'],
            "country"=> $input['country'],
            "zip"=> $input['zip'],
            "ethnicity_id"=> $input['ethnicity_id'],
            "language_id"=> $input['language_id'],
            "donor_program_id"=> $input['donor_program_id'],
            "doc_type"=> $input['doc_type'],
            "note"=> $input['note'],
            "city"=> $input['city'],
            "state"=> $input['state'],
            "country"=> $input['country'],
            "address1"=> $input['address1'],
            "nddr_status"=> $input['nddr_status'],
            "nddr_data"=> $input['nddr_data'],
            "ssn_passport_number"=> $input['ssn_passport_number'],
            "donorID"=>$donorID,
            "doucment"=> strtolower($donorID)."doc.png",
            "image"=> strtolower($donorID)."img.png",
            ];

            $donor = ScreeningVisitor::create($createScreeningVisitor);
            
            $image = $input['image'];
            $doucment = $input['doucment'];
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $data = substr($image, strpos($image, ',') + 1);
                $data = base64_decode($data);
                Storage::disk('local')->put($createScreeningVisitor['image'], $data);
            }
            if (preg_match('/^data:image\/(\w+);base64,/', $doucment)) {
                $data = substr($doucment, strpos($doucment, ',') + 1);
                $data = base64_decode($data);
                Storage::disk('local')->put($createScreeningVisitor['doucment'], $data);
            }
            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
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
        try {
            DB::beginTransaction();
            
            $service->update($input);
            

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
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
    public function getScreeningVisitorprogram(){
        return ScreeningVisitorProgram::where('status','1')->get()->pluck('name', 'id');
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
     
}
