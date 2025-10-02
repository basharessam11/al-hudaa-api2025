<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/customer/session', function (Request $request) {
    return response()->json(Auth::guard('customer')->user());
});

Route::get('/customer-id', function () {
    return json_decode(request()->cookie('token'), true);
});

Route::group(['middleware' => 'api'], function () {

    // Auth
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::get('logout', [AuthController::class, 'logout'])->name('api_logout');

    // Home Pages
    Route::get('index/{lang}', [HomeController::class, 'index']);
    Route::get('faq/{lang}', [HomeController::class, 'faq']);
    Route::get('about/{lang}', [HomeController::class, 'about']);
    Route::get('policy/{lang}', [HomeController::class, 'policy']);
    Route::get('countries', [HomeController::class, 'countries']);

    // Blogs
    Route::prefix('blog')->group(function () {
        Route::get('{lang}', [HomeController::class, 'blog']);
        Route::get('{lang}/{slug}', [HomeController::class, 'blog_details']);
    });

    // Courses
    Route::prefix('courses')->group(function () {
        Route::get('{lang}', [HomeController::class, 'courses'])->name('courses');
        Route::get('{lang}/{slug}', [HomeController::class, 'courses_details'])->name('courses_details');
    });

    // Teachers
    Route::prefix('teacher')->group(function () {
        Route::get('{lang}', [HomeController::class, 'teacher'])->name('teacher');
        Route::get('{lang}/{slug}', [HomeController::class, 'teacher_details']);
    });

    // Contact & Subscribe
    Route::post('contact', [HomeController::class, 'contact']);
    Route::post('subscribe', [HomeController::class,'subscribe'])->name('subscribe');

    // Booking & Review (محمي بـ auth:customer)
    Route::middleware('auth:customer')->group(function () {
        Route::post('booking', [HomeController::class, 'booking']);
        Route::post('courses_review', [HomeController::class, 'courses_review']);
    });

    // Payment
    Route::post('make-payment', [PaymentController::class, 'createPayment']);

    // Debug session
    Route::get('/test-session', function () {
        if (Auth::guard('customer')->check()) {
            return response()->json([
                'customer' => Auth::guard('customer')->user()
            ]);
        }
        return response()->json(['message' => 'لم يتم العثور على مستخدم مسجل'], 401);
    });
});
