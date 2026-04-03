<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class BookingSlotsController extends Controller
{
    public function index(){
        $slots = Setting::where('key', 'booking_slots')->first();

        if(empty($slots)){
            Setting::insert(['key' => 'booking_slots', 'value' => 5]);
        }
        
        $slots = Setting::where('key', 'booking_slots')->first();

        return response()->json(['status' => true, 'message' => $slots->value]);
    }

    public function updateSlotsLimitValue(Request $request){
        $slots = Setting::where('key', 'booking_slots')->update(['value' => $request->value]);

        if($slots){
            return response()->json(['status' => 'success', 'message' => 'Slot booking value changed successfully!']);
        }
        else{
            return response()->json(['status' => 'error', 'message' => 'Opps Something went wrong! Please try again later.']);
        }
    }
}
