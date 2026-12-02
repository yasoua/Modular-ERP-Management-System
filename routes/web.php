<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\UserSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('dashboard')->middleware('auth');

Route::resource('cadre', SchoolController::class);
Route::get('cadrealhamdaniya', [SchoolController::class, 'cadreAlhamdaniya'])->name('cadreAlhamdaniya');
Route::get('cadrebartillah', [SchoolController::class, 'cadreBartillah'])->name('cadreBartillah');
Route::get('cadrequeer', [SchoolController::class, 'cadreQueer'])->name('cadreQueer');
Route::get('/cadrebackup', [SchoolController::class, 'cadrebackup'])->name('cadrebackup');

Route::resource('employee', EmployeeController::class);
Route::get('cadre-employee/{id}', [EmployeeController::class, 'cadreEmployee'])->name('cadre.employee');
Route::get('/employeebackup', [EmployeeController::class, 'backup'])->name('employeebackup');

Route::resource('approval', ApprovalController::class);
Route::get('approval-all/{id}', [ApprovalController::class, 'allApproval'])->name('approval.all');
Route::put('/delete-old-records', [ApprovalController::class, 'approverdelete'])->name('delete.old.records');

Route::get('/users', [UserSessionController::class, 'ShowUsers'])->name('users.index');
Route::get('user_show', [UserSessionController::class, 'user_show']);
Route::post('user-edit', [UserSessionController::class, 'user_edit']);

Auth::routes();
