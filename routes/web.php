<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::get('/', function () {
    return view('welcome');
});

// ====================
// Guest Routes
// ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// ====================
// Email Verification
// ====================
Route::middleware('auth')->group(function () {

    // Halaman info "cek email"
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    // Link verifikasi dari email
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill(); // aman & sesuai Laravel

        Auth::logout(); // logout setelah verifikasi

        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi, silakan login.');
    })->middleware(['signed'])->name('verification.verify');

    // Resend email verifikasi
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Link verifikasi berhasil dikirim ulang!');
    })->middleware('throttle:6,1')->name('verification.send');
});

// ====================
// Protected Routes
// ====================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Deck Management
    Route::get('/deck', [DeckController::class, 'index'])->name('deck.index');
    Route::post('/deck/add/{card}', [DeckController::class, 'addCard'])->name('deck.add');
    Route::post('/deck/remove/{card}', [DeckController::class, 'removeCard'])->name('deck.remove');

    // Admin Routes (assuming admin middleware or role check)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('pets', PetController::class);
        Route::resource('cards', CardController::class);
    });
});
