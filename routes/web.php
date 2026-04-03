<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BookingSlotsController;
use App\Http\Controllers\capa\CapasController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DeviationControllerSecond;
use App\Http\Controllers\EquipmentTypeController;
use App\Http\Controllers\SftpController;
use App\Http\Controllers\NursecommlogController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\EpadsignatureController;
use App\Http\Controllers\InspectorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\FaceController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\SurveyController;
use App\Http\Controllers\Front\FormsFrontController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\FaceDetectionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionCategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\ScreeningVisitorsController;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\QualityController;
use App\Http\Controllers\DonorInventoryController;
use App\Http\Controllers\CollectionEventsExceptionsController;
use App\Http\Controllers\AssociateFormsController;
use App\Http\Controllers\PhysicalNotesController;
use App\Http\Controllers\StageItemController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EthnicityController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\WhiteListIPController;
use App\Http\Controllers\ConsumableItemsInventoryController;
use App\Http\Controllers\ZipcodeController;
use App\Http\Controllers\KioskQuestionsController;
use App\Http\Controllers\DailyreportsController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CollectionexceptioneventController;
use App\Http\Controllers\VisitorcollectionissuetaskController;
use App\Http\Controllers\DeviationController;
use App\Http\Controllers\DonorTestTaskLogController;
use App\Http\Controllers\StageController;
use App\Http\Livewire\Admin\DosingSettingsEditor;
use App\Http\Livewire\DosingManager;
use App\Models\ConsumableItems;
use App\Models\Stage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Rap2hpoutre\LaravelLogViewer\LogViewerController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\newApplicantsController;
use App\Http\Controllers\SensorSettingsController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HeatMapSensorDashboardController;
use App\Http\Controllers\Icd10Controller;
use App\Http\Controllers\PatientDiagnosisController;

use App\Http\Livewire\Donor as DonorLivewire;
use App\Http\Livewire\ICUDashboard as ICUDashboard;
use App\Http\Livewire\PromptManager;
use App\Http\Livewire\DoseDecision;
use App\Models\ConflictEvent;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', function () {
    return (! Auth::check()) ? view('auth.login') : Redirect::to(getDashboardURL());
})->name('login');

Route::post('login_user', [AuthenticatedSessionController::class, 'checkLogin']);

Route::get('medical', [FrontController::class, 'medical'])->name('medical');

