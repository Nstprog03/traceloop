<?php

namespace App\Repositories;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\PhysicalScreening;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class PhysicalScreeningRepository
*/
class PhysicalScreeningRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'donor_walk',
        'pupils',
        'former_ears_nose_throat',
        'palpate_scalp',
        'palpate_lymph',
        'rashes',
        'heart_sounds',
        'lungs_upper',
        'upper_quadrants',
        'palpate_abdomen',
        'palpate_liver_spleen',
        'inspect_ankles',
        'review_flip_chart',
        'general_appearance',
        'neurological',
        'psychiatric',
        'donor_walk_note',
        'pupils_note',
        'former_ears_nose_throat_note',
        'palpate_scalp_note',
        'palpate_lymph_note',
        'rashes_note',
        'heart_sounds_note',
        'lungs_upper_note',
        'upper_quadrants_note',
        'palpate_abdomen_note',
        'palpate_liver_spleen_note',
        'inspect_ankles_note',
        'review_flip_chart_note',
        'general_appearance_note',
        'neurological_note',
        'psychiatric_note',
        'visitId',
        'status',
        'payment_account',
        'package_number',
        'ucn',
        'is_inspector_present',
        'is_donor_suitability',
        'medication_status',
        'approve_by_doctor',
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
        return PhysicalScreening::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $physicalScreening = PhysicalScreening::create($input);

            DB::commit();

            return $physicalScreening;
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

            if($physicalScreening = PhysicalScreening::find($id)) {
                $physicalScreening->update($input);    
            }
            DB::commit();

            return $physicalScreening;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
