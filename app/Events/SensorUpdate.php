<?php 

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class SensorUpdate
{
    use Dispatchable;

    public string $slug;
    public float $value;

    public function __construct(string $slug, float $value)
    {
        $this->slug = $slug;
        $this->value = $value;
    }
}