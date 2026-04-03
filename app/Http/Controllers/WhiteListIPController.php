<?php

namespace App\Http\Controllers;

use Flash;
use App\Models\WhitelistedIp;
use App\Repositories\WhitelistedIpRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class WhiteListIPController extends AppBaseController
{
    /** @var WhitelistedIpRepository */
    private $whitelistedIpRepository;

    public function __construct(WhitelistedIpRepository $whitelistedIpRepository)
    {
        $this->whitelistedIpRepository = $whitelistedIpRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('whitelistedIp.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $status = $this->whitelistedIpRepository->getStatus();
        return view('whitelistedIp.create', compact('status'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        if($input) {
            $ipAddress = WhitelistedIp::where('ip_address', $input['ip_address'])->first();
            if(!$ipAddress) {
                $whitelistedIp = $this->whitelistedIpRepository->store($input);
                Flash::success(__('messages.flash.ip_add'));
            } else {
                Flash::success(__('messages.flash.ip_already_add'));
            }
        } else {
            Flash::success(__('messages.flash.something_went_wrong'));
        }

        return redirect(route('whitelist-IP.index'));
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
        $status = $this->whitelistedIpRepository->getStatus();
        $whitelistedIp = WhitelistedIp::find($id);
        return view('whitelistedIp.edit', compact('status', 'whitelistedIp'));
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
        $input = $request->all();
        if($input) {

            $ipAddress = WhitelistedIp::where('ip_address', $input['ip_address'])->first();
            if(!$ipAddress) {
                $this->whitelistedIpRepository->update($input, $id);
                Flash::success(__('messages.flash.ip_update'));
            } else {
                Flash::success(__('messages.flash.ip_already_add'));
            }
        } else {
            Flash::error(__('messages.flash.something_went_wrong'));
        }

        return redirect(route('whitelist-IP.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = WhitelistedIp::find($id);
        $data->delete();

        return $this->sendSuccess(__('messages.flash.ip_delete'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function changeWhitelistIPStatus(Request $request)
    {
        $status = WhitelistedIp::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);

        return $this->sendResponse($status, __('messages.flash.status_update'));
    }
}
