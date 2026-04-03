<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RuleTraceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'rule'     => $this->rule_name ?? 'root',
            'layer'    => $this->layer     ?? null,
            'verdict'  => $this->verdict   ?? null,
            'children' => collect($this->trace['children'] ?? [])->map(fn($c)=>new self((object)$c)),
        ];
    }
}
