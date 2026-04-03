<?php

namespace App\Repositories;

use App\Models\AssociateForms;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class AssociateFormsRepository
 */
class AssociateFormsRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'collection_event_id',
        'collection_exception_id',
        'form_id',
        'send_to_nurse',
        'send_to_qa',
        'send_to_cmo',
        'suitability_send_to_qa',
        'suitability_send_to_cmo',
        'form_status',
        'notes_by_nurse',
        'notes_by_qa',
        'notes_by_cmo',
        'approve_by_nurse',
        'approve_by_qa',
        'approve_by_cmo',
        'suitability_notes_by_qa',
        'suitability_notes_by_cmo',
        'suitability_approve_by_qa',
        'suitability_approve_by_cmo',
        'sutaibility_form_status',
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
        return AssociateForms::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $associate_forms = AssociateForms::create($input);

            if ((! empty($input['file']))) {
                $associate_forms->clearMediaCollection(AssociateForms::ASSOCIATE_FORM);
                $associate_forms->media()->delete();
                $associate_forms->addMedia($input['file'])->toMediaCollection(AssociateForms::ASSOCIATE_FORM, config('app.media_disc'));
            }

            DB::commit();

            return $associate_forms;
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

            if($associate_form = AssociateForms::find($id)) {
                $associate_form->update($input);

                if ((! empty($input['file']))) {
                    $associate_form->clearMediaCollection(AssociateForms::ASSOCIATE_FORM);
                    $associate_form->media()->delete();
                    $associate_form->addMedia($input['file'])->toMediaCollection(AssociateForms::ASSOCIATE_FORM, config('app.media_disc'));
                }
            }

            DB::commit();

            return $associate_form;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
