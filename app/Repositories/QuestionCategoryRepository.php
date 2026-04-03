<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Models\QuestionCategory;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Str;
/**
 * Class QuestionCategoryRepository
 *
 * @version August 6, 2021, 10:17 am UTC
 */
class QuestionCategoryRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'slug',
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
        return QuestionCategory::class;
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return [ 'active' => 'Active', 'deactive' => 'Deactive' ];
    }

    /**
     * @return mixed
     */
    public function getNextSequence()
    {
        $max = $this->model->max('sequence') ?? 0;
        return $max + 1;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $input['slug'] = Str::of($input['name'])->slug('-');
            $questionCategory = QuestionCategory::create($input);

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

            $questionCategory = QuestionCategory::find($id);
            $questionCategory->update($input);

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
