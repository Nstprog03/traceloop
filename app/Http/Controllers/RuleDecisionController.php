<?php
namespace App\Http\Controllers;

use App\Models\RuleDecision; // model for logged entries
use Illuminate\Http\Request;

class RuleDecisionController extends Controller
{
    public function latest()
    {
        return RuleDecision::orderBy('timestamp', 'desc')
            ->limit(50)
            ->get();
    }
}
