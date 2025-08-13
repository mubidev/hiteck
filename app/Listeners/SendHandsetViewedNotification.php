<?php

namespace App\Listeners;

use App\Events\HandsetViewedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendHandsetViewedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(HandsetViewedEvent $event): void
    {
        foreach ($event->handset as $handset) {
            Log::info('Handset viewed: ID: ' . $handset->id . ' | Name: ' . $handset->name . ' | Timestamp: ' . now());
        }
    }
}
