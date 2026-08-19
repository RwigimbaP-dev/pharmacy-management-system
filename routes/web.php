<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\MedicineOrderController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Custom login/registration (see routes/auth.php + AuthController) —
| plain Laravel Auth facade, no Breeze/Jetstream.
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

Route::get('/', fn () => view('landing', [
    'pharmacyCount' => \App\Models\Pharmacy::where('is_active', true)->count(),
]))->name('home');

// Stripe webhook must stay OUTSIDE auth + CSRF, but IS signature-verified inside the controller.
Route::post('/webhooks/stripe', [PaymentController::class, 'webhook'])->name('payments.webhook');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // ---- Account profile (every role) ----
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ---- Pharmacies ----
    // Only an admin can register a new pharmacy. Must be registered BEFORE
    // the {pharmacy} wildcard below, or "create" gets swallowed as an id.
    Route::middleware('role:admin')->group(function () {
        Route::get('pharmacies/create', [PharmacyController::class, 'create'])->name('pharmacies.create');
        Route::post('pharmacies', [PharmacyController::class, 'store'])->name('pharmacies.store');
    });
    // Any authenticated user can browse the directory and a pharmacy's page.
    Route::get('pharmacies', [PharmacyController::class, 'index'])->name('pharmacies.index');
    Route::get('pharmacies/{pharmacy}', [PharmacyController::class, 'show'])->name('pharmacies.show');
    // Editable by the admin OR that pharmacy's own pharmacist — enforced in the controller.
    Route::middleware('role:admin,pharmacist')->group(function () {
        Route::get('pharmacies/{pharmacy}/edit', [PharmacyController::class, 'edit'])->name('pharmacies.edit');
        Route::patch('pharmacies/{pharmacy}', [PharmacyController::class, 'update'])->name('pharmacies.update');
    });

    // ---- Medicine inventory ----
    // Management routes (including the literal /create path) must be
    // registered BEFORE the {medicine} wildcard show route below.
    Route::middleware('role:admin,pharmacist')->group(function () {
        Route::get('medicines', [MedicineController::class, 'index'])->name('medicines.index');
        Route::get('medicines/create', [MedicineController::class, 'create'])->name('medicines.create');
        Route::post('medicines', [MedicineController::class, 'store'])->name('medicines.store');
        Route::get('medicines/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicines.edit');
        Route::put('medicines/{medicine}', [MedicineController::class, 'update'])->name('medicines.update');
        Route::delete('medicines/{medicine}', [MedicineController::class, 'destroy'])->name('medicines.destroy');
        Route::post('medicines/{medicine}/adjust-stock', [MedicineController::class, 'adjustStock'])->name('medicines.adjust-stock');
        Route::get('reports/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
        Route::get('reports/inventory/export', [ReportController::class, 'exportInventoryCsv'])->name('reports.inventory.export');

        // Order fulfilment — full order list (not scoped to one user), status
        // updates (processing/shipped/delivered/cancelled), and refunds.
        Route::get('orders/manage', [MedicineOrderController::class, 'manage'])->name('orders.manage.index');
        Route::get('orders/manage/{order}', [MedicineOrderController::class, 'manageShow'])->name('orders.manage.show');
        Route::get('orders/manage/{order}/prescription', [MedicineOrderController::class, 'prescription'])->name('orders.manage.prescription');
        Route::patch('orders/manage/{order}/status', [MedicineOrderController::class, 'updateStatus'])->name('orders.manage.status');
        Route::post('payments/{payment}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
    });
    // Any authenticated user may view a single medicine's details page.
    Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->name('medicines.show');

    // "Browse medicines" now starts with picking a pharmacy — kept as a
    // named redirect so any old links/bookmarks still land somewhere sane.
    Route::get('catalog', fn () => redirect()->route('pharmacies.index'))->name('catalog.index');

    // ---- Doctors ----
    // /doctors/create must be registered BEFORE the {doctor} wildcard below,
    // or "create" gets swallowed as an id and 404s.
    Route::middleware('role:admin')->group(function () {
        Route::get('doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('doctors', [DoctorController::class, 'store'])->name('doctors.store');
    });
    Route::get('doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
    // Editable by the admin OR the doctor themselves — enforced in the controller.
    Route::middleware('role:admin,doctor')->group(function () {
        Route::patch('doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    });

    // ---- Patients ----
    Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::patch('patients/{patient}', [PatientController::class, 'update'])->name('patients.update');

    // ---- Appointments ----
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::middleware('role:patient')->group(function () {
        Route::get('doctors/{doctor}/book', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    });
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');

    // ---- Online payments ----
    Route::get('payments/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('payments/success', [PaymentController::class, 'success'])->name('payments.success');
    Route::get('payments/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel');

    // ---- Medicine ordering (patients) ----
    Route::middleware('role:patient')->group(function () {
        Route::get('orders', [MedicineOrderController::class, 'index'])->name('orders.index');
        Route::get('cart', [MedicineOrderController::class, 'cart'])->name('cart.index');
        Route::post('cart/add', [MedicineOrderController::class, 'addToCart'])->name('cart.add');
        Route::patch('cart/items/{item}', [MedicineOrderController::class, 'updateCartItem'])->name('cart.update');
        Route::delete('cart/items/{item}', [MedicineOrderController::class, 'removeCartItem'])->name('cart.remove');
        Route::post('cart/{order}/checkout', [MedicineOrderController::class, 'checkout'])->name('cart.checkout');
    });

    // ---- Real-time chat (any two users who are allowed to message each other) ----
    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    // 'chat/new' must come before the {conversation} wildcard below, or it
    // gets swallowed as a conversation id.
    Route::get('chat/new', [ChatController::class, 'create'])->name('chat.create');
    Route::post('chat/start/{user}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('chat/attachments/{message}', [ChatController::class, 'attachment'])->name('chat.attachment');
    Route::get('chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{conversation}/messages', [ChatController::class, 'sendMessage'])->name('chat.send');
});
