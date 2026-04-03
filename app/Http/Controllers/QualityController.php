<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Laracasts\Flash\Flash;

class QualityController extends AppBaseController
{

    public function __construct()
    {}

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('quality.index');
    }

    /**
     * Show the form for creating a new quality.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
    }

    /**
     * Store a newly created qualities in storage.
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function store()
    {
    }

    /**
     * Show the form for editing the specified quality.
     *
     * @return Application|Factory|View
     */
    public function edit()
    {
    }

    /**
     * Update the specified qualities in storage.
     *
     * @return Application|Redirector|RedirectResponse
     */
    public function update()
    {
    }

    /**
     * Remove the specified qualities from storage.
     *
     * @return JsonResponse
     */
    public function destroy(): JsonResponse
    {
    }
}
