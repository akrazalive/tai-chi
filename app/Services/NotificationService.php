<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class NotificationService
{
    protected $baseUrl;
    protected $projectId;

    public function __construct()
    {
        $this->baseUrl = 'https://cabby.tech:4001';
        $this->projectId = 'Taggy';

    }

    public function sendUserNotification( $userId, $task)
    {
        $response = Http::post("{$this->baseUrl}/notify-task", [
            'project' => $this->projectId,
            'userId' => $userId,
            'task' => $task,
        ]);
        return $response->json();
    }

    public function sendGroupNotification( $group, $task)
    {
        $response = Http::post("{$this->baseUrl}/notify-group", [
            'project' => $this->projectId,
            'group' => $group,
            'task' => $task,
        ]);
        return $response->json();
    }
}