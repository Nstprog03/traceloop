<?php

namespace App\Repositories;

use App\Models\PhysicalNotesType;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class PhysicalNoteTypeRepository
*/
class PhysicalNoteTypeRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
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
        return PhysicalNotesType::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $physicalNoteType = PhysicalNotesType::create($input);

            DB::commit();

            return $physicalNoteType;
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

            if($physicalNoteType = PhysicalNotesType::find($id)) {
                $physicalNoteType->update($input);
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
    public function getNotesType($pluck = false)
    {
        if($pluck) {
            $notesType = PhysicalNotesType::pluck('name', 'id');
        } else {
            $notesType = PhysicalNotesType::get();
        }
        
        return $notesType;
    }
}
