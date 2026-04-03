<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateServicesRequest;
use App\Http\Requests\UpdateServicesRequest;
use App\Models\Appointment;
use App\Models\Ethnicity;
use App\Repositories\EthnicityRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Laracasts\Flash\Flash;

class EthnicityController extends AppBaseController
{
    /** @var EthnicityRepository */
    private $servicesRepository;

    public function __construct(EthnicityRepository $servicesRepo)
    {
        $this->servicesRepository = $servicesRepo;
    }

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $status = Ethnicity::STATUS;

        return view('ethnicity.index', compact('status'));
    }

    /**
     * Show the form for creating a new ethnicity.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $data = $this->servicesRepository->prepareData();

        return view('ethnicity.create', compact('data'));
    }

    /**
     * Store a newly created Services in storage.
     *
     * @param  CreateServicesRequest  $request
     * @return Application|RedirectResponse|Redirector
     */
    public function store(CreateServicesRequest $request)
    {
        $input = $request->all();
        $this->servicesRepository->store($input);

        Flash::success(__('messages.flash.ethnicity_create'));

        return redirect(route('ethnicity.index'));
    }

    /**
     * Show the form for editing the specified ethnicity.
     *
     * @param  Ethnicity  $service
     * @return Application|Factory|View
     */
    public function edit(Ethnicity $ethnicity)
    {
        return view('ethnicity.edit', compact('ethnicity'));
    }

    /**
     * Update the specified Services in storage.
     *
     * @param  UpdateServicesRequest  $request
     * @param  Service  $service
     * @return Application|Redirector|RedirectResponse
     */
    public function update(UpdateServicesRequest $request, Ethnicity $ethnicity)
    {
        $this->servicesRepository->update($request->all(), $ethnicity);

        Flash::success(__('messages.flash.ethnicity_update'));

        return redirect(route('ethnicity.index'));
    }

    /**
     * Remove the specified Services from storage.
     *
     * @param  Ethnicity  $ethnicity
     * @return JsonResponse
     */
    public function destroy(Ethnicity $ethnicity): JsonResponse
    {

        $ethnicity->delete();

        return $this->sendSuccess(__('messages.flash.ethnicity_delete'));
    }

    /**
     * @param  Request  $request
     * @return JsonResponse
     */
    public function getCharge(Request $request)
    {
        $chargeId = $request->chargeId;
        $charge = Service::find($chargeId);

        return $this->sendResponse($charge, __('messages.flash.retrieve'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function changeServiceStatus(Request $request)
    {
        $status = Ethnicity::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);

        return $this->sendResponse($status, __('messages.flash.status_update'));
    }
}
