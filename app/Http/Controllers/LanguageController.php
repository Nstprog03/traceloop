<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateLanguageRequest;
use App\Http\Requests\UpdateLanguageRequest;
use App\Models\Language;
use App\Repositories\LanguageRepository;
use Flash;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Http\Request;

class LanguageController extends AppBaseController
{
    /** @var LanguageRepository */
    private $LanguageRepository;

    public function __construct(LanguageRepository $LanguageRepo)
    {
        $this->LanguageRepository = $LanguageRepo;
    }

    /**
     * Display a listing of the Language.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('language.index');
    }

    /**
     * Show the form for creating a new Language.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $status = $this->LanguageRepository->getStatus();

        return view('language.create', compact('status'));
    }

    /**
     * Store a newly created Language in storage.
     *
     * @param  CreateLanguageRequest  $request
     * @return Application|Redirector|RedirectResponse
     */
    public function store(CreateLanguageRequest $request)
    {
        $input = $request->all();
        $this->LanguageRepository->store($input);

        Flash::success(__('messages.flash.language_create'));

        return redirect(route('language.index'));
    }

    /**
     * @param  Language  $language
     * @return Application|Factory|View
     */
    public function show(Language $language)
    {
        $language = Language::findOrFail($language['id']);

        return view('language.show', compact('language'));
    }

    /**
     * Show the form for editing the specified Language.
     *
     * @param  Language  $language
     * @return Application|Factory|View
     */
    public function edit(Language $language)
    {
        $status = $this->LanguageRepository->getStatus();

        return view('language.edit', compact('language', 'status'));
    }

    /**
     * Update the specified Language in storage.
     *
     * @param  UpdateLanguageRequest  $request
     * @param  Language  $language
     * @return Application|RedirectResponse|Redirector
     */
    public function update(UpdateLanguageRequest $request, Language $language)
    {
        $this->LanguageRepository->update($request->all(), $language->id);

        Flash::success(__('messages.flash.language_update'));

        return redirect(route('language.index'));
    }

    /**
     * Remove the specified Language from storage.
     *
     * @param  Language  $language
     * @return JsonResponse
     */
    public function destroy(Language $language)
    {
        $language->delete();

        return $this->sendSuccess(__('messages.flash.language_delete'));
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function changeLanguageStatus(Request $request)
    {
        $status = Language::findOrFail($request->id);
        $status->update(['status' => ! $status->status]);

        return $this->sendResponse($status, __('messages.flash.status_update'));
    }
}
