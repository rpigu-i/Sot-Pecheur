<?php

use App\Http\Controllers\PracticeInboxController;
use App\Http\Controllers\PracticeDraftController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [PracticeInboxController::class, 'index'])->name('practice.index');
Route::post('/practice/{scenario}', [PracticeInboxController::class, 'answer'])->name('practice.answer');
Route::get('/practice/review/draft', [PracticeDraftController::class, 'index'])->name('practice.review');
Route::post('/practice/review/draft', [PracticeDraftController::class, 'generate'])->name('practice.generate');
Route::post('/practice/review/{draft}/approve', [PracticeDraftController::class, 'approve'])->name('practice.approve');
