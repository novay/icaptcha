<?php

use Illuminate\Support\Facades\Route;
use Novay\Icaptcha\Http\Controllers\IcaptchaController;

Route::group(['middleware' => ['web']], function () {
    Route::get('icaptcha', [IcaptchaController::class, 'getCaptcha'])->name('icaptcha.image');
    Route::get('icaptcha/refresh', [IcaptchaController::class, 'getCaptchaRefresh'])->name('icaptcha.refresh');
});