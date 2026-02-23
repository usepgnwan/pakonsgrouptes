<?php 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController; 
use App\Http\Controllers\Api\User; 

Route::middleware(['api.token'])->group(function () {
    Route::get('/profile', [AuthController::class, "profile"])->middleware("auth:sanctum")->name("user.profile");
    Route::prefix("auth")->group(function(){
        Route::post('/login', [AuthController::class, "login"])->name("user.login")->middleware('throttle:login');
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::post('/logout', [AuthController::class, "logout"])->name("user.loout"); 
            Route::post('/refresh-token', [AuthController::class, "refresh"])->name("user.refresh"); 
        });
    }); 

    Route::resource('user', User::class);
    
});
 