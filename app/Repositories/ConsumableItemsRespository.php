<?php

namespace App\Repositories;

use App\Models\ConsumableItems;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class ConsumableItemsRespository
*/
class ConsumableItemsRespository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'fields',
        'number',
        'in_use',
        'total_received',
        'current',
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
        return ConsumableItems::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $consumableItems = ConsumableItems::create($input);

            DB::commit();

            return $consumableItems;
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

            if($consumableItems = ConsumableItems::find($id)) {
                $consumableItems->update($input);
            }

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @return mixed
    */
    public function getPhlebotomyfields()
    {
        return [
            'needle_lot_number' => 'Needle',
            'AC_lot_number' => 'AC',
            'saline_lot_number' => 'Saline',
            'fenwal_kit_lot_number' => 'Fenwal kit',
            'bottle_lot_number' => 'Bottle',
            'refractrol_(a)_lot_number' => 'Refractrol (A)',
            'refractrol_(n)_lot_number' => 'Refractrol (N)',
            'refractrol_(h)_lot_number' => 'Refractrol (H)',
            'hematacheck_(n)_lot_number' => 'Hematacheck (N)',
            'hematacheck_(a)_lot_number' => 'Hematacheck (A)',
            'hematacheck_(h)_lot_number' => 'Hematacheck (H)',
            'test_1_lot_number' => 'Test 1',
        ];
    }
}
