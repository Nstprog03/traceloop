<?php

namespace App\Http\Controllers;

use App\Models\loggedInUsers;
use App\Models\staffMoods;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Aws\Rekognition\RekognitionClient;
use Aws\Credentials\Credentials;
use Illuminate\Support\Facades\Auth;
use Redirect;
use App\Models\User;

class FaceDetectionController extends Controller
{

    public function detectFace(Request $request)
    {   
        // Retrieve AWS credentials from environment variables
        $awsAccessKeyId = 'AKIAS7XQVNFBU56P3WXI';
        $awsSecretAccessKey = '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';
        
        // Set up AWS Rekognition client
        $rekognition = new RekognitionClient([
            'version' => 'latest',
            'region' => 'us-east-2',
            'credentials' => new Credentials($awsAccessKeyId, $awsSecretAccessKey),
        ]);

        // Get list of user images from "user_faces" directory
        $userImages = User::select('face_login_photo')->where('face_login_photo', '!=', '')->get()->pluck('face_login_photo')->toArray();

        // Read input JSON data (captured image from webcam)
        $input = json_decode($request->getContent(), true);
        $imageData = $input['image'];

        // Call Rekognition API to detect faces in the captured image
        $result = $rekognition->detectFaces([
            'Image' => [
                'Bytes' => base64_decode($imageData),
            ],
        ]);

        // Process the result
        if (!empty($result['FaceDetails'])) {
            $numFaces = count($result['FaceDetails']);
            $faceMatch = false;

            // Compare the detected face with each user image from the database
            foreach ($userImages as $userImage) {
                if(file_exists(public_path($userImage))){
                    $sourceImage = file_get_contents(public_path($userImage));
                    $compareResult = $rekognition->compareFaces([
                        'SourceImage' => [
                            'Bytes' => $sourceImage,
                        ],
                        'TargetImage' => [
                            'Bytes' => base64_decode($imageData),
                        ],
                        'SimilarityThreshold' => 70, // adjust similarity threshold as needed
                    ]);

                    if (!empty($compareResult['FaceMatches'])) {
                        $faceMatch = true;
                        $user = User::where('face_login_photo', $userImage)->first();

                        if ($user) {
                            Auth::login($user);

                            loggedInUsers::create([
                                'user_id' => Auth::user()->id,
                                'last_active_time' => Carbon::now()->format('Y-m-d H:i:s'),
                                'loggedin_time' => Carbon::now()
                            ]);

                            staffMoods::create(['mood_type' => $request->expression, 'users_id' => Auth::user()->id]);

                            if (Auth::check()) {
                                return response()->json(['message' => "Welcome " . $user->first_name]);
                            } else {
                                return response()->json(['message' => "Failed to log in as " . $user->first_name]);
                            }
                        }
                        break;
                    }
                }
            }
            if (!$faceMatch) {
                return response()->json(['message' => 'No face match found']);
            }
            
        } else {
            return response()->json(['message' => 'No face detected in the captured image']);
        }
    }
    
    public function findUserViaFaceDetection(Request $request)
    {   
        // Retrieve AWS credentials from environment variables
        $awsAccessKeyId = 'AKIAS7XQVNFBU56P3WXI';
        $awsSecretAccessKey = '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';
        
        // Set up AWS Rekognition client
        $rekognition = new RekognitionClient([
            'version' => 'latest',
            'region' => 'us-east-2',
            'credentials' => new Credentials($awsAccessKeyId, $awsSecretAccessKey),
        ]);

        // Get list of user images from "user_faces" directory
        $userImages = User::select('face_login_photo')->where('face_login_photo', '!=', '')->get()->pluck('face_login_photo')->toArray();

        // Read input JSON data (captured image from webcam)
        $input = json_decode($request->getContent(), true);
        $imageData = $input['image'];

        // Call Rekognition API to detect faces in the captured image
        $result = $rekognition->detectFaces([
            'Image' => [
                'Bytes' => base64_decode($imageData),
            ],
        ]);

        // Process the result
        if (!empty($result['FaceDetails'])) {
            $numFaces = count($result['FaceDetails']);
            $faceMatch = false;

            // Compare the detected face with each user image from the database
            foreach ($userImages as $userImage) {
                if(file_exists(public_path($userImage))){
                    $sourceImage = file_get_contents(public_path($userImage));
                    $compareResult = $rekognition->compareFaces([
                        'SourceImage' => [
                            'Bytes' => $sourceImage,
                        ],
                        'TargetImage' => [
                            'Bytes' => base64_decode($imageData),
                        ],
                        'SimilarityThreshold' => 70, // adjust similarity threshold as needed
                    ]);

                    if (!empty($compareResult['FaceMatches'])) {
                        $faceMatch = true;
                        $user = User::where('face_login_photo', $userImage)->first();

                        return response()->json(['message' => $user->id]);
                    }
                }
            }
            if (!$faceMatch) {
                return response()->json(['message' => 'No face match found']);
            }
            
        } else {
            return response()->json(['message' => 'No face detected in the captured image']);
        }
    }

