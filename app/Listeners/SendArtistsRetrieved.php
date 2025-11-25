<?php

namespace App\Listeners;

use App\Events\ArtistsRetrieved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendArtistsRetrieved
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
    public function handle(ArtistsRetrieved $event): void
    {
        //
        logger("We are here in the artists");
        logger($event->message);
    }
}
