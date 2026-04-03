<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class FetchEhrWeights
{
    public function __construct(private Client $http) {}

    /** Return map: [ 'I27.0' => 0.40, 'N17.9' => 0.65 ] */
    public function __invoke(string $patientId): array
    {
        $url  = config('services.fhir.base')."/Patient/{$patientId}/Condition";
        $json = $this->http->get($url, ['headers'=>['Accept'=>'application/fhir+json']])
                           ->getBody()->getContents();
        $conds = json_decode($json, true)['entry'] ?? [];

        $map = [];
        foreach ($conds as $e) {
            $icd = $e['resource']['code']['coding'][0]['code'] ?? null;
            if ($icd) { $map[$icd] = $this->ω($icd); }
        }
        Cache::put("icd10:$patientId", $map, now()->addMinutes(10));

        /** broadcast so Livewire chips refresh */
        event(new \App\Events\PhenotypeUpdated($patientId, $map));

        return $map;
    }

    private function ω(string $icd): float
    {
        return config('traceloop.icd10_omega')[$icd] ?? 1.0;
    }
}
