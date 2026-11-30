<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\API\V1\RegistrationController;
use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\BannerController;
use App\Http\Controllers\API\V1\CategoryController;
use App\Http\Controllers\API\V1\GuruController;
use App\Http\Controllers\API\V1\AudioController;
use App\Http\Controllers\API\V1\VideoController;
use App\Http\Controllers\API\V1\BookController;
use App\Http\Controllers\API\V1\MagazineController;
use App\Http\Controllers\API\V1\CustomerController;
use App\Http\Controllers\API\V1\LanguageController;


/*
|--------------------------------------------------------------------------
| Registration
|--------------------------------------------------------------------------
*/

Route::post('/register', [RegistrationController::class, 'register']);

// OTP routes disabled
// Route::post('/verify-account', [RegistrationController::class, 'VerifyAccount']);
// Route::post('/resend-code', [RegistrationController::class, 'ResendCode']);


/*
|--------------------------------------------------------------------------
| Admin Login
|--------------------------------------------------------------------------
*/

Route::post('/admin/login', [LoginController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('/forgot-password-code', [AuthController::class, 'forgot_password_code']);
    Route::post('/reset-password-verify', [AuthController::class, 'reset_password_verify']);
    Route::post('/login', [AuthController::class, 'login']);
});


/*
|--------------------------------------------------------------------------
| Public APIs
|--------------------------------------------------------------------------
*/

// Banners
Route::get('/banners', [BannerController::class, 'get_banners']);

// Categories
Route::get('/categories', [CategoryController::class, 'get_categories']);

// Gurus
Route::get('/gurus', [GuruController::class, 'get_gurus']);

// Audios
Route::get('/audios', [AudioController::class, 'get_audios']);
Route::get('/audios-by-categories', [AudioController::class, 'get_audios_by_category']);
Route::get('/prabachans-by-categories', [AudioController::class, 'get_prabachans_by_category']);

// Videos
Route::get('/videos', [VideoController::class, 'get_videos']);

Route::get('/languages', [LanguageController::class, 'index']);

// Books
Route::get('/books', [BookController::class, 'get_books']);
Route::get('/books-by-categories', [BookController::class, 'get_books_by_category']);

// Magazines
Route::get('/magazines', [MagazineController::class, 'get_magazines']);


/*
|--------------------------------------------------------------------------
| Admin Protected APIs
|--------------------------------------------------------------------------
|
| These APIs require a valid Admin Passport Bearer Token.
|
*/

Route::middleware('auth:admin-api')->group(function () {

    // Upload banner
    Route::post('/banners/upload', [BannerController::class, 'upload_banner']);

    // Upload book
    Route::post('/books/upload', [BookController::class, 'upload_book']);

      // Add Language
    Route::post('/languages', [LanguageController::class, 'store']);

});


/*
|--------------------------------------------------------------------------
| Customer Protected APIs
|--------------------------------------------------------------------------
|
| These APIs require a valid Customer Passport Bearer Token.
|
*/

Route::prefix('customer')->middleware('auth:api')->group(function () {

    Route::get('/info', [CustomerController::class, 'get_info']);

    Route::post('/update-profile', [CustomerController::class, 'update_profile']);

    Route::post('/change-password', [CustomerController::class, 'change_password']);

    Route::delete('/remove-account', [CustomerController::class, 'remove_account']);

});
