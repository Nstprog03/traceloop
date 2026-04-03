<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\Donor;
use App\Models\SampleInventory;
use App\Models\PhlebotomyScreening;
use Illuminate\Support\Facades\Storage;
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class SampleInventoryRepository
 *
 * @version July 13, 2023, 14:20 pm IST
 */
class SampleInventoryRepository extends AppBaseController
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'donor_id',
        'phlebotomy_screenings_id',
        'status',
        'sample_type',
        'collected_volume',
        'actual_volume',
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
        return SampleInventory::class;
    }

    /**
     * @param  array  $input
     * @return bool
     */
    public function store(array $input): bool
    {
        try {

            DB::beginTransaction();

            $sampleInventories = SampleInventory::create($input);

            DB::commit();

            return $sampleInventories;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param $input
     * @param  int  $id
     * @return bool
     */
    public function update($input, $id): bool
    {
        try {
            DB::beginTransaction();
            
            if($sampleInventories = SampleInventory::find($id)) {
                $sampleInventories->update($input);
            }

            DB::commit();

            return $sampleInventories;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    public function updateSampleInventoryStatus($donorId, $status = null)
    {
        try {
            $res = SampleInventory::where('donor_id', $donorId)->first();
            
            if($res) {

                DB::beginTransaction();

                if(trim($status) == "positive"){
                    $status = SampleInventory::DEFER;
                } elseif(trim($status) == "negative") {
                    $status = SampleInventory::QUALIFIED;
                } else {
                    $status = SampleInventory::APPLICANT;
                }

                $res->status = $status;
                $res->save();

                DB::commit();

                return true;
            } else {
                return null;
            }
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
     
}
