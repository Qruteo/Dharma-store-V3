<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransWebhookController;

Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->middleware('throttle:midtrans-webhook');
