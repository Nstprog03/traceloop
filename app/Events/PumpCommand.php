<?php 

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class PumpCommand
{
    use Dispatchable;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }
}
