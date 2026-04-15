<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/katalog', function () {
    return view('katalog');
});

Route::get('/bantuan', function () {
    return view('bantuan');
});

Route::get('/home', function () {
    return view('welcome');
});

Route::get('/event-detail', function () {
    return view('event-detail');
});

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/ticket', function () {
    return view('ticket');
});

Route::get('/dashboard', function () {
    return view('admin/dashboard');
});

Route::get('/dashboard-event', function () {
    return view('admin/events');
});

Route::get('/dashboard-transaction', function () {
    return view('admin/transactions');
});