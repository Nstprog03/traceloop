<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class CityRepository
 *
 * @version July 31, 2021, 7:41 am UTC
 */
class DashboardRepository
{
    //admin
    /**
     * @return array
     */
    public function getData()
    {
        $data['patients'] = User::orderBy('created_at', 'DESC')->paginate(5);
        $data['totalDoctorCount'] = User::toBase()->whereType(User::DOCTOR)->where('status', User::ACTIVE)->count();
        $data['totalPatientCount'] = User::toBase()->whereType(User::PATIENT)->count();
        $data['todayAppointmentCount'] = 0;
        $data['totalRegisteredPatientCount'] = User::toBase()->whereType(User::PATIENT)->whereRaw('Date(created_at) = CURDATE()')->count();
        $data['servicesArr'] = [];
        $data['serviceCategoriesArr'] = [];

        return $data;
    }
}
