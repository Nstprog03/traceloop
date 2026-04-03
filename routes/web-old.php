<?php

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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Rap2hpoutre\LaravelLogViewer\LogViewerController;
use App\Http\Livewire\Donor as DonorLivewire;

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
// Route::group(['middleware' => 'whitelist'], function () {
    Route::post('delete-images', [ConsumableItemsInventoryController::class, 'deleteImages'])->name('consumable-items.delete-images');
    
    Route::get('/login', function () {
        return (! Auth::check()) ? view('auth.login') : Redirect::to(getDashboardURL());
    })->name('login');

    Route::get('/face-login', function () {
        return (! Auth::check()) ? view('auth.face-login') : Redirect::to(getDashboardURL());
    })->name('face-login');

    Route::any('facelogin', function () {
        return view('auth.facelogincj');
    })->name('facelogincj');

    Route::any('facedetection', [FaceDetectionController::class, 'detectFace'])->name('faceDetection');

    Route::post('/face-authentication', [FaceController::class, 'faceAuthentication'])->name('login.face-authentication');

    Route::middleware('setLanguage')->group(function () {
        Route::get('/', [FrontController::class, 'medical'])->name('medical');
    });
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
    });

    Route::prefix('admin')->middleware('auth', 'xss', 'checkUserStatus', 'checkImpersonateUser', 'permission:manage_admin_dashboard')->group(function () {
        //Impersonate
        //    Route::impersonate();
        Route::get('impersonate/{id}', [UserController::class, 'impersonate'])->name('impersonate');
        Route::get('impersonate-leave', [UserController::class, 'impersonateLeave'])->name('impersonate.leave');

        //Email verified
        Route::post('email-verified', [UserController::class, 'emailVerified'])->name('emailVerified');

        //get States and cities route
        Route::get('get-states', [UserController::class, 'getStates'])->name('get-state');
        Route::get('get-cities', [UserController::class, 'getCity'])->name('get-city');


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

        // Donor routes
        Route::middleware('permission:manage_donor')->group(function () {
            Route::resource('donor', DonorController::class);
            Route::get('/list', [DonorController::class, 'list'])->name('donor.list');
            Route::post('/newAllergies', [DonorController::class, 'newAllergies'])->name('donor.newAllergies');
        });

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

        Route::any('/searchBugApi', [DonorController::class, 'searchBugApi'])->name('donor.searchBugApi');

        Route::any('/deferralslist', [DonorController::class, 'deferralslist'])->name('donor.deferralslist');

        Route::any('/questionsireslist', [DonorController::class, 'questionsireslist'])->name('donor.questionsireslist');
        
        Route::any('/changedeferral', [DonorController::class, 'changedeferral'])->name('donor.changedeferral');

        Route::any('/panelTestinglist', [DonorController::class, 'panelTestinglist'])->name('donor.panelTestinglist');
        Route::any('/addpanelTesting', [DonorController::class, 'addpanelTesting'])->name('donor.addpanelTesting');
        Route::any('/storepanelTesting', [DonorController::class, 'storepanelTesting'])->name('donor.storepanelTesting');
        Route::any('/editpanelTesting/{id}', [DonorController::class, 'editpanelTesting'])->name('donor.editpanelTesting');
        Route::any('/updatepanelTesting', [DonorController::class, 'updatepanelTesting'])->name('donor.updatepanelTesting');
        Route::any('/deletepanelTesting', [DonorController::class, 'deletepanelTesting'])->name('donor.deletepanelTesting');


        Route::any('/updatedeferralpermanent', [DonorController::class, 'updatedeferralpermanent'])->name('donor.updatedeferralpermanent');
        Route::any('/updatedeferraltemporary', [DonorController::class, 'updatedeferraltemporary'])->name('donor.updatedeferraltemporary');

        Route::any('/donorcloseform/{visitId}', [DonorController::class, 'donorcloseform'])->name('donor.donorcloseform');
        Route::any('/donorcloseformsubmite', [DonorController::class, 'donorcloseformsubmite'])->name('donor.donorcloseformsubmite');

        Route::any('/storeCheckIn', [DonorController::class, 'storeCheckIn'])->name('donor.storeCheckIn');
        Route::any('/deleteCheckIn', [DonorController::class, 'deleteCheckIn'])->name('donor.deleteCheckIn');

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
            Route::any('/createcase', [DonorInventoryController::class, 'createcase'])->name('donor.inventory.createcase');
            Route::any('/storecase', [DonorInventoryController::class, 'storecase'])->name('donor.inventory.storecase');
            Route::any('/createpackcase', [DonorInventoryController::class, 'createpackcase'])->name('donor.inventory.createpackcase');
        });

        // Queue routes
        Route::middleware('permission:manage_queue')->group(function () {
            Route::resource('queue', ScreeningVisitorsController::class);
            Route::get('/list', [ScreeningVisitorsController::class, 'list'])->name('donor.list');
            Route::get('verification/{visitId}', [ScreeningVisitorsController::class,'verification'])->name('donor.verification');
            Route::post('verification/{visitId}', [ScreeningVisitorsController::class,'medicalScreening'])->name('donor.medicalScreening');
            Route::post('phlebotomy-get-data', [ScreeningVisitorsController::class,'phlebotomyGetData'])->name('phlebotomy.getData');
            Route::post('get-super-soft-collection', [ScreeningVisitorsController::class,'getSuperSoftCollection'])->name('screening.getSuperSoftCollection');
            Route::post('checkCDCR', [ScreeningVisitorsController::class,'checkCDCR'])->name('donor.checkCDCR');
            Route::get('sample-csv', [ScreeningVisitorsController::class,'sampleCSV'])->name('screening.sample-csv');
            Route::post('upload-csv', [ScreeningVisitorsController::class,'uploadCSV'])->name('screening.upload-csv');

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
            Route::any('lab_result/{visitId}', [ScreeningVisitorsController::class,'lab_result'])->name('screening.lab_result');
            Route::any('screeningresult/{visitId}', [ScreeningVisitorsController::class,'screeningresult'])->name('screening.screeningresult');
            Route::any('worksheet/{visitId}', [ScreeningVisitorsController::class,'worksheet'])->name('screening.worksheet');
            Route::any('unitinventoryinfo/{visitId}', [ScreeningVisitorsController::class,'unitinventoryinfo'])->name('screening.unitinventoryinfo');

            Route::any('/saveoutbounddonordata', [ScreeningVisitorsController::class, 'saveoutbounddonordata'])->name('screening.saveoutbounddonordata');

            Route::get('/screening/{slug}/{visitId}', [ScreeningVisitorsController::class, 'screening'])->name('donor.screening');
            Route::post('/screening/{slug}/{visitId}/save', [ScreeningVisitorsController::class, 'screeningSave'])->name('donor.screeningSave');
            Route::post('/changeKisok', [ScreeningVisitorsController::class, 'changeKisok'])->name('donor.changeKisok');
            Route::get('/printLabel', [ScreeningVisitorsController::class, 'printLabel'])->name('screening.printLabel');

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
            Route::post('/add-in-use-lots', [ConsumableItemsInventoryController::class, 'addInUseLotsManually'])->name('consumable-items.add-in-use-lots');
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
            Route::get('/schedule-activity', [EquipmentController::class, 'scheduleActivity'])->name('equipment.scheduleActivity');
            Route::post('/update-status', [EquipmentController::class, 'updateStatus'])->name('equipment.updateStatus');
            Route::any('/additionalEquip', [EquipmentController::class, 'additionalEquip'])->name('equipment.additionalEquip');
            Route::any('/sftp', [EquipmentController::class, 'sftp'])->name('equipment.sftp');

            Route::get('/schedule-activity-create', [EquipmentController::class, 'scheduleActivityCreate'])->name('equipment.scheduleActivityCreate');
            Route::post('/schedule-activity-store', [EquipmentController::class, 'scheduleActivityStore'])->name('equipment.scheduleActivityStore');

            Route::get('/schedule-activity-edit/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityEdit'])->name('equipment.scheduleActivityEdit');
            Route::put('/schedule-activity-update/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityUpdate'])->name('equipment.scheduleActivityUpdate');

            Route::get('/schedule-activity-list', [EquipmentController::class, 'scheduleActivityList'])->name('equipment.scheduleActivityList');

            Route::delete('/schedule-activity-delete/{scheduleActivity}', [EquipmentController::class, 'scheduleActivityDelete'])->name('equipment.scheduleActivityDelete');

            Route::post('/uploadsftpfile', [EquipmentController::class, 'uploadsftpfile'])->name('uploadsftpfile');
            Route::any('/showFileContent', [EquipmentController::class, 'showFileContent'])->name('showFileContent');
            
        });

        // Forms route
        Route::middleware('permission:manage_forms')->group(function () {
            Route::resource('forms', FormsController::class);
            Route::get('forms/{form}', [FormsController::class, 'show'])->name('forms.show');
            Route::get('old-forms', [FormsController::class, 'old_forms'])->name('forms.old_forms');

            Route::get('forms/{form}/tasks/{taskId}', [FormsController::class, 'showTask'])->name('forms.show.task');
            Route::get('forms/{form}/training/{trainingId}', [FormsController::class, 'showTraining'])->name('forms.show.training');

            Route::put('/forms', [FormsController::class, 'changeFormsStatus'])->name('forms.status');
            Route::post('/qrcode', [FormsController::class, 'regenerateQRCode'])->name('forms.qrcode');

            Route::any('/forms/accessby/{id}', [FormsController::class, 'accessby'])->name('forms.accessby');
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
    Route::any('/viewcollectionissue-donortasklog/{id}/{task_log_id}', [SettingController::class, 'donortasklog'])->name('setting.donortasklog');
    Route::any('/updatecollectionissue', [SettingController::class, 'updatecollectionissue'])->name('setting.updatecollectionissue');
    // Route::any('/deletecollectionissue', [SettingController::class, 'deletecollectionissue'])->name('setting.deletecollectionissue');
    Route::any('/deletecollectionissue/{id}', [SettingController::class, 'deletecollectionissue'])->name('setting.deletecollectionissue');


    Route::any('/get-collection-exceptions', [SettingController::class, 'getCollectionExceptions'])->name('get.collection.exceptions');
    
    Route::any('/dailyreports', [DailyreportsController::class, 'dailyreports'])->name('admin.dailyreports');

    Route::any('/changeconsumableitemstatus', [DashboardController::class, 'changeconsumableitemstatus'])->name('admin.changeconsumableitemstatus');
    Route::any('/getLab', [DashboardController::class, 'getLab'])->name('admin.getLab');

    Route::any('/changespesamplestatus', [DashboardController::class, 'changespesamplestatus'])->name('admin.changespesamplestatus');
    Route::any('/changespeStatus', [DashboardController::class, 'changespeStatus'])->name('admin.changespeStatus');

    Route::any('/traininglist', [SettingController::class, 'traininglist'])->name('setting.traininglist');
    Route::any('/addtraining', [SettingController::class, 'addtraining'])->name('setting.addtraining');
    Route::any('/trainingstore', [SettingController::class, 'trainingstore'])->name('setting.trainingstore');
    
    Route::any('/traningdetails/{id}/{userId}', [SettingController::class, 'showtraningdetails'])->name('setting.showtraningdetails');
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
    Route::any('/createdeviation', [DeviationController::class, 'createdeviation'])->name('createdeviation');
    Route::any('/storedeviation', [DeviationController::class, 'storedeviation'])->name('storedeviation');
    Route::any('/visitordeviationtask/{id}', [DeviationController::class, 'visitordeviationtask'])->name('visitordeviationtask');
    Route::any('/visitordeviationtaskupdate', [DeviationController::class, 'visitordeviationtaskupdate'])->name('visitordeviationtaskupdate');
    Route::any('/deviationdetails/{id}', [DeviationController::class, 'deviationdetails'])->name('deviationdetails');
    Route::any('/deviationdetailssave', [DeviationController::class, 'deviationdetailssave'])->name('deviationdetailssave');

    Route::any('/patientnotes', [PatientController::class, 'patientnotes'])->name('patientnotes.index');
    Route::any('/patientnoteadd', [PatientController::class, 'patientnoteadd'])->name('patientnote.add');
    Route::any('/patientnotestore', [PatientController::class, 'patientnotestore'])->name('patientnote.store');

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
    Route::any('/addtest_parameters', [SettingController::class, 'addbody_parameters'])->name('setting.addbody_parameters');
    Route::any('/storetest_parameters', [SettingController::class, 'storebody_parameters'])->name('setting.storebody_parameters');
    Route::any('/edittest_parameters/{id}', [SettingController::class, 'editbody_parameters'])->name('setting.editbody_parameters');
    Route::any('/updatetest_parameters', [SettingController::class, 'updatebody_parameters'])->name('setting.updatebody_parameters');
    Route::any('/deletetest_parameters', [SettingController::class, 'deletebody_parameters'])->name('setting.deletebody_parameters');

    Route::any('/donor_result_parameters_list', [SettingController::class, 'donor_result_parameters_list'])->name('setting.donor_result_parameters_list');
    Route::any('/adddonor_result_parameters', [SettingController::class, 'adddonor_result_parameters'])->name('setting.adddonor_result_parameters');
    Route::any('/storedonor_result_parameters', [SettingController::class, 'storedonor_result_parameters'])->name('setting.storedonor_result_parameters');

    // Settings routes
    Route::middleware('permission:manage_settings')->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('setting.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('setting.update');
        Route::get('states-list', [SettingController::class, 'getStates'])->name('states-list');
        Route::get('cities-list', [SettingController::class, 'getCities'])->name('cities-list');
    });
// });

require __DIR__.'/auth.php';
