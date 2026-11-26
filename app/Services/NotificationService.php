<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function notify(
        User|int $user,
        string $title,
        string $message,
        string $type = 'STATUS_UPDATE',
        ?int $shipmentId = null,
        ?array $data = null
    ): Notification {
        $userId = $user instanceof User ? $user->id : $user;

        return Notification::create([
            'user_id' => $userId,
            'shipment_id' => $shipmentId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
            'data' => $data,
        ]);
    }
}

