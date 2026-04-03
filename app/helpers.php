<?php

use App\Models\Role;
use App\Models\Forms;
use App\Models\City;
use App\Models\Donor;
use App\Models\Currency;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\State;
use App\Models\User;
use App\Models\QueueStatus;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\ScreeningVisitor;
use App\Models\DonorSampleMaster;
use Illuminate\Support\Str;

/**
 * @return Authenticatable|null
 */
function getLogInUser()
{
    return Auth::user();
}

/**
 * @return mixed
 */
function getAppName()
{
    static $setting;
    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    return $setting['clinic_name']->value;
}

/**
 * @return mixed
 */
function getAppLogo()
{
    static $setting;
    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    return $setting['logo']->value;
}

function getAppSidebarLogo()
{
    static $setting;
    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    return $setting['sidebar_logo']->value;
}

/**
 * @return mixed
 */
function getAppFavicon()
{
    static $setting;
    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    return $setting['favicon']->value;
}

/**
 * @return int
 */
function getLogInUserId()
{
    return Auth::user()->id;
}

/**
 * @param $countryId
 * @return mixed
 */
function getStates($countryId)
{
    return State::where('country_id', $countryId)->toBase()->pluck('name', 'id')->toArray();
}

/**
 * @param $stateId
 * @return mixed
 */
function getCities($stateId)
{
    return City::where('state_id', $stateId)->pluck('name', 'id')->toArray();
}

/**
 * @return string
 */
function getDashboardURL()
{
    if(Auth::user()->type == 14) {
	return 'schedule-activity-list';
    }
    if (Auth::user()->hasRole('clinic_admin')) {
        return 'admin/dashboard';
    } else {
        if (Auth::user()->hasRole('doctor')) {
            // return 'doctors/dashboard';
            return 'admin/dashboard';
        } else {
            if (Auth::user()->hasRole('patient')) {
                return 'patients/dashboard';
            }
        }
    }

    if (Auth::user() !== null) {
        /** @var User $user */
        $user = Auth::user();
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();

        if (in_array('manage_admin_dashboard', $permissions, true)) {
            return 'admin/dashboard';
        }

        if (in_array('manage_staff', $permissions, true)) {
            return 'admin/staff';
        }

        if (in_array('manage_settings', $permissions, true)) {
            return 'admin/settings';
        }
    }

    return RouteServiceProvider::HOME;
}


function getSlotByGap($startTime, $endTime)
{
    $period = new CarbonPeriod($startTime, '15 minutes',
        $endTime); // for create use 24 hours format later change format
    $slots = [];
    foreach ($period as $item) {
        $slots[$item->format('h:i A')] = $item->format('h:i A');
    }

    return $slots;
}

function getSchedulesTimingSlot()
{
    $period = new CarbonPeriod('00:00', '15 minutes', '24:00'); // for create use 24 hours format later change format
    $slots = [];
    foreach ($period as $item) {
        $slots[$item->format('h:i A')] = $item->format('h:i A');
    }

    return $slots;
}

/**
 * @param $index
 * @return string
 */
function getBadgeColor($index)
{
    $colors = [
        'primary',
        'danger',
        'success',
        'info',
        'warning',
        'dark',
    ];

    $index = $index % 6;
    if (Auth::user()->dark_mode) {
        array_splice($colors, 5, 1);
        array_push($colors, 'bg-white');
    }

    return $colors[$index];
}

/**
 * @param $status
 * @return string
 */
function getBadgeStatusColor($status)
{
    $colors = [
        'danger',
        'primary',
        'success',
        'warning',
        'danger',
    ];

    return $colors[$status];
}

/**
 * @return string
 */
function getLoginDoctorSessionUrl(): string
{
    return DoctorSession::toBase()->whereDoctorId(getLogInUser()->doctor->id)->exists() ? route('doctors.doctor.schedule.edit') : route('doctors.doctor-sessions.create');
}

/**
 * @return string
 */
function doctorSessionActiveUrl(): string
{
    return DoctorSession::toBase()->whereDoctorId(getLogInUser()->doctor->id)->exists() ? 'doctors/doctor-schedule-edit*' : 'doctors/doctor-sessions/create*';
}

/**
 * @param $index
 * @return string
 */
function getStatusBadgeColor($index)
{
    $colors = [
        'danger',
        'primary',
        'success',
        'warning',
    ];

    $index = $index % 4;

    return $colors[$index];
}

/**
 * @param $index
 * @return string
 */
function getStatusColor($index)
{
    $colors = [
        '#F46387',
        '#399EF7',
        '#50CD89',
        '#FAC702',
    ];

    $index = $index % 4;

    return $colors[$index];
}

