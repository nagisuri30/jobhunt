<?php

Route::prefix('school')->name('school.')->group(function () {
    Route::get('/', 'School\Auth\LoginController@showLoginForm');
    Route::get('/login', 'School\Auth\LoginController@showLoginForm')->name('login');
    Route::post('/login', 'School\Auth\LoginController@login');
    Route::post('/logout', 'School\Auth\LoginController@logout')->name('logout');

    // Registration Routes...
    Route::get('/register', 'School\Auth\RegisterController@showRegistrationForm')->name('register');
    Route::post('/register', 'School\Auth\RegisterController@register');
    Route::get('/password/reset', 'School\Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('/password/email', 'School\Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    Route::get('/password/reset/{token}', 'School\Auth\ResetPasswordController@showResetForm')->name('password.reset');
    Route::post('/password/reset', 'School\Auth\ResetPasswordController@reset');
});
