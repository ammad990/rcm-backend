<?php

namespace App\Events;

use App\Models\TaskOwnerRule;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UpdatedTaskOwnerRuleEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $taskOwnerRule;

    /**
     * Create a new event instance.
     *
     * @param TaskOwnerRule $taskOwnerRule
     */
    public function __construct(TaskOwnerRule $taskOwnerRule)
    {
        $this->taskOwnerRule = $taskOwnerRule;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
