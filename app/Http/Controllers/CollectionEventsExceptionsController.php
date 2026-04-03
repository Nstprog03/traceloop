<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CollectionExceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

class CollectionEventsExceptionsController extends AppBaseController
{
    /**
     * @return JsonResponse
    */
    // get the collection exception based on the collection event
    public function getCollectionException(Request $request)
    {
        if($request->collection_event_id) {
            $exceptions = CollectionExceptions::where('collection_event_id',$request->collection_event_id)->get();
        }

        return $this->sendResponse($exceptions, '');
    }
}
