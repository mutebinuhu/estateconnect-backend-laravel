<?php

namespace App\Services\Notifications;
use App\Contracts\NotificationInterface;
use Illuminate\Support\Facades\Log;

class LogNotificationService implements NotificationInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }

    public function send(string $reciepient, string $message):void
    {
        Log::info("Notification Service",[
            "reciepient"=>$reciepient,
            "message"=>$message
        ]);
    }
    
}
