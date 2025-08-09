<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $invoice = App\Models\User::find(1);
 
    return new App\Mail\VerifyEmail($invoice, [
        'url' => 'http://localhost:8000/'
    ]);
});
