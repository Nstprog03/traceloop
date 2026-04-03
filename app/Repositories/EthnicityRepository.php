<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\Doctor;
use App\Models\Ethnicity;
 
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class EthnicityRepository
 *
 * @version August 2, 2021, 12:09 pm UTC
 */
class EthnicityRepository extends AppBaseController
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

            $input['name'] = str_replace(',', '', $input['name']);
            $input['status'] = (isset($input['status'])) ? 1 : 0;
            $services = Ethnicity::create($input);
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
            $input['name'] = str_replace(',', '', $input['name']);
            $input['status'] = (isset($input['status'])) ? 1 : 0;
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
}
