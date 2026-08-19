<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Generic observer attached to sensitive models (Medicine, Appointment,
 * Payment, Patient, StockTransaction) to record who changed what and when.
 * Register in AppServiceProvider::boot():
 *
 *   Medicine::observe(AuditObserver::class);
 *   Appointment::observe(AuditObserver::class);
 *   Payment::observe(AuditObserver::class);
 *   Patient::observe(AuditObserver::class);
 *   StockTransaction::observe(AuditObserver::class);
 */
class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log('created', $model, [], $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $this->log('updated', $model, $model->getOriginal(), $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->log('deleted', $model, $model->getAttributes(), []);
    }

    private function log(string $action, Model $model, array $old, array $new): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 500),
            'old_values' => $old,
            'new_values' => $new,
            'created_at' => now(),
        ]);
    }
}
