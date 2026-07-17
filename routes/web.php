<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/chat', 'chat')->name('chat');

Route::post('/chat/stream', [ChatController::class, 'stream'])->name('chat.stream');

Route::get('/health', fn () => response()->json(['ok' => true]));