/**
 * @param $status
 * @return string
 */
function getStatusClassName($status)
{
    $classNames = [
        'bg-status-canceled',
        'bg-status-booked',
        'bg-status-checkIn',
        'bg-status-checkOut',
    ];

    $index = $status % 4;

    return $classNames[$index];
}

/**
 * @param $key
 * @return mixed
 */
function getSettingValue($key)
{
    static $setting;

    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    return $setting[$key]->value;
}

/**
 * @param $email
 * @return string
 */
function setEmailLowerCase($email)
{
    return strtolower($email);
}

/**
 * @return string[]
 */
function getUserLanguages()
{
    $language = User::LANGUAGES;
    asort($language);

    return $language;
}

/**
 * @return mixed
 */
function getCurrencyIcon()
{
    static $setting;

    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    static $currencies;

    if (empty($currencies)) {
        $currencies = Currency::all()->keyBy('id');
    }

    $currencyId = $setting['currency']->value;
    $currency = $currencies[$currencyId];
    $currencyIcon = $currency->currency_icon ?? '$';

    return $currencyIcon;
}

/**
 * @return HigherOrderBuilderProxy|mixed|string
 */
function getCurrencyCode()
{
    static $setting;
    if (empty($setting)) {
        $setting = Setting::all()->keyBy('key');
    }

    $currencyId = $setting['currency'];

    $currencies = Cache::get('currency', null);

    if (empty($currencies)) {
        $currency = Currency::find($currencyId)->first();
        Cache::put('currency', $currency);

        return $currency->currency_code;
    }

    return $currencies->currency_code;
}

function version()
{
    if (config('app.is_version') == 'true') {
        $composerFile = file_get_contents('../composer.json');
        $composerData = json_decode($composerFile, true);
        $currentVersion = $composerData['version'];

        return 'v'.$currentVersion;
    }
}

if (! function_exists('getNotification')) {
    function getNotification()
    {
        return Notification::whereReadAt(null)->where('user_id',
            getLogInUserId())->orderByDesc('created_at')->get();
    }
}

function getNotificationIcon($notificationFor)
{
    switch ($notificationFor) {
        case $notificationFor == Notification::CHECKOUT:
            return 'fas fa-check-square';
        case $notificationFor == Notification::PAYMENT_DONE:
            return 'fas fa-money-bill-wave';
        case $notificationFor == Notification::BOOKED:
            return 'fas fa-calendar-alt';
        case $notificationFor == Notification::CANCELED:
            return 'fas fa-calendar-times';
        case $notificationFor == Notification::REVIEW:
            return 'fas fa-star';
        case $notificationFor == Notification::LIVE_CONSULTATION:
            return 'fas fa-video';
    }
}

/**
 * @return mixed|null
 */
function checkLanguageSession()
{
    if (Session::has('languageName')) {
        return Session::get('languageName');
    } else {
        $user = getLogInUser();
        if ($user != null) {
            return $user->language;
        }
    }

    return 'en';
}

/**
 * @return mixed|null
 */
function getCurrentLanguageName()
{
    return User::LANGUAGES[checkLanguageSession()];
}

function getMonth()
{
    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep',
        10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
    ];

    return $months;
}



/**
 * @return string
 */
function getWeekDate(): string
{
    $date = Carbon::now();
    $startOfWeek = $date->startOfWeek()->subDays(1);
    $startDate = $startOfWeek->format('Y-m-d');
    $endOfWeek = $startOfWeek->addDays(6);
    $endDate = $endOfWeek->format('Y-m-d');

    return $startDate.' - '.$endDate;
}

/**
 * @param $currencies
 * @param $amount
 * @return string
 */
function getCurrencyFormat($currencies, $amount): string
{
    return moneyFormat($amount, $currencies);
}

/**
 * @param $filterArray
 * @return array
 */
function filterLangChange($filterArray): array
{
    foreach ($filterArray as $key => $value) {
        $array[$key] = __('messages.filter.'.strtolower($value));
    }

    return $array;
}


function zeroDecimalCurrencies(): array
{
    return [
        'BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF',
    ];
}

function generateVisitId() {
    return 'HVST' . time() . rand(1111,9999);
}

function getQueueStatus($visitId) {
    return QueueStatus::where('visitId', $visitId)->orderBy('id','DESC')->first();
    // return QueueStatus::where('visitId', $visitId)->whereDate('visit_datetime', date('Y-m-d'))->orderBy('id','DESC')->first();
}

