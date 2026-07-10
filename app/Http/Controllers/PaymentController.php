<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function show(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        return view('reservations.payment', compact('reservation'));
    }

    public function process(Request $request, Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);

        $method = $request->input('payment_method', 'card');

        // Orange Money ou Wave : simulation (intégration API mobile money à brancher)
        if (in_array($method, ['orange_money', 'wave'])) {
            $request->validate(['phone' => 'required|string']);

            $reservation->update([
                'status'             => 'paid',
                'stripe_payment_id'  => strtoupper($method) . '_' . strtoupper(uniqid()),
            ]);

            return redirect()->route('payment.success', $reservation);
        }

        // Carte bancaire via Stripe
        $request->validate(['payment_method_id' => 'required|string']);

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $intent = PaymentIntent::create([
                'amount'              => (int) ($reservation->total_price * 100),
                'currency'            => 'eur',
                'payment_method'      => $request->payment_method_id,
                'confirmation_method' => 'manual',
                'confirm'             => true,
                'return_url'          => route('payment.success', $reservation),
                'metadata'            => ['reservation_id' => $reservation->id],
            ]);

            if ($intent->status === 'succeeded') {
                $reservation->update(['status' => 'paid', 'stripe_payment_id' => $intent->id]);
                return redirect()->route('payment.success', $reservation);
            }

            return back()->with('error', 'Le paiement a échoué. Veuillez réessayer.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function success(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        return view('reservations.success', compact('reservation'));
    }
}
