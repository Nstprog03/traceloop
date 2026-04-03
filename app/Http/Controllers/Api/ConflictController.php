<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RuleTraceResource;
use App\Models\Conflict;
use Illuminate\Http\JsonResponse;

class ConflictController extends Controller
{
    public function show(Conflict $conflict): JsonResponse
    {
        $trace = $conflict->traces()->latest()->firstOrFail();
        return response()->json(new RuleTraceResource($trace));
    }
}
