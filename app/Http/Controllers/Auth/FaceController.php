<?php

namespace App\Http\Controllers\Auth;

use App\Models\loggedInUsers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Aws\Rekognition\RekognitionClient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FaceController extends Controller
{
    /**
     * Handle an face authentication request
    */
    public function faceAuthentication(Request $request) 
    {
        $file = $request->file('imageFile');
        $users = User::all();
        $data = [];
    
        foreach ($users as $user) {
            if ($user->media->count() > 0) {
                $matchFace = false;
                $original_image = $user->media[0]->original_url;
                if($original_image) {
                    $facematches = $this->compareFaces($original_image, $file);
                    if($facematches) {
                        foreach ($facematches as $facematch) {
                            $similarity = number_format(round($facematch['Similarity'], 2), 2);
                            if ($similarity >= 90) {
                                $matchFace = true;
                                break; // Stop the loop after finding a match.
                            } else {
                                $matchFace = false;
                            }
                        }
                        if ($matchFace) {
                            $data = [
                                'message' => 'Face authentication successful',
                                'success' => true,
                                'similarity' => $facematches,
                            ];
                            Auth::login($user);

                            loggedInUsers::updateOrCreate([
                                'user_id' => Auth::user()->id
                            ],
                            [
                                'user_id' => Auth::user()->id,
                                'last_active_time' => Carbon::now()->format('Y-m-d H:i:s'),
                                'loggedin_time' => Carbon::now()
                            ]);
                            break;
                        } else {
                            $data = [
                                'message' => 'Face authentication failed',
                                'success' => false,
                                'similarity' => $facematches,
                            ];
                        }
                    } else {
                        $data = [
                            'message' => 'Face authentication failed',
                            'success' => false,
                            'similarity' => $facematches,
                        ];
                    }
                } else {
                    $data = [
                        'message' => 'No media found for any user. Please upload media for at least one user.',
                        'success' => false,
                        'similarity' => [],
                    ];
                }
            }
        }
    
        return response()->json(['data' => $data]);
    }    

    private function base64_to_jpeg($base64Image)
    {
        $data = explode(',', $base64Image);
        $imageData = base64_decode($data[1]);
        
        return $imageData;
    }

    public function compareFaces($original_image, $webcameImage)
    {
        try {
            $rekognitionClient = new RekognitionClient([
                'version' => 'latest',
                'region' => 'ap-south-1', // Replace with your desired AWS region
            ]);
            
            $sourceImage = file_get_contents($original_image);
            $targetImage = file_get_contents($webcameImage);
            
            $response = $rekognitionClient->compareFaces([
                'SourceImage' => [
                    'Bytes' => $sourceImage,
                ],
                'TargetImage' => [
                    'Bytes' => $targetImage,
                ],
            ]);
            
            $faceMatches = $response['FaceMatches'];
            return $faceMatches;
            
        } catch (\Exception $e) {
            return $e;
        }
    }
}
