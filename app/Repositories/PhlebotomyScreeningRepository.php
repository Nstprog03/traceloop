<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\PhlebotomyScreening;
use App\Models\Donor;
use Illuminate\Support\Facades\Storage;
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class PhlebotomyScreeningRepository
 *
 * @version July 12, 2023
 */
class PhlebotomyScreeningRepository extends AppBaseController
{
    /**
     * @var array
     */
    protected $fieldSearchable = [];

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
        return PhlebotomyScreening::class;
    }

    public function updatePhlebotomySampleStatus($visitId, $status = null)
    {
        try {
            $response = PhlebotomyScreening::where('visitId',$visitId)->first();
            if($response) {
                DB::beginTransaction();

                if(trim($status) == "positive"){
                    $sample_status = PhlebotomyScreening::POSITIVE;
                } elseif(trim($status) == "negative") {
                    $sample_status = PhlebotomyScreening::NEGATIVE;
                } elseif(trim($status) == "destroyed") {
                    $sample_status = PhlebotomyScreening::DESTROYED;
                } elseif(trim($status) == "on_hold") {
                    $sample_status = PhlebotomyScreening::ON_HOLD;
                } else {
                    $sample_status = PhlebotomyScreening::PENDING;
                }
                
                $response->sample_status = $sample_status;

                $response->save();

                DB::commit();

                return $response;
            } else {
                return null;
            }
        } catch (Exception $e) {
            DB::rollBack();
            \Log::alert($e->getMessage());
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    // update the sample status as must destroy
    public function updatePhlebotomyStatus($visitId)
    {
        try {
            $response = PhlebotomyScreening::where('visitId', $visitId)->first();
            if($response) {
                DB::beginTransaction();

                $response->sample_status = PhlebotomyScreening::PENDING;

                $response->save();

                DB::commit();

                return $response;
            } else {
                return null;
            }
        } catch (Exception $e) {
            DB::rollBack();
            \Log::alert($e->getMessage());
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
     
}
