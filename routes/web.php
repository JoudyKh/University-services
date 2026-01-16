<?php

use App\Http\Controllers\AdminstrativeMemberController;
use App\Http\Controllers\FacultyMemberController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
})->name('index');

/** 
 * @NOTE 
 * use  this way : 
 *  Route::get('create', [EmployeeController::class,'create']);
 *  when you use this way instead  you will have the ability to use goto extention to go to the function immeditly . 
 */
// 1,2
Route::middleware(['auth:sanctum', 'check.user.role'])->group(function () {
    Route::resource('faculty-members',FacultyMemberController::class);
    Route::resource('adminstrative-members',AdminstrativeMemberController::class);
    Route::get('logout', [AdminController::class, 'logout'])->name('logout');
});


// Route::get('/', [AdminController::class, 'index'])->name('index');
Route::post('login', [AdminController::class, 'login'])->name('login');