Route::get('checkuser', [UserController::class, 'checkUserType']);
    Route::middleware('auth', 'xss', 'checkUserStatus')->group(function () {
        Route::prefix('admin')->group(function () {
            // Route::reclssource('shipment', ShipmentController::class);
            Route::get('shipment', [ShipmentController::class, 'index'])->name('shipment');
            Route::get('shipment/list', [ShipmentController::class, 'list'])->name('shipment.shipmentList');
            Route::get('shipment/create', [ShipmentController::class, 'create'])->name('shipment.create');
            Route::get('shipment/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipment.edit');
            Route::post('shipment/store', [ShipmentController::class, 'store'])->name('shipment.store');
            Route::post('shipment/{shipment}/update', [ShipmentController::class, 'update'])->name('shipment.update');
            Route::delete('shipment/{shipment}/destroy', [ShipmentController::class, 'destroy'])->name('shipment.destroy');
            Route::get('shipments/list/view/{id}', [ShipmentController::class, 'shipmentsView']);
            Route::post('shipments/list/shipment_save', [ShipmentController::class, 'shipmentsViewSave'])->name('shipments/list/shipment_save');

            Route::get('shipment/historical_logs', [ShipmentController::class, 'historicalLogsShow']);

            Route::get('shipment_log/create', [ShipmentController::class, 'shipmentLogCreateView'])->name('shipment_log.create');

            Route::post('shipment_log.store', [ShipmentController::class, 'shipmentLogStore'])->name('shipment_log.store');

            Route::get('shipment/historical_logs/view/{id}', [ShipmentController::class, 'shipmentView'])->name('shipment.view');

            Route::post('shipments/list/case_check', [ShipmentController::class, 'caseCheck']);

            Route::post('shipments/list/final_case_check', [ShipmentController::class, 'finalCaseCheck']);

            Route::get('shipments/packing_list/{id}', [ShipmentController::class, 'packingListShow']);

            Route::post('shipments/shipmentPost', [ShipmentController::class, 'shipmentStepDone'])->name('shipment.shipmentStepDone');

            Route::get('shipments/approve_shipment/{id}', [ShipmentController::class, 'approveShipment']);

            Route::post('shipments/list/scan_ucn_daily', [ShipmentController::class, 'scanUcnDaily'])->name('scan_ucn_daily');

            Route::get('shipments/get_pdf_case/{id}', [ShipmentController::class, 'generatePdfForCase']);
        });
    });


    Route::post('delete-images', [ConsumableItemsInventoryController::class, 'deleteImages'])->name('consumable-items.delete-images');
    Route::get('schedule_appointment', [ScreeningVisitorsController::class, 'scheduleAppointment'])->name('scheduleAppointment');

    Route::get('/face-login', function () {
        return (! Auth::check()) ? view('auth.face-login') : Redirect::to(getDashboardURL());
    })->name('face-login');

    Route::any('facelogin', function () {
        return view('auth.facelogincj');
    })->name('facelogincj');

    Route::get('donor-login', function () {
        return (! Auth::guard('donors')->check()) ? view('donor-panel.auth.face-login') : Redirect::to('donor_form');
    })->name('donorFaceLogin');

    Route::any('server-time', function () {
        return response()->json(['time'=> date('H:i:s')], 200);
    })->name('server-time');


    // return response()->json(['time'=> date('H:I:s')], 200);
    Route::any('facedetection', [FaceDetectionController::class, 'detectFace'])->name('faceDetection');

    Route::post('findUserViaFaceDetection', [FaceDetectionController::class, 'findUserViaFaceDetection'])->name('findUserViaFaceDetection');

    Route::post('/face-authentication', [FaceController::class, 'faceAuthentication'])->name('login.face-authentication');

    //Change language
    Route::post('/change-language', [FrontController::class, 'changeLanguage'])->name('front.change.language');

    //Survey
    Route::prefix('questionaries')->group(function () {
        Route::get('/{categories?}', [SurveyController::class, 'index'])->name('front.survey');
        Route::get('/review/{slug}/{visitId}', [SurveyController::class, 'review'])->name('front.survey.review');
        Route::get('/wizard/{slug?}', [SurveyController::class, 'wizard'])->name('front.survey.wizard');
        Route::post('/submit', [SurveyController::class, 'submit'])->name('front.survey.submit');
        Route::get('/single/{slug}/{visitId}', [SurveyController::class, 'single'])->name('front.survey.single');
        Route::post('/single/{slug}/{visitId}/save', [SurveyController::class, 'singleSave'])->name('front.survey.single-save');

        // Route::any('/wizard/{slug?}', [SurveyController::class, 'cjquestions'])->name('front.survey.cjquestions');
        Route::any('/wizard/{slug?}/{visitId?}', [SurveyController::class, 'cjquestions'])->name('front.survey.cjquestions');
        Route::any('/save', [SurveyController::class, 'cjquestionssave'])->name('front.survey.cjquestionssave');
        Route::any('/surveydeferralsave', [SurveyController::class, 'surveydeferralsave'])->name('front.survey.surveydeferralsave');


        Route::post('/getSubQuestionaries', [SurveyController::class, 'getSubQuestionaries'])->name('front.survey.getSubQuestionaries');
    });
    Route::post('/stage/{batchId}/{stageSlug}/store', [StageController::class, 'store'])->name('stage.store');
    Route::post('/stage/{batch}/{stage}/start',
    [StageController::class,'startStage'])->name('stage.start');

    //public forms
    Route::prefix('forms')->group(function () {
        Route::get('/form/{slug?}/{activity_id?}/{associate_form_id?}/{visitId?}', [FormsFrontController::class, 'index'])->name('front.forms');
        // Route::post('/form/{slug?}', [FormsFrontController::class, 'submit'])->name('front.forms.submit');
    });

    //Dark Mode
    Route::get('update-dark-mode', [UserController::class, 'updateDarkMode'])->name('update-dark-mode');

    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');

    //change Language
    Route::post('update-language', [UserController::class, 'updateLanguage'])->name('change-language');

    Route::post('/notification/{notification}/read',
        [NotificationController::class, 'readNotification'])->name('notifications.read');
    Route::post('/read-all-notification',
        [NotificationController::class, 'readAllNotification'])->name('notifications.read.all');

    Route::middleware('auth', 'xss', 'checkUserStatus')->group(function () {
        // Update profile
        Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.setting');
        Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('update.profile.setting');
        Route::put('/change-user-password', [UserController::class, 'changePassword'])->name('user.changePassword');
        Route::put('/email-notification', [UserController::class, 'emailNotification'])->name('emailNotification');
        Route::get('admin/staff_moods', [UserController::class, 'moodsIndex']);
        Route::get('admin/users_logged_in', [UserController::class, 'loggedInUsers']);
        Route::post('admin/update_last_time', [UserController::class, 'updateUserTime'])->name('update_last_time');
    });

    Route::prefix('admin')->middleware('auth', 'xss', 'checkUserStatus', 'checkImpersonateUser', 'permission:manage_admin_dashboard')->group(function () {
        //Impersonate
        //    Route::impersonate();
        Route::get('impersonate/{id}', [UserController::class, 'impersonate'])->name('impersonate');
        Route::get('impersonate-leave', [UserController::class, 'impersonateLeave'])->name('impersonate.leave');
        Route::get('stage-items', function () {
            $items = ConsumableItems::all(); // fetch all items
            $stages = Stage::all(); // fetch all items
        return view('stage_item_assignment.index', compact('items','stages')); // your Blade file
            })->name('stage-items.index');
        Route::post('/stage-items/add', [StageItemController::class, 'add'])->name('stage-items.add');
        Route::post('/stage-items/remove', [StageItemController::class, 'remove'])->name('stage-items.remove');
        Route::get('/stage-items/getItems', [StageItemController::class, 'getItems'])->name('stage-items.getItems');
        Route::get('/dosing-dashboard', DosingManager::class)->name('dosing-dashboard');
        Route::view('/dosing-monitor-panel', 'dosing.monitor-panel')->name('dosing-monitor-panel');
        // Route::view('/chromatographic-fractionation/{id}', 'screening.chromatographic-fractionation')->name('chromatographic-fractionation');
        // Route::view('/plasma-thawing-&-pre-treatment/{id}', 'screening.plasma-thawing-&-pre-treatment')->name('plasma-thawing-&-pre-treatment');
        // Route::view('/ion-exchange-purification/{id}', 'screening.ion-exchange-purification')->name('ion-exchange-purification');
        // Route::view('/viral-inactivation/{id}', 'screening.viral-inactivation')->name('viral-inactivation');
        // Route::view('/polishing/{id}', 'screening.polishing')->name('polishing');
        // Route::view('/concentration-&-diafiltration/{id}', 'screening.concentration-&-diafiltration')->name('concentration-&-diafiltration');
        // Route::view('/formulation/{id}', 'screening.formulation')->name('formulation');
        // Route::view('/sterile-filtration/{id}', 'screening.sterile-filtration')->name('sterile-filtration');
        // Route::view('/fill-finish-&-packaging/{id}', 'screening.fill-finish-&-packaging')->name('fill-finish-&-packaging');
        Route::controller(StageController::class)->group(function () {

            Route::get('/chromatographic-fractionation/{id}',   'show')
                ->name('chromatographic-fractionation')
                ->defaults('stage', 'chromatographic-fractionation');

            Route::get('/plasma-thawing-&-pre-treatment/{id}',  'show')
                ->name('plasma-thawing-&-pre-treatment')
                ->defaults('stage', 'plasma-thawing-&-pre-treatment');

            Route::get('/ion-exchange-purification/{id}',       'show')
                ->name('ion-exchange-purification')
                ->defaults('stage', 'ion-exchange-purification');

            Route::get('/viral-inactivation/{id}',              'show')
                ->name('viral-inactivation')
                ->defaults('stage', 'viral-inactivation');

            Route::get('/polishing/{id}',                       'show')
                ->name('polishing')
                ->defaults('stage', 'polishing');

            Route::get('/concentration-&-diafiltration/{id}',   'show')
                ->name('concentration-&-diafiltration')
                ->defaults('stage', 'concentration-&-diafiltration');

            Route::get('/formulation/{id}',                     'show')
                ->name('formulation')
                ->defaults('stage', 'formulation');

            Route::get('/sterile-filtration/{id}',              'show')
                ->name('sterile-filtration')
                ->defaults('stage', 'sterile-filtration');

            Route::get('/fill-finish-&-packaging/{id}',         'show')
                ->name('fill-finish-&-packaging')
                ->defaults('stage', 'fill-finish-&-packaging');
        });
        Route::view('/stage-chart-panel', 'stage.chart-panel')->name('stage-chart-panel');
        Route::view('/dosing-setting-panel', 'dosing.setting-panel')->name('dosing-setting-panel');
        Route::view('/stage-setting-panel', 'stage.setting-panel')->name('stage-setting-panel');
        Route::view('/stage-log-panel', 'stage.log-panel')->name('stage-log-panel');
        Route::view('/dosing-simulator-panel', 'dosing.simulator-panel')->name('dosing-simulator-panel');
        Route::get('/dosing-settings', DosingSettingsEditor::class)->name('dosing-settings');
        // Assign Items to Stage (AJAX POST)
        Route::post('stage-items/assign', [StageItemController::class, 'assign'])->name('stage-items.assign');
        //Email verified
        Route::post('email-verified', [UserController::class, 'emailVerified'])->name('emailVerified');
        Route::get('/payments/transaction', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments/transaction', [PaymentController::class, 'store'])->name('payments.store');

        //get States and cities route
        Route::get('get-states', [UserController::class, 'getStates'])->name('get-state');
        Route::get('get-cities', [UserController::class, 'getCity'])->name('get-city');

        Route::get('bookingslots-limit', [BookingSlotsController::class, 'index'])->name('bookingslots_limit');
        Route::post('bookingslots-limit-update', [BookingSlotsController::class, 'updateSlotsLimitValue'])->name('bookingslots_limit.update');

        // Countries routes
        Route::middleware('permission:manage_countries')->group(function () {
            Route::resource('countries', CountryController::class);
            Route::post('countries/{country}', [CountryController::class, 'update']);
        });

        Route::middleware('permission:manage_admin_dashboard')->group(function () {
            Route::get('/dashboard/{sortColumn?}/{sortDirection?}', [DashboardController::class, 'index'])->name('admin.dashboard');
            Route::get('/getScheduleActivity', [DashboardController::class, 'getScheduleActivity'])->name('admin.getScheduleActivity');
            Route::post('/updateStatus', [DashboardController::class, 'updateStatus'])->name('admin.updateStatus');
            Route::get('/update-status-pending', [DashboardController::class, 'updateStatusPending'])->name('admin.updateStatusPending');
            Route::post('/dashboard/forms/submit', [DashboardController::class, 'submit'])->name('dashboard.front.forms.submit');
        });

        // States routes
        Route::middleware('permission:manage_states')->group(function () {
            Route::resource('states', StateController::class);
            Route::post('states/{state}', [StateController::class, 'update']);
        });

        // Ethnicity routes
        Route::middleware('permission:manage_ethnicity')->group(function () {
            Route::resource('ethnicity', EthnicityController::class);
            Route::post('ethnicity/{ethnicity}', [EthnicityController::class, 'update']);
            Route::put('/ethnicity', [EthnicityController::class, 'changeServiceStatus'])->name('ethnicity.status');
        });

        // Quality routes
        Route::middleware('permission:manage_quality')->group(function () {
            Route::resource('qualities', QualityController::class);
        });

        // Collection exceptions
        Route::get('collection/exception', [CollectionEventsExceptionsController::class, 'getCollectionException'])->name('collection.exception');

        // random donor create route
        Route::post('random_create_donor', [DonorController::class, 'random_create_donor'])->name('random_create_donor');

        Route::get('capa', [CapasController::class, 'index']);
        Route::get('capa/viewcapaform/{id}', [CapasController::class, 'viewCapaform'])->name('deviation.viewCapaform');
        Route::get('capa/viewsubmittedcapaform/{id}', [CapasController::class, 'viewSubmittedCapaform'])->name('deviation.capa.capaformsubmitted');
        Route::post('submitcapa/{id}', [CapasController::class, 'submitCapaForm'])->name('submit_capa');
        Route::get('default_sentence_question', [CapasController::class, 'defaultSentence'])->name('default_sentence_question');
        Route::post('default_sentence_question_submit', [CapasController::class, 'defaultSentenceSubmit'])->name('default_sentence_question_submit');

        // Donor routes
        Route::middleware('permission:manage_donor')->group(function () {
            Route::resource('donor', DonorController::class);
            Route::get('/list', [DonorController::class, 'list'])->name('donor.list');
            Route::post('/newAllergies', [DonorController::class, 'newAllergies'])->name('donor.newAllergies');
            Route::get('donor/show_queue/{donorid}/{visitid}', [DonorController::class, 'showQueue'])->name('donor.show_queue');
            Route::post('fetch_donor_profile_logs', [DonorController::class, 'fetchDonorProfileLogs'])->name('fetch_donor_profile_logs');
        });
        // Route::get('/livewire/chart-payload', [App\Http\Livewire\Pf3Chart::class, 'getChartPayload']);
        Route::get('/pf3-chart-data', [App\Http\Livewire\Pf3Chart::class, 'getChartPayload']);
        // Route::get('/s3-chart-data', [App\Http\Livewire\S3Chart::class, 'getChartPayload']);
        Route::get('/s3-chart-data', [ChartController::class, 'getChartPayload']);
        Route::any('/sensor-settings', [SensorSettingsController::class, 'index'])->name('sensor-settings');
        Route::any('/sensor-settings/update/{slug}', [SensorSettingsController::class, 'update'])->name('sensor-settings.update');
        Route::any('/donorloglist/{donorId}', [DonorController::class, 'donorloglist'])->name('donor.donorloglist');

        Route::any('/donorresultlist', [DonorController::class, 'donorresult_list'])->name('donor.donorresultlist');
        Route::any('/donorresultadd', [DonorController::class, 'donorresult_add'])->name('donor.donorresultadd');
        Route::any('/donorresultstore', [DonorController::class, 'donorresult_store'])->name('donor.donorresultstore');
        Route::any('/donorresultreadfile/{file}', [DonorController::class, 'donorresult_readfile'])->name('donor.donorresultreadfile');

        Route::any('/donortasktestloglist', [DonorTestTaskLogController::class, 'donortasktestloglist'])->name('donor.donortasktestloglist');
        Route::any('/donortasktestlogstatuschange/{id}', [DonorTestTaskLogController::class, 'donortasktestlogstatuschange'])->name('donor.donortasktestlogstatuschange');

        Route::any('/donorcollectionissueloglist', [DonorTestTaskLogController::class, 'donorcollectionissueloglist'])->name('donor.donorcollectionissueloglist');

        Route::any('/acknowledgementrequired', [DonorController::class, 'acknowledgementrequired'])->name('donor.acknowledgementrequired');
        Route::any('/savesearchbugapidata', [DonorController::class, 'savesearchbugapidata'])->name('donor.savesearchbugapidata');
        Route::any('/getmediticationdata', [DonorController::class, 'getmediticationdata'])->name('donor.getmediticationdata');
        Route::any('/addmediticationdata', [DonorController::class, 'addmediticationdata'])->name('donor.addmediticationdata');
        Route::post('admin/donor/addlogs', [DonorController::class, 'addLogsDonorProfileGeneral'])->name('donor.addProfileLogs');

        Route::any('/searchBugApi', [DonorController::class, 'searchBugApi'])->name('donor.searchBugApi');

        Route::any('/deferralslist', [DonorController::class, 'deferralslist'])->name('donor.deferralslist');

        Route::any('/questionsireslist', [DonorController::class, 'questionsireslist'])->name('donor.questionsireslist');

        Route::any('/changedeferral', [DonorController::class, 'changedeferral'])->name('donor.changedeferral');
        Route::any('/activeForm', [DonorController::class, 'activeForm'])->name('donor.activeForm');

        Route::any('/panelTestinglist', [DonorController::class, 'panelTestinglist'])->name('donor.panelTestinglist');
        Route::any('/addpanelTesting', [DonorController::class, 'addpanelTesting'])->name('donor.addpanelTesting');
        Route::any('/storepanelTesting', [DonorController::class, 'storepanelTesting'])->name('donor.storepanelTesting');
        Route::any('/editpanelTesting/{id}', [DonorController::class, 'editpanelTesting'])->name('donor.editpanelTesting');
        Route::any('/updatepanelTesting', [DonorController::class, 'updatepanelTesting'])->name('donor.updatepanelTesting');
        Route::any('/deletepanelTesting', [DonorController::class, 'deletepanelTesting'])->name('donor.deletepanelTesting');
        Route::get('/s3', fn () => view('s3-dashboard'))->name('s3');
        // Route::get('/viral-inactivation/{id}', fn () => view('screening.viral-inactivation'))->name('viral-inactivation');
        // Route::get('/polishing/{id}', fn () => view('screening.polishing'))->name('polishing');
        Route::get('/s4',  fn () => view('s4-dashboard'))->name('s4');
        Route::get('/s4-chart-data', [\App\Http\Livewire\S4Chart::class, 'getChartPayload']);

        Route::any('/updatedeferralpermanent', [DonorController::class, 'updatedeferralpermanent'])->name('donor.updatedeferralpermanent');
        Route::any('/updatedeferraltemporary', [DonorController::class, 'updatedeferraltemporary'])->name('donor.updatedeferraltemporary');

        Route::any('/donorcloseform/{visitId}', [DonorController::class, 'donorcloseform'])->name('donor.donorcloseform');
        Route::any('/donorcloseformsubmite', [DonorController::class, 'donorcloseformsubmite'])->name('donor.donorcloseformsubmite');

        Route::any('/storeCheckIn', [DonorController::class, 'storeCheckIn'])->name('donor.storeCheckIn');
        Route::any('/deleteCheckIn', [DonorController::class, 'deleteCheckIn'])->name('donor.deleteCheckIn');

        Route::any('/donor-login', [DonorController::class, 'donorLogin'])->name('donorLogin');

        Route::any('/addNote', [DonorController::class, 'addNote'])->name('donor.addnote');
        Route::any('/storeNote', [DonorController::class, 'storeNote'])->name('donor.storenote');
        Route::any('/deleteNote', [DonorController::class, 'deleteNote'])->name('donor.deleteNote');

        Route::any('/addissue', [DonorController::class, 'addissue'])->name('donor.addissue');
        Route::any('/storeissue', [DonorController::class, 'storeissue'])->name('donor.storeissue');
        Route::any('/deleteissue', [DonorController::class, 'deleteissue'])->name('donor.deleteissue');

        Route::any('/notetype', [NoteController::class, 'notetype'])->name('note.notetype');
        Route::any('/addnotetype', [NoteController::class, 'addnotetype'])->name('note.addnotetype');
        Route::any('/storenotetype', [NoteController::class, 'storenotetype'])->name('note.storenotetype');
        Route::any('/editnotetype/{id}', [NoteController::class, 'editnotetype'])->name('note.editnotetype');
        Route::any('/updatenotetype', [NoteController::class, 'updatenotetype'])->name('note.updatenotetype');
        Route::any('/deletenotetype', [NoteController::class, 'deletenotetype'])->name('note.deletenotetype');
        Route::view('/icu', 'icu');
        Route::view('/icu2', 'icu2');
        Route::view('/icu3', 'icu3');
		Route::view('/icu4', 'icu4');
        Route::get('icd10_generate', [Icd10Controller::class, 'index'])->name('admin.icd10_generate');
        Route::get('/dashboard-lite/{sortColumn?}/{sortDirection?}', [DashboardController::class, 'index_lite'])->name('admin.dashboard-lite');
        Route::get('/dashboard-lite-v2/{sortColumn?}/{sortDirection?}', [DashboardController::class, 'index_lite_v2'])->name('admin.dashboard-lite-v2');
        Route::get('/dashboard-smart-stop/{sortColumn?}/{sortDirection?}', [DashboardController::class, 'index_smart_stop'])->name('admin.dashboard-smart-stop');
        Route::get('/api/icd10/search', [Icd10Controller::class, 'search'])->name('icd.search');
        Route::post('/dx/toggle', [PatientDiagnosisController::class, 'dxToggle'])->name('dx.toggle');
        Route::prefix('patients/{patient}')->group(function () {
            Route::get('/diagnoses', [PatientDiagnosisController::class, 'index'])->name('diagnoses.index');
            Route::post('/diagnoses', [PatientDiagnosisController::class, 'store'])->name('diagnoses.store');
            Route::patch('/diagnoses/{code}', [PatientDiagnosisController::class, 'update'])->name('diagnoses.update');
            Route::delete('/diagnoses/{code}', [PatientDiagnosisController::class, 'destroy'])->name('diagnoses.destroy');
        });
        Route::post('/ehr/{patient}/refresh-icd', function ($patient, App\Services\FetchEhrWeights $svc) {
            return $svc($patient);
        })->name('ehr.refresh-icd');
		Route::get('/conflict/{id}/hierarchy', [\App\Http\Controllers\ConflictHierarchyController::class, 'show'])->name('conflicts.hierarchy');
		Route::get('/dose-decisions', DoseDecision::class)->name('dose.decisions');
		Route::view('/heat-map-sensor', 'heat-map');
		Route::view('/verislide-ai-coder', 'prompt-manager')->name('prompts.index');
		Route::post('submitPrompt', [PromptManager::class, 'submitPrompt'])->name('submitPrompt');
        Route::view('/iculive', 'iculive');
        Route::view('/iculive2', 'iculive2');
        Route::view('/iculiveopt', 'iculiveopt');
        Route::view('/iculiveoptheat', 'iculiveoptheat');
        Route::view('/mock-chart', 'mock-chart');
        Route::post('/therapy-control/restart', [\App\Http\Controllers\ConflictController::class, 'restart'])->name('therapy.restart');
        Route::post('/conflict/{id}/ack', [\App\Http\Controllers\ConflictController::class, 'ack']);
        Route::get('/conflict/{id}', [\App\Http\Controllers\ConflictController::class, 'show'])->name('conflicts.show');
        Route::get('/conflicts/{id}/events', function ($id) {
            $query = ConflictEvent::where('conflict_id', $id);

            // Optional: use the lab_reading query param
            if ($request->boolean('lab_reading')) {
                // Adjust this filter to whatever "lab reading" means in your schema
                $query->whereNotNull('lab_reading_id');
                // or ->where('type', 'lab_reading');
            }

            return $query
                ->orderByDesc('occurred_at')
                ->limit(25)
                ->get(['occurred_at', 'reason']);
        });
        Route::get('/therapy/status', [\App\Http\Controllers\ConflictController::class, 'status'])->name('therapy.status');
        Route::any('/issuetype', [IssueController::class, 'issuetype'])->name('issue.issuetype');
        Route::any('/addissuetype', [IssueController::class, 'addissuetype'])->name('issue.addissuetype');
        Route::any('/storeissuetype', [IssueController::class, 'storeissuetype'])->name('issue.storeissuetype');
        Route::any('/editissuetype/{id}', [IssueController::class, 'editissuetype'])->name('issue.editissuetype');
        Route::any('/updateissuetype', [IssueController::class, 'updateissuetype'])->name('issue.updateissuetype');
        Route::any('/deleteissuetype', [IssueController::class, 'deleteissuetype'])->name('issue.deleteissuetype');

        Route::any('/showissuedetails/{id}', [IssueController::class, 'showissuedetails'])->name('issue.showissuedetails');

        Route::any('/showallissue', [IssueController::class, 'showallissue'])->name('issue.showallissue');



        Route::any('/kioskQuestionsList', [KioskQuestionsController::class, 'kioskQuestionsList'])->name('kioskQuestions.kioskQuestionsList');
        Route::any('/kioskQuestionsEdit/{id}', [KioskQuestionsController::class, 'editKioskQuestions'])->name('kioskQuestions.editKioskQuestions');
        Route::any('/kioskQuestionsAdd', [KioskQuestionsController::class, 'addKioskQuestions'])->name('kioskQuestions.addKioskQuestions');
        Route::any('/kioskQuestionsStore', [KioskQuestionsController::class, 'storeKioskQuestions'])->name('kioskQuestions.storeKioskQuestions');


        Route::any('/zipcodeList', [ZipcodeController::class, 'zipcodeList'])->name('zipcode.zipcodeList');
        Route::any('/addzipcode', [ZipcodeController::class, 'addzipcode'])->name('zipcode.addzipcode');
        Route::any('/storezipcode', [ZipcodeController::class, 'storezipcode'])->name('zipcode.storezipcode');
        Route::any('/editzipcode/{id}', [ZipcodeController::class, 'editzipcode'])->name('zipcode.editzipcode');
        Route::any('/updatezipcode', [ZipcodeController::class, 'updatezipcode'])->name('zipcode.updatezipcode');
        Route::any('/deletezipcode', [ZipcodeController::class, 'deletezipcode'])->name('zipcode.deletezipcode');

        Route::any('/streetList', [ZipcodeController::class, 'streetList'])->name('street.streetList');
        Route::any('/addstreet', [ZipcodeController::class, 'addstreet'])->name('street.addstreet');
        Route::any('/storestreet', [ZipcodeController::class, 'storestreet'])->name('street.storestreet');
        Route::any('/deletestreet', [ZipcodeController::class, 'deletestreet'])->name('street.deletestreet');

        Route::any('/epadlink_signature', [EpadsignatureController::class, 'epadlink_signature'])->name('epad.epadlink_signature');
        Route::any('/signatureDatasave', [EpadsignatureController::class, 'signatureDatasave'])->name('epad.signatureDatasave');

        // Donor inventory routes
        Route::middleware('permission:manage_donor_inventory')->group(function () {
            Route::get('inventory/{sortColumn?}/{sortDirection?}', [DonorInventoryController::class, 'index'])->name('donor.inventory');
            Route::get('waste_units', [DonorInventoryController::class, 'wasteUnits'])->name('waste_units_show');
            Route::any('/add-donor-inventory', [DonorInventoryController::class, 'addDonorInventory'])->name('addDonorInventory');
            Route::any('/change-hold', [DonorInventoryController::class, 'changeHold'])->name('changeHold');

            Route::get('printInventory', [DonorInventoryController::class, 'printInventory'])->name('donor.printInventory');
            Route::any('/createcase', [DonorInventoryController::class, 'createcase'])->name('donor.inventory.createcase');
            Route::any('/shipmentarrival', [DonorInventoryController::class, 'shipmentarrival'])->name('donor.inventory.shipmentarrival');
            Route::any('/casesfetch', [DonorInventoryController::class, 'fetchcase'])->name('donor.inventory.fetchcases');
            Route::any('/fetchshipments', [DonorInventoryController::class, 'fetchshipments'])->name('donor.inventory.fetchshipments');
            Route::get('cases/sample_movements/{id}', [DonorInventoryController::class, 'fetchSampleInMovement'])->name('donor.cases.fetchSampleInMovement');
            Route::post('cases/scansample', [DonorInventoryController::class, 'scanSampleMovement']);
            Route::post('cases/scancase', [DonorInventoryController::class, 'scanCase']);
            Route::get('/case-logs', [DonorInventoryController::class, 'caseLogs'])->name('donor.case_logs');
            Route::any('/storecase', [DonorInventoryController::class, 'storecase'])->name('donor.inventory.storecase');
            Route::any('/createpackcase', [DonorInventoryController::class, 'createpackcase'])->name('donor.inventory.createpackcase');

            Route::post('remove_from_loose_unit_tbl', [DonorInventoryController::class, 'removeFromLooseUnitTbl'])->name('remove_from_loose_unit_tbl');
            Route::post('add_to_batch_unit_tbl', [DonorInventoryController::class, 'AddToBatch'])->name('add_to_batch_unit_tbl');
            Route::post('add_to_thaw_unit_tbl', [DonorInventoryController::class, 'AddToThaw'])->name('add_to_thaw_unit_tbl');
            Route::post('add_new_batch', [DonorInventoryController::class, 'newBatch'])->name('add_new_batch');
            Route::post('remove_from_coring_unit_tbl', [DonorInventoryController::class, 'removeFromCoringUnitTbl'])->name('remove_from_coring_unit_tbl');

            Route::any('/createCoringUnits', [DonorInventoryController::class, 'createCoringUnits'])->name('createCoringUnits');

            Route::any('/createLoosingUnits', [DonorInventoryController::class, 'createLoosingUnits'])->name('createLoosingUnits');

            Route::post('pheblotomy_search', [DonorInventoryController::class, 'pheblotomySearch'])->name('pheblotomy_search');

            Route::post('create_case_post', [DonorInventoryController::class, 'createCasePost']);

            Route::post('find_loosing_unit', [DonorInventoryController::class, 'findLoosingUnit'])->name('find_loosing_unit');

            Route::post('fetchCoring', [DonorInventoryController::class, 'fetchCoring'])->name('fetchCoring');

            Route::post('fetchWaste', [DonorInventoryController::class, 'fetchWaste'])->name('fetchWaste');

            Route::post('pack_cases', [DonorInventoryController::class, 'packCase'])->name('pack_cases');

            Route::get('barcodes/{type}', [DonorInventoryController::class, 'barcodeList']);

            Route::post('fetchcasesingle', [DonorInventoryController::class, 'fetchCaseSingle'])->name('fetchcasesingle');

            Route::post('create_case_auto', [DonorInventoryController::class, 'createCaseAuto'])->name('create_case_auto');

            Route::post('add_to_packed_case', [DonorInventoryController::class, 'addToPackedCase'])->name('add_to_packed_case');

            Route::post('fetch_packed_cases_table', [DonorInventoryController::class, 'fetchPackedCasesTable'])->name('fetch_packed_cases_table');
            Route::post('fetch_packed_batch_table', [DonorInventoryController::class, 'fetchPackedBatchTable'])->name('fetch_packed_batch_table');
        });

        // Queue routes
        Route::middleware('permission:manage_queue')->group(function () {
            Route::resource('queue', ScreeningVisitorsController::class);

            Route::get('donor_times_show', [DailyreportsController::class, 'donorTimesShow'])->name('queue.donor_times_show');

            Route::post('store-visit-date', [ScreeningVisitorsController::class,'saveVisitDate'])->name('saveVisitDate');
            Route::get('/list', [ScreeningVisitorsController::class, 'list'])->name('donor.list');
            Route::get('verification/{visitId}', [ScreeningVisitorsController::class,'verification'])->name('donor.verification');
            Route::post('verification/{visitId}', [ScreeningVisitorsController::class,'medicalScreening'])->name('donor.medicalScreening');
            Route::post('phlebotomy-get-data', [ScreeningVisitorsController::class,'phlebotomyGetData'])->name('phlebotomy.getData');
            Route::post('remove_collection_screening', [ScreeningVisitorsController::class, 'removeCollectionScreening']);
            Route::post('get-super-soft-collection', [ScreeningVisitorsController::class,'getSuperSoftCollection'])->name('screening.getSuperSoftCollection');
            Route::post('checkCDCR', [ScreeningVisitorsController::class,'checkCDCR'])->name('donor.checkCDCR');
            Route::get('sample-csv', [ScreeningVisitorsController::class,'sampleCSV'])->name('screening.sample-csv');
            Route::post('upload-csv', [ScreeningVisitorsController::class,'uploadCSV'])->name('screening.upload-csv');

            Route::get('reset_physical_after_six_months', [DonorController::class, 'resetPhysicalAfterSixMonths']);

            Route::get('screening/download_code_pdf', [ScreeningVisitorsController::class, 'downloadCodePdf']);

            Route::post('add_collections', [ScreeningVisitorsController::class, 'addCollections'])->name('add_collections');

            Route::any('medicalScreeningNotes/save', [ScreeningVisitorsController::class,'medicalScreeningNotes'])->name('medicalScreeningNotes.store');
            Route::any('visitorPerformTest/{visitId}', [ScreeningVisitorsController::class,'visitorPerformTest'])->name('visitor.visitorPerformTest');
            Route::any('storevisitorPerformTest', [ScreeningVisitorsController::class,'storevisitorPerformTest'])->name('visitor.storevisitorPerformTest');
            Route::any('/download/{fileName}', [ScreeningVisitorsController::class,'downloadmanifestresultdonorfile'])->name('visitor.downloadmanifestdonorresultfile');
            Route::any('/downloadmanifest/{fileName}', [ScreeningVisitorsController::class,'downloadmanifestdonorfile'])->name('visitor.downloadmanifestdonorfile');

            Route::any('paymentstagelog/{visitId}', [ScreeningVisitorsController::class,'paymentstagelog'])->name('screening.paymentstagelog');
            Route::any('paymentstage/{visitId}', [ScreeningVisitorsController::class,'paymentstage'])->name('screening.paymentstage');
            Route::any('paymentstagestore', [ScreeningVisitorsController::class,'paymentstagestore'])->name('screening.paymentstagestore');

            Route::any('pandingtestresult/{visitId}', [ScreeningVisitorsController::class,'pandingtestresult'])->name('screening.pandingtestresult');

            Route::any('viewissueresult/{visitId}/{issueId}', [ScreeningVisitorsController::class,'viewissueresult'])->name('screening.viewissueresult');
            Route::any('manifestidcreate', [ScreeningVisitorsController::class,'manifestidcreate'])->name('screening.manifestidcreate');
            Route::get('lab_result/{visitId}', [ScreeningVisitorsController::class,'lab_result'])->name('screening.lab_result');
            Route::get('dummy_result/{visitorId}', [DonorController::class,'dummy_result'])->name('visitor.dummytestresult');
            Route::any('screeningresult/{visitId}', [ScreeningVisitorsController::class,'screeningresult'])->name('screening.screeningresult');
            Route::any('worksheet/{visitId}', [ScreeningVisitorsController::class,'worksheet'])->name('screening.worksheet');
            Route::any('unitinventoryinfo/{visitId}', [ScreeningVisitorsController::class,'unitinventoryinfo'])->name('screening.unitinventoryinfo');

            Route::any('/saveoutbounddonordata', [ScreeningVisitorsController::class, 'saveoutbounddonordata'])->name('screening.saveoutbounddonordata');

            Route::get('/screening/{slug}/{visitId}', [ScreeningVisitorsController::class, 'screening'])->name('donor.screening');
            Route::post('/screening/{slug}/{visitId}/save', [ScreeningVisitorsController::class, 'screeningSave'])->name('donor.screeningSave');
            Route::post('/changeKisok', [ScreeningVisitorsController::class, 'changeKisok'])->name('donor.changeKisok');
            Route::post('/saveSamplePhlebotomy', [ScreeningVisitorsController::class, 'saveSamplePhlebotomy'])->name('donor.saveSamplePhlebotomy');
            Route::get('/printLabel', [ScreeningVisitorsController::class, 'printLabel'])->name('screening.printLabel');

            Route::any('/updateMedicalScreening', [ScreeningVisitorsController::class, 'updateMedicalScreening'])->name('screening.updateMedicalScreeningcj');
            Route::any('/onedaytemporarydeferralmedicalfail', [ScreeningVisitorsController::class, 'onedaytemporarydeferralmedicalfail'])->name('screening.onedaytemporarydeferralmedicalfail');

            Route::any('/updatephlebotomyField', [ScreeningVisitorsController::class, 'updatephlebotomyField'])->name('screening.updatephlebotomyFieldcj');
            Route::any('/updateDonorCollectionField', [ScreeningVisitorsController::class, 'updateDonorCollectionField'])->name('screening.updateDonorCollectionFieldcj');

            // get the sample type and sample UI
            Route::get('/sampleList', [ScreeningVisitorsController::class, 'sampleList'])->name('donor.sampleList');
            // check the sample verification
            Route::post('sample/scan/verify', [ScreeningVisitorsController::class, 'scanSample'])->name('scan.sample.verify');
            //for display the view of create the manifest
            Route::get('/manifest', [ScreeningVisitorsController::class, 'manifest'])->name('screening.manifest');
            // get the sample type for the sample add into the manifest
            Route::post('/get-sample-type', [ScreeningVisitorsController::class, 'getSampleType'])->name('screening.get-sample-type');
            // for View Manifests
            Route::get('/manifest-list', [ScreeningVisitorsController::class, 'manifestList'])->name('screening.manifestList');
            // for display the manifest details
            Route::get('/manifest-details/{id}', [ScreeningVisitorsController::class, 'manifestDetailsList'])->name('screening.manifestDetailsList');
            Route::get('/manifest-details/edit/{id}', [ScreeningVisitorsController::class, 'manifestDetailsEdit'])->name('screening.manifestDetailsEdit');
            Route::post('/sample-status-update', [ScreeningVisitorsController::class, 'updateSampleStatus'])->name('screening.sampleStatusUpdate');
            Route::post('/store-manifest', [ScreeningVisitorsController::class, 'storeManifest'])->name('screening.storeManifest');
            Route::get('/open-manifest', [ScreeningVisitorsController::class, 'openManifest'])->name('screening.openManifest');
            Route::post('/remove-manifest-detail', [ScreeningVisitorsController::class, 'removeManifestDetail'])->name('screening.remove-manifest-detail');

            Route::get('/show-inventory', [ScreeningVisitorsController::class, 'showInventory'])->name('screening.show-inventory');

            Route::post('/associate-forms', [AssociateFormsController::class, 'associateForms'])->name('screening.associate-forms');

            Route::post('/show-donor-suitability-form', [ScreeningVisitorsController::class, 'showDonorSuitabilityForm'])->name('screening.show-donor-suitability-form');

            Route::get('/get-donor-suitability-form/{visitId?}', [ScreeningVisitorsController::class, 'getDonorSuitabilityForm'])->name('screening.get-donor-suitability-form');

            Route::post('/upload-donor-suitability-form', [ScreeningVisitorsController::class, 'uploadDonorSuitabilityForm'])->name('screening.upload-donor-suitability-form');

            Route::get('/display-donor-suitability-form/{associate_id?}', [AssociateFormsController::class, 'displayDonorSuitabilityForm'])->name('screening.display-donor-suitability-form');

            Route::match(['get', 'post'],'/approve-donor-suitability-form/{associate_id?}', [AssociateFormsController::class, 'approveDonorSuitabilityForm'])->name('screening.approve_donor-suitability-form');

            Route::post('/new-physical-note-type', [PhysicalNotesController::class, 'newPhysicalNoteType'])->name('physicalNote.newPhysicalNoteType');
            Route::post('/store-physical-notes', [PhysicalNotesController::class, 'store'])->name('physicalNote.store');
            Route::get('/show-physical-notes', [PhysicalNotesController::class, 'showPhysicalNotes'])->name('physicalNote.showPhysicalNotes');
            Route::post('/update-physical-status', [PhysicalNotesController::class, 'updatePhysicalStatus'])->name('physicalNote.updatePhysicalStatus');

            Route::get('/get-frequencies', [ScreeningVisitorsController::class, 'getFrequencies'])->name('physical.frequencies');

            // medications approve by doctor
            Route::get('/get-medications/{visitId}', [ScreeningVisitorsController::class, 'getMedications'])->name('physical.getMedications');
            Route::post('/update-medication-status/{visitId}', [ScreeningVisitorsController::class, 'updateMedicationStatus'])->name('physical.updateMedicationStatus');

            // details physical screening
            Route::get('/show-physical-screening/{visitId}', [ScreeningVisitorsController::class, 'showPhysicalScreening'])->name('screening.showPhysicalScreening');
            // approve by QA of physical screenings
            Route::post('/update-physical-screening', [ScreeningVisitorsController::class, 'updatePhysicalScreening'])->name('screening.updatePhysicalScreening');
        });

        // Cities Routes
        Route::middleware('permission:manage_cities')->group(function () {
            Route::resource('cities', CityController::class);
        });

        // Role route
        Route::middleware('permission:manage_roles')->group(function () {
            Route::resource('roles', RoleController::class);
        });

        // routes/web.php
        Route::any('/loginas/{user}', [UserController::class, 'loginAs'])->name('users.loginAs');

        Route::any('/user', [UserController::class, 'user'])->name('users.list');
        Route::any('/adduser', [UserController::class, 'adduser'])->name('users.adduser');
        Route::any('/storeuser', [UserController::class, 'storeuser'])->name('users.storeuser');
        Route::any('/edituser/{id}', [UserController::class, 'edituser'])->name('users.edituser');
        Route::any('/updateuser', [UserController::class, 'updateuser'])->name('users.updateuser');
        Route::any('/deleteuser', [UserController::class, 'deleteuser'])->name('users.deleteuser');

        Route::get('hr/new-applicants', [newApplicantsController::class, 'index'])->name('new_applicants.list');
        Route::get('hr/signup-donors', [newApplicantsController::class, 'signupdonors']);
        Route::post('hr/booking_slots', [newApplicantsController::class, 'getBookingSlots'])->name('booking_slots');
        Route::post('hr/fetch/currentappointments', [newApplicantsController::class, 'fetchCurrentAppointments'])->name('fetch.currentappointments');
        Route::get('hr/create_new_donor', [newApplicantsController::class, 'createDonor']);
        Route::post('hr/save_donor', [newApplicantsController::class, 'saveDonor'])->name('hr/save_donor');

        // Role route
        Route::middleware('permission:manage_whitelist_IP')->group(function () {
            Route::resource('whitelist-IP', WhiteListIPController::class);
            Route::put('/status', [WhiteListIPController::class, 'changeWhitelistIPStatus'])->name('whitelist-IP.status');
        });

        // Staff route
        Route::middleware('permission:manage_staff')->group(function () {
            Route::resource('staffs', StaffController::class);
        });

        // Questions route
        Route::middleware('permission:manage_questions')->group(function () {
            Route::resource('questions', QuestionController::class);
        });

        // consumable items inventory route
        Route::middleware('permission:manage_consumable_items_inventory')->group(function () {
            Route::resource('consumable-items-inventory', ConsumableItemsInventoryController::class);

            Route::post('/verify-fields', [ConsumableItemsInventoryController::class, 'verifyFields'])->name('consumable-items.verify-fields');
            Route::post('/increase-sublot', [ConsumableItemsInventoryController::class, 'increaseSublot'])->name('consumable-items.increaseSublot');
            Route::post('/add-in-use-lots', [ConsumableItemsInventoryController::class, 'addInUseLotsManually'])->name('consumable-items.add-in-use-lots');
            Route::post('/close-sublot', [ConsumableItemsInventoryController::class, 'sublotclose'])->name('consumable-items.sublotclose');
        });

        // Equipments route
        Route::middleware('permission:manage_equipments')->group(function () {
            Route::post('delete-images', [EquipmentController::class, 'deleteImages'])->name('equipment.delete-images');
            Route::get('/download-document/{document}', function ($document) {
                $filePath = public_path("equipment/{$document}"); // Adjust the path accordingly

                return response()->download($filePath);
            })->name('download.document');

            Route::any('/samplesubmissionformate', [EquipmentController::class, 'samplesubmissionformate'])->name('equipment.samplesubmissionformate');
            Route::any('/updatesamplesubmissionformate', [EquipmentController::class, 'updatesamplesubmissionformate'])->name('equipment.updatesamplesubmissionformate');

            Route::resource('equipments', EquipmentController::class);
            Route::any('/equipmentuploadcertificate', [EquipmentController::class, 'equipmentuploadcertificate'])->name('equipmentuploadcertificate');
            Route::any('/equipmentdeletecertificate', [EquipmentController::class, 'equipmentdeletecertificate'])->name('equipment.removeDoc');
            Route::any('/getactivityforequipmentissue', [EquipmentController::class, 'getActivityForEquipmentIssue'])->name('getactivityforequipmentissue');
            Route::any('/createequipmentissuesecond', [EquipmentController::class, 'createEquipmentIssueSecond'])->name('createEquipmentIssueSecond');

            Route::any('/getEquipment', [EquipmentController::class, 'getEquipment'])->name('getEquipment');
            Route::any('/updateEquipmentLogs', [EquipmentController::class, 'updateEquipmentLogs'])->name('updateEquipmentLogs');

            Route::get('/equipment-type', [EquipmentTypeController::class, 'index'])->name('equipmentType');
            Route::get('/equipment-type/add', [EquipmentTypeController::class, 'equipmentTypeAdd'])->name('equipmentType.add');
            Route::get('/equipment-type/edit/{id}', [EquipmentTypeController::class, 'equipmentTypeEdit'])->name('equipmentType.edit');
            Route::post('/equipment-type/store', [EquipmentTypeController::class, 'equipmentTypeStore'])->name('equipmentType.store');
            Route::any('/equipment-type/delete', [EquipmentTypeController::class, 'equipmentTypeDelete'])->name('equipmentTypeDelete');

            Route::get('/equipments-issues', [EquipmentController::class, 'equipmentsIssues'])->name('equipmentsIssues');
            Route::get('/schedule-activity', [EquipmentController::class, 'scheduleActivity'])->name('equipment.scheduleActivity');
            Route::post('/update-status', [EquipmentController::class, 'updateStatus'])->name('equipment.updateStatus');
            Route::any('/additionalEquip', [EquipmentController::class, 'additionalEquip'])->name('equipment.additionalEquip');
            Route::any('/generate-equipment-name', [EquipmentController::class, 'generateEquipmentName'])->name('equipment.generateEquipmentName');
            Route::any('/sftp', [EquipmentController::class, 'sftp'])->name('equipment.sftp');

            Route::get('/schedule-activity-create', [EquipmentController::class, 'scheduleActivityCreate'])->name('equipment.scheduleActivityCreate');
            Route::post('/schedule-activity-store', [EquipmentController::class, 'scheduleActivityStore'])->name('equipment.scheduleActivityStore');

            Route::get('/schedule-activity-edit/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityEdit'])->name('equipment.scheduleActivityEdit');
            Route::put('/schedule-activity-update/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityUpdate'])->name('equipment.scheduleActivityUpdate');

            Route::get('/schedule-activity-list', [EquipmentController::class, 'scheduleActivityList'])->name('equipment.scheduleActivityList');

            Route::delete('/schedule-activity-delete/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityDelete'])->name('equipment.scheduleActivityDelete');

            Route::post('/uploadsftpfile', [EquipmentController::class, 'uploadsftpfile'])->name('uploadsftpfile');
            Route::any('/showFileContent', [EquipmentController::class, 'showFileContent'])->name('showFileContent');

            Route::post('submit_status_equipment', [EquipmentController::class, 'submitStatus'])->name('submit_status_equipment');
        });

        // Forms route
        Route::middleware('permission:manage_forms')->group(function () {
            Route::resource('forms', FormsController::class);
            Route::get('forms/{form}/{visitid?}', [FormsController::class, 'show'])->name('forms.show');
            Route::get('forms/{form}', [FormsController::class, 'showSingle'])->name('forms.show_single');
            Route::get('old-forms', [FormsController::class, 'old_forms'])->name('forms.old_forms');
            Route::get('search-forms', [FormsController::class, 'searchForms'])->name('forms.search');
            Route::post('search-form-content', [FormsController::class, 'searchFormsContent'])->name('searchFormsContent');


            Route::get('forms/{form}/tasks/{taskId}', [FormsController::class, 'showTask'])->name('forms.show.task');
            Route::get('forms/{form}/training/{trainingId}', [FormsController::class, 'showTraining'])->name('forms.show.training');

            Route::put('/forms', [FormsController::class, 'changeFormsStatus'])->name('forms.status');
            Route::post('/qrcode', [FormsController::class, 'regenerateQRCode'])->name('forms.qrcode');

            Route::get('/forms/user/accessby/{id}', [FormsController::class, 'accessby'])->name('forms.accessby');
            Route::any('/forms/accessbyupdate', [FormsController::class, 'accessbyupdate'])->name('forms.accessbyupdate');

            Route::get('forms-submissions', [FormSubmissionController::class, 'index'])->name('forms.submissions');
            Route::get('forms-submissions/{id?}/{form_id?}/{associate_form_id?}', [FormSubmissionController::class, 'show'])->name('forms.submissions.show');
            Route::get('forms-submissions-load/{id?}/{form_id?}/{associate_form_id?}', [FormSubmissionController::class, 'load'])->name('forms.submissions.load');

            Route::any('forms-upload', [FormsController::class, 'formupload'])->name('forms.formupload');
            Route::any('forms-uploadformsubmite', [FormsController::class, 'uploadformsubmite'])->name('forms.uploadformsubmite');
        });

        // Question Categories route
        Route::middleware('permission:manage_question_categories')->group(function () {
            Route::resource('question-categories', QuestionCategoryController::class);
        });

        // language route
        Route::middleware('permission:manage_language')->group(function () {
            Route::resource('language', LanguageController::class);
            Route::put('/language', [LanguageController::class, 'changeLanguageStatus'])->name('language.status');
        });

        // Currency route
        Route::middleware('permission:manage_currencies')->group(function () {
            Route::resource('currencies', CurrencyController::class);
        });

        // Resend Email Verification Mail
        Route::post('/email/verification-notification/{userId}', [UserController::class, 'resendEmailVerification'])->name('resend.email.verification');

    });

    Route::middleware('auth')->group(function () {

        Route::any('/bodyparameters', [ScreeningVisitorsController::class, 'bodyparameters'])->name('screening.bodyparameters');
        Route::any('/addbodyparameters', [ScreeningVisitorsController::class, 'addbodyparameters'])->name('screening.addbodyparameters');
        Route::any('/storebodyparameters', [ScreeningVisitorsController::class, 'storebodyparameters'])->name('screening.storebodyparameters');
        Route::any('/editbodyparameters/{id}', [ScreeningVisitorsController::class, 'editbodyparameters'])->name('screening.editbodyparameters');
        Route::any('/updatebodyparameters', [ScreeningVisitorsController::class, 'updatebodyparameters'])->name('screening.updatebodyparameters');
        Route::any('/deletebodyparameters', [ScreeningVisitorsController::class, 'deletebodyparameters'])->name('screening.deletebodyparameters');
        Route::any('/changeDeffral', [ScreeningVisitorsController::class, 'changeDeffral'])->name('phlebotomy.changeDeffral');

        Route::any('/collectionexception', [SettingController::class, 'collectionexception'])->name('setting.collectionexception');
        Route::any('/save-answer', [SettingController::class, 'saveAnswer'])->name('setting.saveAnswer');
        Route::any('/addcollectionexception', [SettingController::class, 'addcollectionexception'])->name('setting.addcollectionexception');
        Route::any('/storecollectionexception', [SettingController::class, 'storecollectionexception'])->name('setting.storecollectionexception');
        Route::any('/editcollectionexception/{id}', [SettingController::class, 'editcollectionexception'])->name('setting.editcollectionexception');
        Route::any('/updatecollectionexception', [SettingController::class, 'updatecollectionexception'])->name('setting.updatecollectionexception');
        Route::any('/deletecollectionexception', [SettingController::class, 'deletecollectionexception'])->name('setting.deletecollectionexception');

        Route::any('/collectionevent', [SettingController::class, 'collectionevent'])->name('setting.collectionevent');
        Route::any('/addcollectionevent', [SettingController::class, 'addcollectionevent'])->name('setting.addcollectionevent');
        Route::any('/storecollectionevent', [SettingController::class, 'storecollectionevent'])->name('setting.storecollectionevent');
        Route::any('/editcollectionevent/{id}', [SettingController::class, 'editcollectionevent'])->name('setting.editcollectionevent');
        Route::any('/updatecollectionevent', [SettingController::class, 'updatecollectionevent'])->name('setting.updatecollectionevent');
        Route::any('/deletecollectionevent', [SettingController::class, 'deletecollectionevent'])->name('setting.deletecollectionevent');

        Route::any('/tasklist', [TaskController::class, 'tasklist'])->name('task.tasklist');
        Route::any('/addtask', [TaskController::class, 'addtask'])->name('task.addtask');
        Route::any('/storetask', [TaskController::class, 'storetask'])->name('task.storetask');
        Route::any('/edittask/{id}', [TaskController::class, 'edittask'])->name('task.edittask');
        Route::any('/updatetask', [TaskController::class, 'updatetask'])->name('task.updatetask');
        Route::any('/deletetask', [TaskController::class, 'deletetask'])->name('task.deletetask');

        Route::any('/mytasklist', [TaskController::class, 'mytasklist'])->name('task.mytasklist');

        Route::any('/collectionissue', [SettingController::class, 'collectionissue'])->name('setting.collectionissue');
        Route::any('/addcollectionissue', [SettingController::class, 'addcollectionissue'])->name('setting.addcollectionissue');
        Route::any('/storecollectionissue', [SettingController::class, 'storecollectionissue'])->name('setting.storecollectionissue');
        Route::any('/editcollectionissue/{id}', [SettingController::class, 'editcollectionissue'])->name('setting.editcollectionissue');
        Route::any('/viewcollectionissue/{id}', [SettingController::class, 'viewcollectionissue'])->name('setting.viewcollectionissue');
        Route::any('/viewcollectionissue-donortasklog/{id}/{visit_id}/{task_log_id?}', [SettingController::class, 'donortasklog'])->name('setting.donortasklog');
        Route::any('/updatecollectionissue', [SettingController::class, 'updatecollectionissue'])->name('setting.updatecollectionissue');
        // Route::any('/deletecollectionissue', [SettingController::class, 'deletecollectionissue'])->name('setting.deletecollectionissue');
        Route::any('/deletecollectionissue/{id}', [SettingController::class, 'deletecollectionissue'])->name('setting.deletecollectionissue');


        Route::any('/get-collection-exceptions', [SettingController::class, 'getCollectionExceptions'])->name('get.collection.exceptions');

        Route::any('admin/dailyreports', [DailyreportsController::class, 'dailyreports'])->name('admin.dailyreports');

        Route::any('/changeconsumableitemstatus', [DashboardController::class, 'changeconsumableitemstatus'])->name('admin.changeconsumableitemstatus');
        Route::any('/getLab', [DashboardController::class, 'getLab'])->name('admin.getLab');

        Route::any('/changespesamplestatus', [DashboardController::class, 'changespesamplestatus'])->name('admin.changespesamplestatus');
        Route::any('/changespeStatus', [DashboardController::class, 'changespeStatus'])->name('admin.changespeStatus');
        Route::any('/changespeResultStatus', [DashboardController::class, 'changespeResultStatus'])->name('admin.changespeResultStatus');


        Route::any('/traininglist', [SettingController::class, 'traininglist'])->name('setting.traininglist');
        Route::any('/trainingCred/{type}', [SettingController::class, 'trainingCred'])->name('setting.trainingCred');
        Route::any('/addtraining', [SettingController::class, 'addtraining'])->name('setting.addtraining');
        Route::any('/trainingstore', [SettingController::class, 'trainingstore'])->name('setting.trainingstore');

        Route::any('/traningdetails/{id}/{userId}', [SettingController::class, 'showtraningdetails'])->name('setting.showtraningdetails');
        Route::any('/traningdetailscompleted/{id}/{userId}', [SettingController::class, 'showtraningdetailscompleted'])->name('setting.showtraningdetailscompleted');
        Route::any('/traningdetailsstore', [SettingController::class, 'traningdetailsstore'])->name('setting.traningdetailsstore');

        Route::any('/formgrouplist', [SettingController::class, 'formgrouplist'])->name('setting.formgrouplist');
        Route::any('/addformgroup', [SettingController::class, 'addformgroup'])->name('setting.addformgroup');
        Route::any('/storeformgroup', [SettingController::class, 'storeformgroup'])->name('setting.storeformgroup');
        Route::any('/editformgroup/{id}', [SettingController::class, 'editformgroup'])->name('setting.editformgroup');
        Route::any('/updateformgroup', [SettingController::class, 'updateformgroup'])->name('setting.updateformgroup');
        Route::any('/deleteformgroup', [SettingController::class, 'deleteformgroup'])->name('setting.deleteformgroup');

        Route::any('/all-issues', [CollectionexceptioneventController::class, 'collectionexceptionevent'])->name('collectionexceptionevent');

        Route::any('/visitorcollectionissuetask/{id}', [CollectionexceptioneventController::class, 'visitorcollectionissuetask'])->name('visitorcollectionissuetask');
        Route::any('/visitorcollectionissuetaskupdate', [CollectionexceptioneventController::class, 'visitorcollectionissuetaskupdate'])->name('visitorcollectionissuetaskupdate');
        Route::any('/collectionissuedetails/{id}', [CollectionexceptioneventController::class, 'collectionexceptionissuedetails'])->name('collectionexceptionissuedetails');
        Route::any('/collectionissuedetailssave', [CollectionexceptioneventController::class, 'collectionissuedetailssave'])->name('collectionissuedetailssave');

        Route::any('/home-biologics', [InspectorController::class, 'homebiologics'])->name('homebiologics');

        Route::any('/allissuelist', [CollectionexceptioneventController::class, 'allissuelist'])->name('allissuelist');

        Route::any('/deviation', [DeviationController::class, 'deviation'])->name('deviation');
        Route::any('deviation/createdeviation', [DeviationController::class, 'createdeviation'])->name('createdeviation');
        Route::any('/storedeviation', [DeviationController::class, 'storedeviation'])->name('storedeviation');
        Route::any('/visitordeviationtask/{id}', [DeviationController::class, 'visitordeviationtask'])->name('visitordeviationtask');
        Route::any('/visitordeviationtaskupdate', [DeviationController::class, 'visitordeviationtaskupdate'])->name('visitordeviationtaskupdate');
        Route::any('/deviationdetails/{id}', [DeviationController::class, 'deviationdetails'])->name('deviationdetails');
        Route::any('/deviationdetailssave', [DeviationController::class, 'deviationdetailssave'])->name('deviationdetailssave');
        Route::get('admin/checkpreviouscapa', [DeviationControllerSecond::class, 'checkPreviousCAPA'])->name('deviation.checkPreviousCAPA');

        Route::any('/patientnotes', [PatientController::class, 'patientnotes'])->name('patientnotes.index');
        Route::any('/patientnoteadd', [PatientController::class, 'patientnoteadd'])->name('patientnote.add');
        Route::any('/patientnotestore', [PatientController::class, 'patientnotestore'])->name('patientnote.store');

        Route::post('admin/deviation_second_post', [DeviationControllerSecond::class, 'store'])->name('deviation.store');
        Route::put('admin/deviation_second_update/{id}', [DeviationControllerSecond::class, 'store'])->name('deviation.update');
        Route::any('deviation/editdeviation/{id}', [DeviationControllerSecond::class, 'editDeviations'])->name('editDeviations');

        Route::any('/patientfiles', [PatientController::class, 'patientfiles'])->name('patientfiles.index');
        Route::any('/patientfileadd', [PatientController::class, 'patientfileadd'])->name('patientfile.add');
        Route::any('/patientfilestore', [PatientController::class, 'patientfilestore'])->name('patientfile.store');

        Route::any('/patientprofile', [PatientController::class, 'patientprofile'])->name('patientprofile.index');

        Route::any('/nursecommlist', [NursecommlogController::class, 'nursecommlist'])->name('nurse.comm.list');
        Route::any('/addnursecomm', [NursecommlogController::class, 'addnursecomm'])->name('nurse.comm.add');
        Route::any('/storenursecomm', [NursecommlogController::class, 'storenursecomm'])->name('nurse.comm.store');

        Route::any('/viewnursecomm/{commId}', [NursecommlogController::class, 'viewnursecomm'])->name('nurse.comm.view');
        Route::any('/addnursecommlog/{commId}', [NursecommlogController::class, 'addnursecommlog'])->name('nurse.commlog.add');
        Route::any('/storenursecommlog', [NursecommlogController::class, 'storenursecommlog'])->name('nurse.commlog.store');

        Route::any('/manifest_results_sftp_list', [SftpController::class, 'manifest_results_sftp_list'])->name('manifest_results_sftp_list');
        Route::any('/addmanifest_results_sftp', [SftpController::class, 'addmanifest_results_sftp'])->name('addmanifest_results_sftp');
        Route::any('/uploadmanifest_results_sftp', [SftpController::class, 'uploadmanifest_results_sftp'])->name('uploadmanifest_results_sftp');

        Route::any('/test_parameters_list_ajax', [SettingController::class, 'body_parameters_list_ajax'])->name('setting.body_parameters_list_ajax');
        Route::any('/test_parameters_list', [SettingController::class, 'body_parameters_list'])->name('setting.body_parameters_list');

        Route::any('/deferral-code-matrix', [SettingController::class, 'deferral_code_matrix'])->name('setting.deferral_code_matrix');
        Route::any('/deferral-code-matrix/store', [SettingController::class, 'deferral_code_matrix_store'])->name('setting.deferral_code_matrix.store');
        Route::any('/deferral-code-matrix/add', [SettingController::class, 'deferral_code_matrix_add'])->name('setting.deferral_code_matrix.add');
        Route::any('/deferral-code-matrix/edit/{id}', [SettingController::class, 'deferral_code_matrix_edit'])->name('setting.deferral_code_matrix.edit');

        Route::any('/deferral-code-matrix/update', [SettingController::class, 'deferral_code_matrix_update'])->name('setting.deferral_code_matrix.update');
        Route::any('/deferral-code-matrix/delete', [SettingController::class, 'deferral_code_matrix_delete'])->name('setting.deferral_code_matrix.delete');


        Route::any('/addtest_parameters', [SettingController::class, 'addbody_parameters'])->name('setting.addbody_parameters');
        Route::any('/storetest_parameters', [SettingController::class, 'storebody_parameters'])->name('setting.storebody_parameters');
        Route::any('/edittest_parameters/{id}', [SettingController::class, 'editbody_parameters'])->name('setting.editbody_parameters');
        Route::any('/updatetest_parameters', [SettingController::class, 'updatebody_parameters'])->name('setting.updatebody_parameters');
        Route::any('/deletetest_parameters', [SettingController::class, 'deletebody_parameters'])->name('setting.deletebody_parameters');

        Route::any('/donor_result_parameters_list', [SettingController::class, 'donor_result_parameters_list'])->name('setting.donor_result_parameters_list');
        Route::any('/adddonor_result_parameters', [SettingController::class, 'adddonor_result_parameters'])->name('setting.adddonor_result_parameters');
        Route::any('/storedonor_result_parameters', [SettingController::class, 'storedonor_result_parameters'])->name('setting.storedonor_result_parameters');

        Route::post('/ask-chatgpt', [ChatController::class, 'ask'])->name('ask-chatgpt');

        // Settings routes
        Route::middleware('permission:manage_settings')->group(function () {
            Route::get('/settings', [SettingController::class, 'index'])->name('setting.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('setting.update');
            Route::get('states-list', [SettingController::class, 'getStates'])->name('states-list');
            Route::get('cities-list', [SettingController::class, 'getCities'])->name('cities-list');
        });
    });

    Route::middleware('donor_auth')->group(function(){
        Route::get('donor_form', [DonorController::class, 'donorForm'])->name('donor_form');

        Route::post('submit_donor_form', [DonorController::class, 'submitDonorForm'])->name('submit_donor_form');

        Route::get('form-ds', function(){
            return view('forms.form_ds');
        })->name('form_ds');

        Route::get('form-y', function(){
            return view('forms.form_y');
        })->name('form_y');

        Route::get('form-dm', function(){
            return view('forms.form_dm');
        })->name('form_dm');

        Route::get('form-dq', function(){
            return view('forms.form_dq');
        })->name('form_dq');

        Route::post('signature_datasave_user', [DonorController::class, 'signatureDataSave']);

        Route::post('form_submit', [DonorController::class, 'submitForm']);

        Route::get('donor/logout', [DonorController::class, 'logoutDonor']);
    });

    Route::post('submit_front_form', [DonorController::class, 'submitFrontForm']);

    Route::middleware('setLanguage')->group(function () {
        Route::get('medical', [FrontController::class, 'medical'])->name('medical');
    });
// });

require __DIR__.'/auth.php';
