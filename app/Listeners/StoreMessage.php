<?php

namespace App\Listeners;

use App\Events\NewMessageSent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class StoreMessage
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
    public function handle(NewMessageSent $event)
    {
        // Mesaj zaten event'in içinde olduğu için tekrar kaydetmeye gerek yok.
        // Mesajı oluşturup event'e aktardığımız için bu listener'a sadece
        // bildirim gönderme gibi ek işler ekleyebiliriz.
        // Ama biz mesajı controller'da değil, burada oluşturalım ki her şey düzenli olsun.
    }
}
