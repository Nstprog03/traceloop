<?php

namespace App\Repositories;

use App\Http\Controllers\AppBaseController;
use App\Models\Manifest;
use Illuminate\Support\Facades\Storage;
use DB;
use Exception;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class ManifestRepository
 *
 * @version June 29, 2023, 12:11 pm UTC
 */
class ManifestRepository extends AppBaseController
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'manifest_number',
        'status',
        'target_shipped_date',
        'bill_of_lading',
        'destination',
        'total_donors_count',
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
        return Manifest::class;
    }

    /**
     * @param  array  $input
     * @return bool
     */
    public function store(array $input): bool
    {
        try {

            DB::beginTransaction();

            $createManifest = [
                "total_donors_count"=> $input['total_donors_count'],
                "manifest_number"=> strtoupper($input['manifest']),
                "destination"=> $input['destination'],
                "target_shipped_date"=> $input['target_ship_date'],
                "bill_of_lading"=> $input['bill_of_lading'],
                "status"=> $input['status']
            ];

            $donor = Manifest::create($createManifest);

            DB::commit();

            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param $input
     * @param $manifest
     * @return bool
     */
    public function update($input, $manifest): bool
    {
        try {
            DB::beginTransaction();
            
            $manifest->update($input);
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
    public function getDestinations()
    {
        return [
            'NGI' => 'NGI',
        ];
    }

    /**
     * @return mixed
     */
    public function getSampleTypes()
    {
        return [
            '1' => 'VMT',
            '2' => 'NAT',
            '3' => 'ATYA',
            '4' => 'SPE',
            '5' => 'BACKUP',
        ];
    }
}
