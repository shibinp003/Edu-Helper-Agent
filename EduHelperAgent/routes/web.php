<?php

use App\Http\Controllers\EduHelperAgentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EduHelperAgentController::class, 'index'])->name('chat.index');
Route::post('/chat', [EduHelperAgentController::class, 'chat'])->name('chat.send');
Route::post('/chat/reset', [EduHelperAgentController::class, 'reset'])->name('chat.reset');
