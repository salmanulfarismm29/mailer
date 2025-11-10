<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('send-emails', [App\Http\Controllers\MailController::class, 'sendMail'])->name('send.emails');
