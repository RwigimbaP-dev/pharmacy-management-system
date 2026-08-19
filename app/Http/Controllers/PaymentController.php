<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicineOrder;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\Webhook;

/**
 * Handles online payments for appointment fees and medicine orders via Stripe Checkout.
 * Requires: composer require stripe/stripe-php
 * .env: STRIPE_KEY, STRIPE_SECRET, STRIPE_WEBHOOK_SECRET
 */
class PaymentController extends Controller
{
    public function checkout(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $type = $request->query('type'); // appointment | order
        $id = $request->query('id');

        [$payable, $amount, $description] = $this->resolvePayable($type, $id, $request);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $description],
                    'unit_amount' => (int) round($amount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payments.success', ['type' => $type, 'id' => $id]) . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payments.cancel'),
            'customer_email' => $request->user()->email,
            'metadata' => ['payable_type' => $type, 'payable_id' => $id, 'user_id' => $request->user()->id],
        ]);

        Payment::create([
            'payable_type' => get_class($payable),
            'payable_id' => $payable->id,
            'user_id' => $request->user()->id,
            'amount' => $amount,
            'status' => 'pending',
            'gateway' => 'stripe',
            'transaction_id' => $session->id,
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        // Real confirmation happens via the webhook below (source of truth).
        // This just improves UX for the redirect back from Stripe.
        return view('payments.success');
    }

    public function cancel()
    {
        return view('payments.cancel');
    }

    /**
     * Stripe webhook endpoint — verifies signature before trusting any payload.
     * Route this WITHOUT csrf/auth middleware but WITH signature verification.
     */
    public function webhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $payment = Payment::where('transaction_id', $session->id)->first();

            if ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'gateway_response' => $session->toArray(),
                ]);

                if ($payment->payable instanceof Appointment) {
                    $payment->payable->update(['is_paid' => true, 'status' => 'confirmed']);
                } elseif ($payment->payable instanceof MedicineOrder) {
                    $payment->payable->update(['status' => 'placed']);
                }
            }
        }

        return response('Webhook handled', 200);
    }

    /**
     * Issue a refund for a paid payment. Restricted to admin/pharmacist via route middleware.
     */
    public function refund(Request $request, Payment $payment)
    {
        $this->authorizeRefund($request, $payment);

        abort_unless($payment->status === 'paid', 422, 'Only a paid payment can be refunded.');

        $intentId = $payment->gateway_response['payment_intent'] ?? null;
        abort_unless($intentId, 422, 'No Stripe payment reference found for this payment — it may predate refund support.');

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            \Stripe\Refund::create(['payment_intent' => $intentId]);
        } catch (\Exception $e) {
            return back()->withErrors(['refund' => 'Stripe refund failed: ' . $e->getMessage()]);
        }

        $payment->update(['status' => 'refunded']);

        if ($payment->payable instanceof MedicineOrder) {
            $order = $payment->payable;

            if ($order->status !== 'cancelled') {
                DB::transaction(function () use ($order) {
                    foreach ($order->items()->with('medicine')->get() as $item) {
                        $before = $item->medicine->quantity;
                        $after = $before + $item->quantity;
                        $item->medicine->update(['quantity' => $after]);

                        \App\Models\StockTransaction::create([
                            'medicine_id' => $item->medicine_id,
                            'user_id' => auth()->id(),
                            'type' => 'in',
                            'quantity' => $item->quantity,
                            'quantity_before' => $before,
                            'quantity_after' => $after,
                            'reason' => "Restock — order #{$order->order_number} refunded",
                            'reference_no' => 'REFUND-' . $order->order_number,
                        ]);
                    }
                    $order->update(['status' => 'cancelled']);
                });
            }
        } elseif ($payment->payable instanceof Appointment) {
            $payment->payable->update(['status' => 'cancelled', 'is_paid' => false]);
        }

        return back()->with('success', 'Payment refunded.');
    }

    private function authorizeRefund(Request $request, Payment $payment): void
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return;
        }

        // A pharmacist may only refund payments for their own pharmacy's
        // medicine orders — never another pharmacy's orders, and never
        // appointment/consultation payments (those belong to doctors).
        abort_unless(
            $user->isPharmacist()
                && $payment->payable instanceof MedicineOrder
                && $payment->payable->pharmacy_id === $user->pharmacy_id,
            403,
            'You can only refund payments for your own pharmacy.'
        );
    }

    private function resolvePayable(string $type, int $id, Request $request): array
    {
        if ($type === 'appointment') {
            $appointment = Appointment::findOrFail($id);
            return [$appointment, (float) $appointment->fee, 'Consultation fee'];
        }

        $order = MedicineOrder::findOrFail($id);
        return [$order, (float) $order->total_amount, 'Medicine order #' . $order->order_number];
    }
}
