<?php

namespace App\Repositories;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\PhysicalMedicationDetails;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class PhysicalMedicationDetailsRepository
*/
class PhysicalMedicationDetailsRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'visitId',
        'medication',
        'dosage',
        'frequency',
        'start_date',
        'end_date',
        'followup_date',
        'deferral_type',
        'comments',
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
        return PhysicalMedicationDetails::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $medicationDetail = PhysicalMedicationDetails::create($input);

            DB::commit();

            return $medicationDetail;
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

            if($medicationDetail = PhysicalMedicationDetails::find($id)) {
                $medicationDetail->update($input);    
            }
            DB::commit();

            return $medicationDetail;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
