<?php
namespace App\Events;

use App\Models\Conflict;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class ConflictBroadcast implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;
    public function __construct(public Conflict $conflict) {}
    public function broadcastOn(): Channel { return new PrivateChannel('conflicts'); }
    public function broadcastAs(): string    { return 'conflict.created'; }
    public function broadcastWith(): array   { return ['id'=>$this->conflict->id,'layer'=>$this->conflict->layer,'therapies'=>[$this->conflict->therapy_a,$this->conflict->therapy_b],'severity'=>$this->conflict->severity,'time'=>$this->conflict->created_at->toIso8601String()]; }
}
