<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'stack' => [
            'laravel' => Application::VERSION,
            'vue' => '3.5',
        ],
    ]);
});