function getStages() {
    return [
        QueueStatus::PENDING_KIOSK_STAGE        =>  QueueStatus::WAITING_FOR . ' ' . QueueStatus::KIOSK_STAGE,
        QueueStatus::INPROGRESS_KIOSK_STAGE     =>  'Filling '. QueueStatus::KIOSK_STAGE . ' Question',
        QueueStatus::COMPLETED_KIOSK_STAGE      =>  QueueStatus::KIOSK_STAGE . ' ' . QueueStatus::COMPLETED,

        QueueStatus::PENDING_MEDICAL_SCREENING_STAGE        =>  QueueStatus::WAITING_FOR . ' ' . QueueStatus::MEDICAL_SCREENING_STAGE,
        QueueStatus::INPROGRESS_MEDICAL_SCREENING_STAGE     =>  'Filling '. QueueStatus::MEDICAL_SCREENING_STAGE . ' Question',
        QueueStatus::COMPLETED_MEDICAL_SCREENING_STAGE      =>  QueueStatus::MEDICAL_SCREENING_STAGE . ' ' . QueueStatus::COMPLETED,

        QueueStatus::PENDING_PHYSICAL_STAGE     =>  QueueStatus::WAITING_FOR . ' ' . QueueStatus::PHYSICAL_STAGE,
        QueueStatus::INPROGRESS_PHYSICAL_STAGE  =>  'Filling '. QueueStatus::PHYSICAL_STAGE . ' Question',
        QueueStatus::COMPLETED_PHYSICAL_STAGE   =>  QueueStatus::PHYSICAL_STAGE . ' ' . QueueStatus::COMPLETED,

        QueueStatus::PENDING_PHLEBOTOMY_STAGE       =>  QueueStatus::WAITING_FOR . ' ' . QueueStatus::PHLEBOTOMY_STAGE,
        QueueStatus::INPROGRESS_PHLEBOTOMY_STAGE    =>  'Filling '. QueueStatus::PHLEBOTOMY_STAGE . ' Question',
        QueueStatus::COMPLETED_PHLEBOTOMY_STAGE     =>  QueueStatus::PHLEBOTOMY_STAGE . ' ' . QueueStatus::COMPLETED,
        
        QueueStatus::PENDING_PAYMENT_COLLECTION       =>  QueueStatus::PENDING . ' ' . QueueStatus::PAYMENT_STAGE,
        QueueStatus::INPROGRESS_PAYMENT_COLLECTION    =>  'Filling '. QueueStatus::INPROGRESS . ' Question',
        QueueStatus::COMPLETED_PAYMENT_COLLECTION     =>  QueueStatus::PAYMENT_STAGE . ' ' . QueueStatus::COMPLETED,
        QueueStatus::FILLING_PHYSICAL_CONSENT_PROGRESS => 'Filling '.QueueStatus::PHYSICAL_STAGE.' '.QueueStatus::PYSICAL_CONSENT.' Question'
    ];
}

function queueStage($n) {
    $stages = getStages();
    return isset($stages[$n]) ? $stages[$n] : '';
}

function queuePendingStage($slug) {
    switch($slug) {
        case QueueStatus::KIOSK_STAGE: return QueueStatus::PENDING_KIOSK_STAGE;
        case QueueStatus::MEDICAL_SCREENING_STAGE: return QueueStatus::PENDING_MEDICAL_SCREENING_STAGE;
        case QueueStatus::PHYSICAL_STAGE: return QueueStatus::PENDING_PHYSICAL_STAGE;
        case QueueStatus::PHLEBOTOMY_STAGE: return QueueStatus::PENDING_PHLEBOTOMY_STAGE;
    }
}


function queueInprogressStage($slug) {
    switch($slug) {
        case QueueStatus::KIOSK_STAGE: return QueueStatus::INPROGRESS_KIOSK_STAGE;
        case QueueStatus::MEDICAL_SCREENING_STAGE: return QueueStatus::INPROGRESS_MEDICAL_SCREENING_STAGE;
        case QueueStatus::PHYSICAL_STAGE: return QueueStatus::INPROGRESS_PHYSICAL_STAGE;
        case QueueStatus::PHLEBOTOMY_STAGE: return QueueStatus::INPROGRESS_PHLEBOTOMY_STAGE;
    }
}

