<?php

namespace App\Repositories;

use App\Models\WhitelistedIp;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * Class WhitelistedIpRepository
 *
*/
class WhitelistedIpRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'ip_address',
        'status',
    ];

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return [ '1' => 'Active', '0' => 'Deactive' ];
    }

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
        return WhitelistedIp::class;
    }

    /**
     * @param $input
     * @return bool
     */
    public function store($input)
    {
        try {
            DB::beginTransaction();

            $whitelistedIp = WhitelistedIp::create($input);
            
            DB::commit();

            return $whitelistedIp;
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

            if($whitelistedIp = WhitelistedIp::find($id)) {
                $whitelistedIp->update($input);
            }

            DB::commit();

            return $whitelistedIp;
        } catch (Exception $e) {
            DB::rollBack();
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }
}