    // public function detectFace(Request $request)
    // {   
    //     // Retrieve AWS credentials from environment variables
    //     $awsAccessKeyId = 'AKIAS7XQVNFBU56P3WXI';
    //     $awsSecretAccessKey = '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';
        
    //     // Set up AWS Rekognition client
    //     $rekognition = new RekognitionClient([
    //         'version' => 'latest',
    //         'region' => 'us-east-2',
    //         'credentials' => new Credentials($awsAccessKeyId, $awsSecretAccessKey),
    //     ]);

    //     // Get list of user images from "user_faces" directory
        
    //     // $userImages = glob(public_path('uploads/staff_faces/*.jpg'));
    //     // echo "<pre>";print_r($userImages);die;
    //     // $userImages = User::select('face_login_photo')->where('face_login_photo','!=',"")->get()->toArray();
    //     // echo "<pre>";print_r($userImages);die;
    //     $userImages = User::select('face_login_photo')->where('face_login_photo', '!=', '')->get()->pluck('face_login_photo')->toArray();

    //     // Read input JSON data (captured image from webcam)
    //     $input = json_decode(file_get_contents('php://input'), true);
    //     $imageData = $input['image'];

    //     // Call Rekognition API to detect faces in the captured image
    //     $result = $rekognition->detectFaces([
    //         'Image' => [
    //             'Bytes' => base64_decode($imageData),
    //         ],
    //     ]);

    //     // Process the result
    //     if (!empty($result['FaceDetails'])) {
    //         $numFaces = count($result['FaceDetails']);
    //         $faceMatch = false;

    //         // Compare the detected face with each user image from the database
    //         foreach ($userImages as $userImage) {
    //             $sourceImage = file_get_contents(public_path($userImage));
    //             $compareResult = $rekognition->compareFaces([
    //                 'SourceImage' => [
    //                     'Bytes' => $sourceImage,
    //                 ],
    //                 'TargetImage' => [
    //                     'Bytes' => base64_decode($imageData),
    //                 ],
    //                 'SimilarityThreshold' => 70, // adjust similarity threshold as needed
    //             ]);

    //             if (!empty($compareResult['FaceMatches'])) {
    //                 $faceMatch = true;
    //                 $user = User::where('face_login_photo', $userImage)->first();

    //                 if ($user) {
    //                     Auth::login($user);

    //                     if (Auth::check()) {
    //                         return response()->json(['message' => 'Face match found. Logged in as ' . $user->email]);
    //                     } else {
    //                         return response()->json(['message' => 'Failed to log in as ' . $user->email]);
    //                     }
    //                 }
    //                 break;
    //             }
    //         }
    //         if (!$faceMatch) {
    //             echo json_encode(['message' => 'No face match found']);
    //         }
    //         // echo $faceMatch;
    //         // die;
    //         // if ($faceMatch) {

    //         //     Auth::attempt([
    //         //         'email' => 'Oren@bloodbank.com',
    //         //         'password' => '6286008825'
    //         //     ]);
    //         //     // echo json_encode(['message' => 'Face match found']);
    //         //     if (Auth::check()) {
    //         //         // User is logged in as the super admin
    //         //         // return Redirect::route('admin.dashboard');
    //         //         return response()->json(['message' => 'Face match found. Logged in as super admin']);
    //         //     } else {
    //         //         return response()->json(['message' => 'Failed to log in as super admin']);
    //         //     }
    //         // } else {
    //         //     echo json_encode(['message' => 'No face match found']);
    //         // }
    //     } else {
    //         echo json_encode(['message' => 'No face detected in the captured image']);
    //     }
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
