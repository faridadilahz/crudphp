<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/navbarhalo', function () {
    return view('navbarhalo');
});

Route::get('/smk4', function () {
    return view('index');
});

Route::get('/template', function () {
    return view('indextemplate');
});

Route::get('/template1', function () {
    return view('layout.header');
});