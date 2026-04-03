<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\Manifest;
use App\Models\ManifestDetails;
use Illuminate\Support\Facades\Storage;
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class ManifestDetailsRepository
 *
 * @version June 30, 2023, 4:30 AM UTC
 */
class ManifestDetailsRepository extends AppBaseController
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'visitId',
        'scanned_count',
        'remain_count',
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
        return ManifestDetails::class;
    }

    /**
     * @param  array  $input
     * @return bool
     */
    public function store(array $input): bool
    {
        try {

            DB::beginTransaction();

            $createManifestDetails = [
                "visitId"=> $input['visitId'],
                "manifest_id"=> $input['manifest_id'],
                "scanned_count"=> $input['scanned_count'],
                "remain_count"=> $input['remain_count'],
                "ucn"=> $input['ucn'],
                "donor_name"=> $input['donor_name'],
            ];

            $manifestDetails = ManifestDetails::create($createManifestDetails);

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param $input
     * @param $manifestDetails
     * @return bool
     */
    public function update($input, $manifestDetails): bool
    {
        try {
            DB::beginTransaction();
            
            $manifestDetails->update($input);
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
