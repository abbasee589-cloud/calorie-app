<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CouponController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware(["auth:sanctum"])->group(function () {
    Route::get('userDashboard', [UserController::class, 'userDashboard']);
 Route::post('/store_challange', [UserController::class, 'store_challange']);
 Route::get('/user_activity', [UserController::class, 'userActivity']);

});
Route::post('/store_user', [UserController::class, 'store']);
Route::post('login', [AuthController::class, 'login']);
Route::post('/store_resturants', [CouponController::class, 'store_resturnat']);
Route::Get('/index', [CouponController::class, 'index']);
Route::post('/store_coupon', [CouponController::class, 'store']);
Route::post('/markasread/{id}', [CouponController::class, 'markAsUsed']); 

