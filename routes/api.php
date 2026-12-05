<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/midtrans', [WebhookController::class, 'midtrans'])
    ->name('webhooks.midtrans');
