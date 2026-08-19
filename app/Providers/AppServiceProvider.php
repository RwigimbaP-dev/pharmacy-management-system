<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\StockTransaction;
use App\Observers\AuditObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Medicine::observe(AuditObserver::class);
        Appointment::observe(AuditObserver::class);
        Payment::observe(AuditObserver::class);
        Patient::observe(AuditObserver::class);
        StockTransaction::observe(AuditObserver::class);
        MedicineOrder::observe(AuditObserver::class);
    }
}
