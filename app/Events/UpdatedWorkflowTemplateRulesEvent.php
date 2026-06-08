<?php

namespace App\Events;

use App\Models\User;
use App\Models\WorkflowTemplate;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UpdatedWorkflowTemplateRulesEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $workflowTemplate;
    public $user;

    /**
     * Create a new event instance.
     *
     * @param WorkflowTemplate $workflowTemplate
     */
    public function __construct(WorkflowTemplate $workflowTemplate, User $user)
    {
      $this->workflowTemplate = $workflowTemplate;
      $this->user = $user;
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
