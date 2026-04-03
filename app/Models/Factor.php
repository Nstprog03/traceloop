<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factor extends Model
{
    use HasFactory;

    protected $table = 'factors';

    protected $fillable = [
        'id',
        'layer',
        'trigger_vars',
        'condition',
        'actions',
        'priority',
        'rationale',
        'icd10_weight'
    ];

    protected $casts = [
        'trigger_vars' => 'array',
        'actions' => 'array',
    ];

    public $incrementing = false; // since id comes from JSON
    /**
     * Example: Compute dynamic risk if not precomputed.
     */
    public function computeRiskScore()
    {
        if ($this->risk_score == 0) {
            $this->risk_score = $this->harm_severity * (1 / max(1, $this->time_to_harm));
        }
        return $this->risk_score;
    }

    /**
     * Relationships to other Factor instances.
     * These can later be replaced with a FactorRelation model if normalized.
     */
    public function priorityRules()
    {
        return Factor::whereIn('id', $this->priority_over ?? [])->get();
    }

    public function requiredOkRules()
    {
        return Factor::whereIn('id', $this->requires_ok ?? [])->get();
    }

    public function mutuallyExclusiveRules()
    {
        return Factor::whereIn('id', $this->mutually_exclusive ?? [])->get();
    }

    public function synergisticRules()
    {
        return Factor::whereIn('id', $this->synergy_with ?? [])->get();
    }

    public function getIcd10WeightAttribute($value): float
    {
        return (float)($value ?? 1);
    }
}