function queueCompleteStage($slug) {
    switch($slug) {
        case QueueStatus::KIOSK_STAGE: return QueueStatus::COMPLETED_KIOSK_STAGE;
        case QueueStatus::MEDICAL_SCREENING_STAGE: return QueueStatus::COMPLETED_MEDICAL_SCREENING_STAGE;
        case QueueStatus::PHYSICAL_STAGE: return QueueStatus::COMPLETED_PHYSICAL_STAGE;
        case QueueStatus::PHLEBOTOMY_STAGE: return QueueStatus::COMPLETED_PHLEBOTOMY_STAGE;
    }
}


function getStageClassname($number) {
    $status = [
        '1'=>['class'=>'bg-info'],
        '2'=>['class'=>'bg-warning'],
        '0'=>['class'=>'bg-success'],
    ];
    return isset($status[$number%3]) ? $status[$number%3]['class'] : '-';
}

function getAssociateFormClassname($number) {
    $status = [
        '1'=>['class'=>'bg-warning'],
        '2'=>['class'=>'bg-success'],
    ];
    return isset($status[$number%3]) ? $status[$number%3]['class'] : '-';
}

function getApprovedClassname($number) {
    $status = [
        '0'=>['class'=>'bg-warning'],
        '1'=>['class'=>'bg-success'],
    ];
    return isset($status[$number%3]) ? $status[$number%3]['class'] : '-';
}

function getStationTypeName($stationType) {
    $stationTypes = [
        'kiosk_questionairre'=>['class'=>'bg-info'],
        'medical_screening'=>['class'=>'bg-primary'],
        'physical_screening' =>['class'=>'bg-warning'],
        'phlebotomy_screening'=>['class'=>'bg-success'],
    ];

    return isset($stationTypes[$stationType]) ? $stationTypes[$stationType]['class'] : '-';
}

function getSampleStatusType($sampleType) {
    $sampleTypes = [
        '1'=>['class'=>'bg-warning'], //Pending
        '2'=>['class'=>'bg-success'], //Confirmed
        '3' =>['class'=>'bg-primary'], //In Manifest
        '4'=>['class'=>'bg-warning'], //Pending Shippment
        '5'=>['class'=>'bg-success'], //In Manifest Shipped
        '6'=>['class'=>'bg-info'], //Inventory
    ];

    return isset($sampleTypes[$sampleType]) ? $sampleTypes[$sampleType]['class'] : '-';
}

// get the donor status for the display in donor inventory
function getDonorStatus($status) {
    $donorStatus = [
        'Applicant'=>['class'=>'bg-success'],
        'Qualfied'=>['class'=>'bg-danger'],
        'Defer' =>['class'=>'bg-info'],
    ];

    return isset($donorStatus[$status]) ? $donorStatus[$status]['class'] : '-';
}

//pass the UCN into the function to get the donor ID
function getDonorId($ucn = null, $visitId = null) {
    if($ucn) {
        $donorSampleMaster = DonorSampleMaster::where('ucn', $ucn)->first();

        if($donorSampleMaster) {
            //get the visitId from the ScreeningVisitor table
            $screening_visitors = ScreeningVisitor::with('donor')->where('visitId', $donorSampleMaster->visitId)->get();

            if($screening_visitors) {
                foreach ($screening_visitors as $key => $screening_visitor) {
                    if($screening_visitor) {
                        return $screening_visitor;
                    } else {
                        return null;
                    }
                }
            } else {
                return null;
            }
        }
    //pass the visitId into the function to get the donor ID
    } elseif($visitId) {
        //get the  from the ScreeningVisitor table
        $screening_visitors = ScreeningVisitor::with('donor')->where('visitId', $visitId)->get();

        if($screening_visitors) {
            foreach ($screening_visitors as $key => $screening_visitor) {
                if($screening_visitor) {
                    return $screening_visitor;
                } else {
                    return null;
                }
            }
        } else {
            return null;
        }
    } else {
        return null;
    }
}

function getDonorDetails($visitId = null) {
    $screening_visitors = getDonorId(null, $visitId);
    if(!empty($screening_visitors->donor_id)){
        $donor = Donor::find($screening_visitors->donor_id);
        if(isset($donor)){
            $donorDetails = [
                'name' => $donor->getFullNameAttribute(),
                'image' => $donor->image,
                'email' => $donor->email,
                'id' => $donor->id,
            ];
            return $donorDetails;
        }
        else{
            $donorDetails = [
                'name' => '',
                'image' => '',
                'email' => '',
                'id' => '',
            ];
            return $donorDetails;
        }
    }
    else{
        $donorDetails = [
            'name' => '',
            'image' => '',
            'email' => '',
            'id' => '',
        ];
        return $donorDetails;
    }
}

// get the user email from the user id
function getStaffDetails($id = null) {
    if($id) {
        $user = User::where('id', $id)->first();
        return isset($user->email) ? $user->email : '-';
    }
}

