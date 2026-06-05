<?php
// app/Events/DeviceStatusUpdated.php
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class DeviceStatusUpdated implements ShouldBroadcast
{
    public $device_id;
    public $status;

    public function __construct($device_id, $status)
    {
        $this->device_id = $device_id;
        $this->status = $status;
    }

    public function broadcastOn()
    {
        return new Channel('devices');
    }
}