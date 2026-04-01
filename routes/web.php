<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthCustomController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MediatorController;
use App\Http\Controllers\MediatorDashboardController;
use App\Http\Controllers\MaleProfileController;
use App\Http\Controllers\FemaleProfileController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\ContactRequestController;

// Laravel default auth routes
require __DIR__ . '/auth.php';

/* =========================================================
   Public صفحات عامة
========================================================= */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact/form/send', [ContactRequestController::class, 'sendContactForm'])
    ->name('contact.form.send');

/* =========================================================
   Auth مصادقة المستخدم (OTP / Register)
========================================================= */
Route::get('/auth/start', [AuthController::class, 'showStart'])->name('auth.start');
Route::post('/auth/start', [AuthController::class, 'sendOtp'])->name('auth.sendOtp');

Route::get('/auth/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('auth.verifyOtp');
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp'])->name('auth.verifyOtp.post');
Route::post('/auth/resend-otp', [AuthController::class, 'resendOtp'])->name('auth.resendOtp');

Route::get('/login', [AuthController::class, 'showStart'])->name('login');

Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.registerUser');
Route::get('/verify-registration', [AuthController::class, 'showVerifyRegistrationOtp'])->name('auth.verifyRegistrationOtp');

/**
 * ✅ مهم:
 * - لا نعرّف POST /logout هنا عشان auth.php غالبًا معرفه بالفعل (وممكن يعمل تعارض).
 * - لو عندك زر Logout في الـ Blade لازم يبقى POST مع @csrf ويستخدم route('logout')
 * - GET logout نخليه تحويلة فقط (أكثر أمانًا)، أو تحويلة للأدمن.
 */
Route::get('/logout', function () {
    return redirect()->route('login');
})->name('logout.get');

Route::get('/custom-login', function () {
    return redirect('/admin/login');
})->name('custom.login');

/* =========================================================
   Questionnaire الاستبيانات
========================================================= */
Route::get('/questionnaire/complete-registration', [QuestionnaireController::class, 'showCompleteRegistration'])
    ->name('questionnaire.completeRegistration');
Route::post('/questionnaire/complete-registration', [QuestionnaireController::class, 'postCompleteRegistration'])
    ->name('questionnaire.completeRegistration.post');

Route::get('/questionnaire/type', [QuestionnaireController::class, 'showTypeSelection'])
    ->name('questionnaire.showTypeSelection');
Route::post('/questionnaire/type', [QuestionnaireController::class, 'postTypeSelection'])
    ->name('questionnaire.postTypeSelection');

Route::get('/questionnaire/start', [QuestionnaireController::class, 'start'])->name('questionnaire.start');
Route::get('/questionnaire/step', [QuestionnaireController::class, 'step'])->name('questionnaire.step');
Route::post('/questionnaire/step/{id}', [QuestionnaireController::class, 'postStep'])->name('questionnaire.postStep');

Route::get('/questionnaire/complete', [QuestionnaireController::class, 'complete'])->name('questionnaire.complete');
Route::get('/questionnaire/not-supported', [QuestionnaireController::class, 'notSupported'])->name('questionnaire.notSupported');

Route::get('/questionnaire/dynamic-options', [QuestionnaireController::class, 'loadDynamicOptions'])
    ->name('questionnaire.dynamicOptions');

/* =========================================================
   Contact Requests طلبات التواصل
========================================================= */
Route::post('/contact-requests', [ContactRequestController::class, 'store'])->name('contact_requests.store');

Route::get('/contact-requests', [ContactRequestController::class, 'index'])->name('contact_requests.index');
Route::get('/mediator/contact-requests', [ContactRequestController::class, 'mediatorRequests'])->name('contact_requests.mediatorRequests');

/* =========================================================
   Auth-protected user area
========================================================= */
Route::middleware('auth')->group(function () {

    // Male
    Route::get('/male/profile', [MaleProfileController::class, 'show'])->name('male.profile');
    Route::get('/male/profile/edit', [MaleProfileController::class, 'edit'])->name('male.profile.edit');
    Route::put('/male/profile', [MaleProfileController::class, 'update'])->name('male.profile.update');

    Route::post('/deletion-request', [MaleProfileController::class, 'requestAccountDeletion'])
        ->name('male.deletion.request');
    Route::post('/deletion-cancel', [MaleProfileController::class, 'cancelDeletionRequest'])
        ->name('male.deletion.cancel');

    // Female
    Route::get('/female/profile', [FemaleProfileController::class, 'show'])->name('female.profile');
    Route::get('/female/profile/edit', [FemaleProfileController::class, 'edit'])->name('female.profile.edit');
    Route::put('/female/profile', [FemaleProfileController::class, 'update'])->name('female.profile.update');

    Route::post('/female/profile/delete-request', [FemaleProfileController::class, 'requestAccountDeletion'])
        ->name('female.deletion.request');
    Route::post('/female/profile/cancel-deletion', [FemaleProfileController::class, 'cancelDeletionRequest'])
        ->name('female.deletion.cancel');

    // Mediator dashboard
    Route::get('/mediator/dashboard', [MediatorDashboardController::class, 'dashboard'])->name('mediator.dashboard');

    // Mediator women management
    Route::get('/mediator/woman/create', [MediatorDashboardController::class, 'createWoman'])->name('mediator.createWoman');
    Route::post('/mediator/woman/store', [MediatorDashboardController::class, 'storeWoman'])->name('mediator.storeWoman');
    Route::get('/mediator/woman/{userId}', [MediatorDashboardController::class, 'showWoman'])->name('mediator.showWoman');
    Route::get('/mediator/woman/{userId}/edit', [MediatorDashboardController::class, 'editWoman'])->name('mediator.editWoman');
    Route::put('/mediator/woman/{userId}/update', [MediatorDashboardController::class, 'updateWoman'])->name('mediator.updateWoman');
    Route::get('/mediator/women', [MediatorDashboardController::class, 'allWomen'])->name('mediator.allWomen');

    Route::post('/mediator/deletion-request', [MediatorDashboardController::class, 'requestAccountDeletion'])
        ->name('mediator.deletion.request');
    Route::post('/mediator/deletion-cancel', [MediatorDashboardController::class, 'cancelDeletionRequest'])
        ->name('mediator.deletion.cancel');

    // Payment
    Route::get('/payment/request', [PaymentController::class, 'showRequestPage'])->name('payment.request');
    Route::post('/payment/request', [PaymentController::class, 'submitPaymentRequest'])->name('payment.submitRequest');
});

Route::get('/payment/request-sent', [PaymentController::class, 'requestSent'])->name('payment.requestSent');

/* =========================================================
   Mediator email verification (public)
========================================================= */
Route::get('/mediator/verify-email', [MediatorController::class, 'showVerifyEmailForm'])->name('mediator.verifyEmail');
Route::post('/mediator/send-verification-code', [MediatorController::class, 'sendVerificationCode'])->name('mediator.sendVerificationCode');
Route::get('/mediator/verify-code', [MediatorController::class, 'showVerifyCodeForm'])->name('mediator.showVerifyCode');
Route::post('/mediator/verify-code', [MediatorController::class, 'verifyCode'])->name('mediator.verifyCode');

// =============================
// Admin routes (separated file)
// =============================
require __DIR__ . '/admin.php';