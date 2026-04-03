<?php

namespace App\Http\Controllers;

use App\Models\donorsSuperheroBio;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class newApplicantsController extends Controller
{
    public function index(){
        return view('new_applicants.index');
    }

    public function signupdonors(){
        return view('new_applicants.signup_donors');
    }

    public function getBookingSlots(Request $request){
        $fetchBookingSlots = donorsSuperheroBio::whereDate('booking_date', $request->request_date)->whereNotNull('booking_time')->get();

        $bookings = [];

        foreach($fetchBookingSlots as $row){
            $bookings[] = [
                'booking_date' => $row['booking_date'],
                'booking_time' => $row['booking_time'],
            ];
        }

        $availability = [];

        // Initialize availability for all hours from 00 to 23
        for ($hour = 8; $hour < 21; $hour++) {
            $hourStr = str_pad($hour, 2, '0', STR_PAD_LEFT); // Format hour as two digits
            $availability[$hourStr] = [
                '00' => 0,
                '05' => 0,
                '10' => 0,
                '15' => 0,
                '20' => 0,
                '25' => 0,
                '30' => 0,
                '35' => 0,
                '40' => 0,
                '45' => 0,
                '50' => 0,
                '55' => 0,
            ];
        }

        // Loop through each booking
        foreach ($bookings as $booking) {
            $hour = date('H', strtotime($booking['booking_time']));
            $minute = date('i', strtotime($booking['booking_time']));

            // Increment the count for the specific minute
            if(isset($availability[$hour][$minute])){
                $availability[$hour][$minute]++;
            }
        }

        $fetchBookingSlotsLimit = Setting::where('key', 'booking_slots')->first();

        // Loop through the availability array to set statuses
        foreach ($availability as $hour => &$minutes) {
            foreach ($minutes as $minute => $count) {
                // If the count reaches the booking slot limit, mark as 'Almost Full'
                if ($count >= $fetchBookingSlotsLimit->value) {
                    $minutes[$minute] = 'Almost Full';
                }
                // Check if the count is between half of the limit and the limit itself
                elseif ($count >= ($fetchBookingSlotsLimit->value / 2) && $count < $fetchBookingSlotsLimit->value) {
                    $minutes[$minute] = 'Half Full';
                }
                // If the count reaches double the limit, mark as 'Unavailable'
                elseif ($count >= ($fetchBookingSlotsLimit->value * 2)) {
                    $minutes[$minute] = 'Unavailable';
                }
                // Otherwise, mark it as 'Available'
                else {
                    $minutes[$minute] = 'Available';
                }
            }
        }        

        // Output the final availability array as JSON
        return json_encode(['status' => true, 'data' => $availability]);
    }

    public function fetchCurrentAppointments(Request $request){
        $fetchData = donorsSuperheroBio::where('booking_date', $request->date)->where('booking_time', Carbon::parse($request->time)->format('H:i:s'))->get();

        return json_encode(['success' => true, 'message' => $fetchData]);
    }

    public function createDonor(){
        $time = Carbon::parse($_GET['time'])->format('H:i:s');
        $date = Carbon::parse($_GET['date'])->format('Y-m-d');

        return view('new_applicants.create_donor', compact('time', 'date'));
    }

    public function saveDonor(Request $request){
        $image = isset($request->image) ? $request->image : '';

        $fileName = 'donor_face_id_' . uniqid() . '.png';

        $imageData = base64_decode($image);

        $uploadsDir = '/var/www/html/home/uploads/';

        // Create a unique file name
        $filePath = $uploadsDir . $fileName;

        file_put_contents($filePath, $imageData);

        donorsSuperheroBio::updateOrCreate([
            'booking_date' => $request->date,
            'booking_time' => $request->time,
            'phone_number' => $request->phone,
            'email' => $request->email,
        ], [
            'booking_date' => $request->date,
            'booking_time' => $request->time,
            'phone_number' => $request->phone,
            'email' => $request->email,
            'image' => $fileName
        ]);

        return response()->json(['status' => 'success', 'message' => 'Slot booked successfully!']);
    }
}
