<?php
namespace App\Http\Controllers;

use App\Models\{DosingOrder,DoseOverride};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoseApprovalController extends Controller
{
    public function approve(Request $req, DosingOrder $order)
    {
        $order->update(['status'=>'approved']);
        return back()->banner('Dose approved');
    }
    public function override(Request $req, DosingOrder $order)
    {
        $data=$req->validate(['reason'=>'string|nullable','conflict_snapshot'=>'required|array']);
        DB::transaction(fn()=>[
            DoseOverride::create([...$data,'dosing_order_id'=>$order->id,'user_id'=>$req->user()->id]),
            $order->update(['status'=>'overridden'])
        ]);
        return back()->dangerBanner('Order overridden');
    }
}
