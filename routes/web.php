<?php

use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminPetController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Models\User;
use App\Notifications\SMSNotification;
use Twilio\Rest\Client;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCheckoutController;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\Auth\RegisteredUserController;


//public routes
Route::get('/test-login', function () {
    return view('test-login');
});

Route::get('/login', function () {
    return view('home'); 
})->name('login.page');

Route::get('/', function () {
    return view('home');
});


Route::get('/appointments/dashboard', function () {
    return redirect('/');
})->name('appointments.dashboard');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest')->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('guest');
Route::post('/signup', [AuthController::class, 'signup']);


/*email verification routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/'); // or redirect to /dashboard
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');*/

//auth and verified routes
Route::middleware(['auth'])->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pet Routes (Resource)
    Route::resource('pets', PetController::class);

    // Booking Routes
    Route::prefix('bookings')->group(function () {
        Route::get('/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('bookings.dashboard');
        Route::post('/bookings/{booking}/mark-as-paid', [BookingController::class, 'markAsPaid'])
     ->middleware('auth');
     Route::post('/bookings/{booking}/process-payment', [BookingController::class, 'processPayment'])
    ->name('bookings.process-payment');
        
        // Model Binding ({booking})
        Route::get('/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('/{booking}', [BookingController::class, 'update'])->name('bookings.update');
        Route::patch('/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
        Route::delete('/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    });
});
    


    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->middleware('guest')->name('password.request');
    
    // Handle sending the reset link
    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);
    
        $status = Password::sendResetLink(
            $request->only('email')
        );
    
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    })->middleware('guest')->name('password.email');


//admin routes
Route::middleware(['auth', 'is_admin'])->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminPetController::class, 'index'])->name('admin.dashboard');

    // Admin User Management
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/admin/users/{user}/make-admin', [AdminController::class, 'makeAdmin'])->name('admin.users.makeAdmin');
    Route::patch('/admin/users/{user}/revoke-admin', [AdminController::class, 'revokeAdmin'])->name('admin.users.revokeAdmin');

    // Admin Pet Management
    Route::get('/admin/pets', [AdminPetController::class, 'index'])->name('admin.pets.index');
    Route::get('/admin/pets/{pet}/edit', [AdminPetController::class, 'edit'])->name('admin.pets.edit');
    Route::put('/admin/pets/{pet}', [AdminPetController::class, 'update'])->name('admin.pets.update');
    Route::delete('/admin/pets/{pet}', [AdminPetController::class, 'destroy'])->name('admin.pets.destroy');
    Route::get('/admin/pets/{pet}', [AdminPetController::class, 'show'])->name('admin.pets.show');

    // Admin Booking Management
    Route::get('/admin/bookings/{id}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');
    Route::get('/admin/bookings/{id}/edit', [AdminBookingController::class, 'edit'])->name('admin.bookings.edit');
    Route::put('/admin/bookings/{id}', [AdminBookingController::class, 'update'])->name('admin.bookings.update');
    Route::delete('/admin/bookings/{booking}', [AdminBookingController::class, 'destroy'])
     ->name('admin.bookings.destroy');
});


//auth actions
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');





