<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class DonationController extends Controller
{
    public function index()
    {
        $projects = \App\Models\Project::where('is_active', true)->get();
        return view('donate', compact('projects'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'final_calculated_amount' => 'required|numeric|min:1',
            'stripe_payment_method_id' => 'required|string',
        ]);

        try {
            // Priority 1: Config (cached) | Priority 2: Direct .env (live)
            $stripeSecret = config('services.stripe.secret') ?: env('STRIPE_SECRET');

            if (!$stripeSecret) {
                throw new \Exception("Stripe Secret Key is missing from the server environment.");
            }

            Stripe::setApiKey($stripeSecret);

            $amountInCents = round($request->final_calculated_amount * 100);

            $intent = PaymentIntent::create([
                'amount' => $amountInCents,
                'currency' => 'usd',
                'payment_method' => $request->stripe_payment_method_id,
                'confirm' => true,
                'automatic_payment_methods' => [
                    'enabled' => true,
                    'allow_redirects' => 'never',
                ],
                'description' => 'Sponsorship: ' . $request->first_name . ' ' . $request->last_name,
                'receipt_email' => $request->email,
            ]);

            // Bundle metadata for storage
            $metadata = [
                'phone' => $request->phone,
                'address' => $request->address_1 . ', ' . $request->city,
                'sponsorship' => [
                    'gender' => $request->child_gender_preference,
                    'names' => array_filter([$request->child_name_1, $request->child_name_2, $request->child_name_3, $request->child_name_4])
                ],
                'notes' => $request->comments
            ];

            $donation = Donation::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'amount' => $request->final_calculated_amount,
                'currency' => 'USD',
                'payment_method' => 'stripe_card',
                'status' => ($intent->status === 'succeeded') ? 'successful' : 'pending',
                'transaction_reference' => $intent->id,
                'is_recurring' => $request->has('is_recurring'),
                'metadata' => $metadata,
            ]);

            return redirect()->route('donate')->with('success', 'Thank you! Your donation was successful.');

        } catch (\Stripe\Exception\ApiErrorException $e) {
            Log::error('Stripe API Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Stripe Error: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('General Donation Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}