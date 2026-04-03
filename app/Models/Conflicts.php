<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conflicts extends Model
{
    use HasFactory;

    protected $table = 'conflicts';

    public const STATUS_ACTIVE   = 0;   // alert shown, UNACKNOWLEDGED
    public const STATUS_ACKED    = 1;   // ACK or OVERRIDE → still risky
    public const STATUS_RESOLVED = 2;   // risk objectively cleared

    protected $fillable = [
        'kind',
        'severity',
        'scope',
        'reason',
        'orders',
        'resolution',
        'sensor_reading_id',
        'lab_reading_id',
        'risk_score',
        'keep_by_cutoff',
        'status'
    ];

    protected $casts = [
        'orders' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Optional relationship to sensor_readings table
     */
    public function sensorReading()
    {
        return $this->belongsTo(SensorReading::class, 'sensor_reading_id');
    }

    public function labReading()
    {
        return $this->belongsTo(LabReading::class, 'lab_reading_id');
    }
	
	public function getLayersAttribute(): array
	{
		// Map of layer => bool (true if triggered)
		return [
			'L0' => $this->type === 'vital_override',
			'L1' => $this->type === 'guardrail' || $this->severity === 'warning',
			'L2' => $this->type === 'optimizer',
		];
	}

	public function toDecisionTree(): array
	{
		// Example of transforming conflict details json into UI nodes
		return json_decode($this->decision_tree_json, true) ?? [];
	}

	public function approve($user): void
	{
		$this->approved_by = $user->id;
		$this->approved_at = now();
		$this->save();
	}
	
	public function traces(): HasMany { return $this->hasMany(ConflictTrace::class); }

    // group by therapy pair & layer within 30-s window
    public function scopeGrouped(Builder $q): Builder
    {
        return $q->where('created_at', ">=", Carbon::now()->subSeconds(30))
                 ->selectRaw('MAX(id) as id, therapy_a, therapy_b, layer')
                 ->groupBy('therapy_a','therapy_b','layer');
    }

    public function scopeAboveRiskCutoff($query, float $cutoff): \Illuminate\Database\Eloquent\Builder
    {
        // If your column is named differently, update 'risk_score' accordingly
        return $query->where('risk_score', '>=', $cutoff);
    }

    public function getPolicyTagAttribute(): ?string
    {
        return $this->attributes['kind'] ?? null;
    }

    // requiresAck from severity
    public function getRequiresAckAttribute(): bool
    {
        $sev = strtolower((string)($this->attributes['severity'] ?? ''));
        return in_array($sev, ['high', 'critical'], true);
    }

    // recommendation from reason -> first orders[].rule
    public function getRecommendationAttribute(): ?string
    {
        $reason = trim((string)($this->attributes['reason'] ?? ''));
        if ($reason !== '') return $reason;

        $firstRule = $this->orders[0]['rule'] ?? null;
        return $firstRule ? (string)$firstRule : null;
    }

    // loopId = scope (string) fallback to sensor_reading_id
    public function getLoopIdAttribute(): ?string
    {
        return $this->attributes['scope']
            ?? (isset($this->attributes['sensor_reading_id']) ? (string)$this->attributes['sensor_reading_id'] : null);
    }
}