// get the date after one month
function getDateAfterOneMonth($date = null) {
    if($date) {
        $newDate = Carbon::parse($date);
        $newDate = $newDate->addMonth();
        $newDate = $newDate->format('Y-m-d');

        return $newDate;
    }
}

// get the date after six month
function getDateAfterSixMonth($date = null) {
    if($date) {
        $newDate = Carbon::parse($date);
        $newDate = $newDate->addMonth(6);
        $newDate = $newDate->format('Y-m-d');

        return $newDate;
    }
}

// get the date after three month
function getDateAfterThreeMonth($date = null) {
    if($date) {
        $newDate = Carbon::parse($date);
        $newDate = $newDate->addMonth(3);
        $newDate = $newDate->format('Y-m-d');

        return $newDate;
    }
}

// get the date after one year
function getDateAfterOneYear($date = null) {
    if($date) {
        $newDate = Carbon::parse($date);
        $newDate = $newDate->addYear();
        $newDate = $newDate->format('Y-m-d');

        return $newDate;
    }
}

// get the date after two year
function getDateAfterTwoYear($date = null) {
    if($date) {
        $newDate = Carbon::parse($date);
        $newDate = $newDate->addYear(2);
        $newDate = $newDate->format('Y-m-d');

        return $newDate;
    }
}

// get the AM/PM from the time
function getAMPMFromTime($time = null) {
    if($time) {
        $newTime = Carbon::parse($time);
        $newTime = $newTime->format('h:i A');

        return $newTime;
    }
}

// get the Equipment Details
function getEquipmentDetails($equipment = null) {
    if($equipment) {
        $data = [
            'name' => $equipment->name,
            'model_number' => $equipment->model_number,
            'equipment_status' => $equipment->equipment_status,
            'equipment_reason' => $equipment->equipment_reason,
            'certification_date' => $equipment->certification_date,
            'series_number' => $equipment->series_number,
            'station_type' => $equipment->station_type,
            'status' => $equipment->status,
            'type' => $equipment->type,
            'id' => $equipment->id,
        ];

        return $data;
    }
}

// convert the string of first letter capital
function convertFirstLetterCapitalString($string) {
    $str = Str::ucfirst($string);

    return $str;
}

// get the fullName of the current loggedIn user
function getUserFullName() {
    if(Auth()->user()->first_name != null && Auth()->user()->last_name != null) {
        $userName = Auth()->user()->first_name . ' ' . Auth()->user()->last_name;
    } else {
        $userName = '';
    }

    return $userName;
}

// get the cmo user
function getDoctorUser() {
    $role = Role::where('name', 'cmo')->first();
    $doctorUser = $role->users()->first();

    return $doctorUser;
}

// get the qa user
function getQAUser() {
    $role = Role::where('name', 'qa')->first();
    $qaUser = $role->users()->first();

    return $qaUser;
}

// get the nurse user
function getNurseUser() {
    $role = Role::where('name', 'nurse')->first();
    $nurseUser = $role->users()->first();

    return $nurseUser;
}

// get the MIR forms
function getMIRForms() {
    $formId = 'FORM-MIR';
    $form = Forms::where('form_id', $formId)->pluck('form_name', 'id');

    return $form;
}


function mergeArraysByCommonKey($array1, $array2, $commonKey) {
    $result = array();

    // Create an associative array from the first array using the common key
    foreach ($array1 as $item) {
        $result[$item[$commonKey]] = $item;
    }

    // Merge elements from the second array into the result array
    foreach ($array2 as $item) {
        $id = $item[$commonKey];
        if (isset($result[$id])) {
            $result[$id] = array_merge($result[$id], $item);
        } else {
            $result[$id] = $item;
        }
    }

    return $result;
}

// Function to check expiration (mock implementation)
function checkIfExpired($type, $donorId) {
    $fetchAllscreening = ScreeningVisitor::where('donor_id', $donorId)->pluck('visitId')->toArray();
    $findexpiredserum = DonorSampleMaster::whereIn('visitId', $fetchAllscreening)->where('type', $type)->orderby('ucn', 'desc')->where('status', '>=', '1')->get();

    foreach($findexpiredserum as $expired){
        $collection_date = Carbon::parse($expired->collection_date);

        if($type == '4'){
            $difference = Carbon::now()->subDays(160);
        }

        if($type == '3'){
            $difference = Carbon::now()->subYears(2);
        }

        if($type == $expired->type){
            return $collection_date->greaterThanOrEqualTo($difference);
        }
    }
}


