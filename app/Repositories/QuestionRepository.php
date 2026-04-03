<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\QuestionField;
use App\Models\Forms;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class QuestionRepository
 *
 * @version August 6, 2021, 10:17 am UTC
 */
class QuestionRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'question',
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
        return Question::class;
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
     * @return mixed
     */
    public function saveFormFields($question_id, $fields)
    {
        // store multi fields
        if($fields && is_array($fields)
        ) {
            foreach($fields as $field) {
                $pattern = preg_quote('#$%^&*()+=-[]\';,./{}|\":<>?~', '#');
                $name = preg_replace('/[\ _]+/i','_', preg_replace("#[{$pattern}]#",' ',strtolower($field['input'])) );
                QuestionField::updateOrCreate([
                    'slug'          => $field['slug'],
                    'name'          => $name,
                    'question_id'   =>  $question_id,
                ], $field);
            }
        }
    }

    /**
     * @return mixed
     */
    public function getTypes()
    {
        return [ 
            'text'      => 'text',
            'yesNo'     => 'yesNo',
            'select'    => 'select',
            'radio'     => 'radio',
            'checkbox'  => 'checkbox',
            'number'    => 'number',
            'email'     => 'email',
            'password'  => 'password',
            'search'    => 'search',
            'url'       => 'url',
            'tel'       => 'tel',
            'date'      => 'date',
            'time'      => 'time',
            'range'     => 'range',
            'color'     => 'color', 
        ];
    }

    /**
     * @return mixed
     */
    public function getCategories()
    {
        return QuestionCategory::where('status', 'active')->get()->pluck('name', 'id');
    }

    /**
     * @return mixed
     */
    public function getForms()
    {
        return Forms::where('status', 'active')->get()->pluck('form_name', 'id');
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            if($question = Question::create($input)) {
                $fields = isset($input['fields']) ? $input['fields'] : [];

                $this->saveFormFields($question->id, $fields);    
            }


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

            if($question = Question::find($id)) {
                
                $question->update($input);
                
                $fields = isset($input['fields']) ? $input['fields'] : [];

                $this->saveFormFields($question->id, $fields);    
            }

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
