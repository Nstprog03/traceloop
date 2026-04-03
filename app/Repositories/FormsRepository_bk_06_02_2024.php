<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Models\Forms;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

/**
 * Class FormsRepository
 *
 * @version August 6, 2021, 10:17 am UTC
 */
class FormsRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'form_id',
        'form_name',
        'form_data',
        'type',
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
        return Forms::class;
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return [ 1 => 'Active', 0 => 'Disabled' ];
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
    public function store($input)
    {
        // Storage::disk('local')->put($createDonor['doucment'], $data);
        try {
            DB::beginTransaction();
            $formURL = url('/')."/forms/form/".$input['form_id'];
            $qrcode = QrCode::size(500)
            ->format('svg')
            ->margin(1)
            ->generate($formURL,public_path('uploads/'.$input['form_id'].'.svg'));
            $equipment = Forms::create($input);


            DB::commit();

            return true;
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

            if(Forms::find($id)) { 
                $res = Forms::where(['id'=>$id])->update([
                    'form_name'=>$input['form_name'],
                    'form_data'=>$input['form_data'],
                    'type'=>$input['type'],

                ]);    
                DB::commit();
            }


            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function regenerateQRCode($id){

        try {
            DB::beginTransaction();
            if($id =="ALL") {
                // dd($id);
                $forms = Forms::get();
                foreach ($forms as $value) {
                    Forms::where(['form_id'=>$value->form_id])->update(['qr_code'=>$value->form_id.'.svg']);
                    $formURL = url('/')."/forms/form/".$value->form_id;
                    $qrcode = QrCode::size(500)
                    ->format('svg')
                    ->margin(1)
                    ->generate($formURL,public_path('uploads/'.$value->form_id.'.svg'));
                    DB::commit();
                }
                return true;
            } else {

                if($equipment = Forms::where('form_id',$id)->first()) {
                    
                    $equipment->update(['form_id'=>$id,'qr_cdoe'=>$id.'.svg']);
                    $formURL = url('/')."/forms/form/".$id;
                    $qrcode = QrCode::size(500)
                    ->format('svg')
                    ->margin(1)
                    ->generate($formURL,public_path('uploads/'.$id.'.svg'));
                    
                }
                
                DB::commit();
                
                return true;
            }
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
