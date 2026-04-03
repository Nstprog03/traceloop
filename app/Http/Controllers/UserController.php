<?php

namespace App\Http\Controllers;

use App\DataTable\UserDataTable;
use App\Http\Requests\CreateQualificationRequest;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateChangePasswordRequest;
use App\Http\Requests\UpdateUserProfileRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\loggedInUsers;
use App\Models\staffMoods;
use App\Models\User;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laracasts\Flash\Flash;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Yajra\DataTables\DataTables;

class UserController extends AppBaseController
{
    /**
     * @var UserRepository
     */
    public $userRepo;

    /**
     * UserController constructor.
     *
     * @param  UserRepository  $userRepository
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepo = $userRepository;
    }

    /**
     * @return Application|Factory|View
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    /**
     * @param  UpdateUserProfileRequest  $request
     * @return Application
     */
    public function updateProfile(UpdateUserProfileRequest $request)
    {
        // print_r($request->all());die;
        $this->userRepo->updateProfile($request->all());
        Flash::success(__('messages.flash.user_profile_update'));
        return redirect(route('profile.setting'));
    }

    /**
     * @param  UpdateChangePasswordRequest  $request
     * @return JsonResponse
     */
    public function changePassword(UpdateChangePasswordRequest $request)
    {
        $input = $request->all();

        try {
            /** @var User $user */
            $user = Auth::user();
            if (! Hash::check($input['current_password'], $user->password)) {
                return $this->sendError(__('messages.flash.current_invalid'));
            }
            $input['password'] = Hash::make($input['new_password']);
            $user->update($input);

            return $this->sendSuccess(__('messages.flash.password_update'));
        } catch (Exception $e) {
            throw new UnprocessableEntityHttpException($e->getMessage());
        }
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function getStates(Request $request)
    {
        $countryId = $request->data;
        $states = getStates($countryId);

        return $this->sendResponse($states, __('messages.flash.retrieve'));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function getCity(Request $request)
    {
        $state = $request->state;
        $cities = getCities($state);

        return $this->sendResponse($cities, __('messages.flash.retrieve'));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function updateLanguage(Request $request): JsonResponse
    {
        $language = $request->get('language');

        $user = getLogInUser();
        $user->update(['language' => $language]);

        return $this->sendSuccess(__('messages.flash.language_update'));
    }

    /**
     * @param  int  $id
     *  @return RedirectResponse
     */
    public function impersonate($id)
    {
        $user = User::findOrFail($id);
        getLogInUser()->impersonate($user);

        return redirect()->route('admin.dashboard');
    }

    /**
     * @return RedirectResponse
     */
    public function impersonateLeave()
    {
        getLogInUser()->leaveImpersonation();

        return redirect()->route('admin.dashboard');
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function emailVerified(Request $request)
    {
        $user = User::findOrFail($request->id);
        if ($request->value) {
            $user->update([
                'email_verified_at' => Carbon::now(),
            ]);
        } else {
            $user->update([
                'email_verified_at' => null,
            ]);
        }

        return $this->sendResponse($user, __('messages.flash.verified_email'));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function emailNotification(Request $request)
    {
        $input = $request->all();
        $user = getLogInUser();
        $user->update([
            'email_notification' => isset($input['email_notification']) ? $input['email_notification'] : 0,
        ]);

        return $this->sendResponse($user, __('messages.flash.email_notification'));
    }

    /**
     * @param $userId
     * @return JsonResponse
     */
    public function resendEmailVerification($userId)
    {
        $user = User::findOrFail($userId);
        if ($user->hasVerifiedEmail()) {
            return $this->sendError(__('messages.flash.user_already_verified'));
        }

        $user->sendEmailVerificationNotification();

        return $this->sendSuccess(__('messages.flash.notification_send'));
    }

    /**
     * @return JsonResponse
     */
    public function updateDarkMode(): JsonResponse
    {
        $user = Auth::user();
        $darkEnabled = $user->dark_mode == true;
        $user->update([
            'dark_mode' => ! $darkEnabled,
        ]);

        return $this->sendSuccess(__('messages.flash.theme_change'));
    }

    public function user()
    {
        $users = User::select('users.*','roles.display_name')
                ->leftJoin('roles','roles.id','users.type')
                ->orderBy('users.id','desc')
                ->get();

        // echo "<pre>";print_r($users);die;
        return view('usermanagement.userlist',compact('users'));
    }

    public function edituser($id,Request $request)
    {
        // return view('usermanagement.edituser');

        $user = User::find($id);
        // echo "<pre>";print_r($user);die;

        // Check if the note type exists
        if ($user) {
            // You can pass the $notetype to your view or perform any other necessary actions
            return view('usermanagement.edituser', compact('user'));
        }

        // Handle the case where the note type is not found
        return redirect()->route('users.list')->with('error', 'Note type not found');
    }

    public function updateuser(Request $request)
    {
        $data = $request->all();
        // echo "<pre>";
        // print_r($data);
        // die;
        try {

            // Find the user by ID
            $user = User::find($request->id);

            // Check if the user exists
            if ($user) {
                // Handle file upload
                $data['first_name'] = trim($data['first_name']);

                // Check if the image is present in the request
                if ($request->hasFile('face_login_photo')) {
                    $image = $request->file('face_login_photo');

                    // Use first_name as the filename
                    // $imageName = $data['first_name'] . '_' . time() . '.' . $image->getClientOriginalExtension();
                    $imageName = $data['first_name'] . '.' . $image->getClientOriginalExtension();

                    // Move the uploaded file to the desired directory
                    $image->move(public_path('/uploads/staff_faces/'), $imageName);

                    // Update the data array with the image path
                    $data['face_login_photo'] = '/uploads/staff_faces/' . $imageName;
                    
                    $user = User::find($request->id);
                    $user->update([
                        'face_login_photo' => $data['face_login_photo'],
                    ]);

                    // Set success message
                    return redirect()->route('users.list')->with('success', 'User photo updated successfully');
                }

                // Add other fields you want to update here

                // Set success message (if no file is uploaded)
                return redirect()->route('users.list')->with('success', 'User information updated successfully');
            } else {
                // Set error message
                return redirect()->route('users.list')->with('error', 'User not found');
            }
        } catch (\Exception $e) {
            // Set error message
            return redirect()->route('users.list')->with('error', 'Error updating user: ' . $e->getMessage());
        }
    }

    // public function updateuser(Request $request)
    // {
    //     // Validate the request data
    //     $request->validate([
    //         'first_name' => 'required|string',
    //         'last_name' => 'required|string',
    //         'email' => 'required|email',
    //         'face_login_photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust the validation rules as needed
    //     ]);

    //     // Get all request data
    //     $data = $request->all();

    //     // Check if the image is present in the request
    //     if ($request->hasFile('face_login_photo')) {
    //         $image = $request->file('face_login_photo');

    //         // Generate a unique filename for the image
    //         $imageName = time() . '_' . $image->getClientOriginalName();

    //         // Move the uploaded file to the desired directory
    //         $image->move(public_path('/uploads/staff_faces/'), $imageName);

    //         // Update the data array with the image path
    //         $data['face_login_photo'] = '/uploads/staff_faces/' . $imageName;
    //     }

    //     // Now you can use the $data array to update the user in your database
    //     // For example, assuming you have a User model:
    //     // User::where('id', $data['id'])->update($data);

    //     // For testing, print the updated data
    //     echo "<pre>";
    //     print_r($data);
    //     die;
    // }

    public function loginAs(User $user)
    {
        // echo "<pre>";print_r($user);die;
        $adminUser = Auth::user();

        // Check if the authenticated user is not null
        if ($adminUser) {
            // Log in as the selected user
            Auth::login($user);

            loggedInUsers::updateOrCreate([
                'user_id' => Auth::user()->id
            ],
            [
                'user_id' => Auth::user()->id,
                'last_active_time' => Carbon::now()->format('Y-m-d H:i:s'),
                'loggedin_time' => Carbon::now()
            ]);

            // Redirect to some page after successful login
            return redirect()->route('admin.dashboard');
        }

        // Redirect back with an error message if the admin user is not authenticated
        return redirect()->back()->with('error', 'You do not have permission to perform this action.');
    }

    public function checkUserType(){
        if(isset($_GET['args'])){
            $basedecode = base64_decode($_GET['args']);
            $jsondecode = json_decode($basedecode, true);

            if(isset($jsondecode['donor_id'])){
                Auth::guard('donors')->loginUsingId($jsondecode['donor_id']);

                if(Auth::guard('donors')->check()){
                    return redirect('donor_form');
                }
                else{
                    return '<script>location.href="https://superherobio.com?error=User not found";</script>';
                }
            }
            else{
                Auth::loginUsingId($jsondecode['user_id']);

                if(Auth::check()){
                    return redirect('admin/dashboard');
                }
                else{
                    return '<script>location.href="https://superherobio.com?error=User not found";</script>';
                }
            }
        }
    }

    public function moodsIndex(){
        $adminUser = Auth::user();
        $staffMoods = staffMoods::latest()->first();
        $mood = $staffMoods?$staffMoods->mood_type:null; 
        return view('usermanagement.staff_moods',compact('mood'));
    }

    public function loggedInUsers(){
        return view('usermanagement.users_logged_in');
    }

    public function updateUserTime(){
        $getlastlogindata = loggedInUsers::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->first();
        return loggedInUsers::updateOrCreate([
            'id' => $getlastlogindata->id
        ],
        [
            'user_id' => Auth::user()->id,
            'last_active_time' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }
}
