<?php

use App\Http\Controllers\MessageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// Bu route, React uygulamanızın mesajları göndermesini sağlar.
// Şimdilik kimlik doğrulaması (authentication) yok.
Route::post('/messages', [MessageController::class, 'store']);

// Bu, Laravel'in yayın (broadcasting) rotalarını otomatik olarak oluşturur.
// Yetkilendirme rotası (/api/broadcasting/auth) da dahil.
Broadcast::routes(['prefix' => 'api']);

// Bu standart bir Sanctum rotasıdır. Şu an ihtiyacımız yok ama kalsın.
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});