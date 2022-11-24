<?php

use Illuminate\Support\Facades\Route;

Route::get('notices/{id}/status', 'NoticeController@changeStatus')->name('notices.status');
Route::resource('notices', 'NoticeController');
