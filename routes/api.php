<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KategoriyaController;
use App\Http\Controllers\Api\TaminotchiController;
use App\Http\Controllers\Api\TovarController;
use App\Http\Controllers\Api\FilialController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Api\MainOmborController;
use App\Http\Controllers\Api\FilialOmborController;
use App\Http\Controllers\Api\MainKassaController;
use App\Http\Controllers\Api\OylikTolovController;
use App\Http\Controllers\Api\PulOtkazmaController;
use App\Http\Controllers\Api\SotibOlishController;
use App\Http\Controllers\Api\SotuvController;
use App\Http\Controllers\Api\SotuvDetalController;
use App\Http\Controllers\Api\TovarOtkazmaController;



Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', RoleMiddleware::class])->group(function () {

    Route::apiResource('kategoriyalar', KategoriyaController::class);
    Route::apiResource('taminotchilar', TaminotchiController::class);
    Route::apiResource('tovarlar', TovarController::class);
    Route::apiResource('filiallar', FilialController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('main_ombor', MainOmborController::class);
    Route::apiResource('filial_ombor', FilialOmborController::class);
    Route::apiResource('main_kassa', MainKassaController::class);
    Route::apiResource('oylik_tolovlar', OylikTolovController::class);
    Route::apiResource('pul_otkazmalar', PulOtkazmaController::class);
    Route::apiResource('sotib_olishlar', SotibOlishController::class);
    Route::apiResource('sotuvlar', SotuvController::class);
    Route::apiResource('sotuv_detallar', SotuvDetalController::class);
    Route::apiResource('tovar_otkazmalar', TovarOtkazmaController::class);
});
