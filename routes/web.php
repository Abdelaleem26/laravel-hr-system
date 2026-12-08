<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// واجهة الجوال التجريبية (ملف ثابت يستهلك الـ API)
Route::get('/app', function () {
    return response()->file(public_path('demo.html'));
});

// لوحة تحكم الإدارة (ملف ثابت يستهلك الـ API — نفس حسابات الدخول التجريبية)
Route::get('/admin', function () {
    return response()->file(public_path('admin.html'));
});
