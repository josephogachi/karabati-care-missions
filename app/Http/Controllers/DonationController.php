<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail; // Added for emails
use App\Mail\DonationReceipt; // The donor's thank you email
use App\Mail\AdminDonationAlert; // The admin's notification email
use Stripe\Stripe;
use Stripe\PaymentIntent;

class DonationController extends Controller
{
    /**
     * Show the donation form
     */
    public function index()
    {
        $projects = \App\Models\Project::where('is_active', true)->get();
        return view('donate', compact('projects'));
    }

    /**
     * Process the professional sponsorship form
     */
    public function process(Request $request)
    {
        // 1. Validation
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'final_calculated_amount' => 'required|numeric|min:1',
            'stripe_payment_method_id' => 'required|string',
        ]);

        try {
            // 2. Initialize Stripe Key 
            // We use env() as a fallback in case config() is cached/empty
            $stripeSecret = config('services.stripe.secret') ?? env('STRIPE_SECRET');

            if (empty($stripeSecret)) {
                throw new \Exception("Stripe API Secret Key is missing. Check your .env file and clear cache.");
            }

            Stripe::setApiKey($stripeSecret);

            // 3. Create the Payment Intent
            // Stripe expects amounts in cents (e.g., $40.00 = 4000)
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

            // 4. Bundle Extra Info into JSON Metadata
            $metadata = [
                'business_name' => $request->business_name,
                'phone' => $request->phone,
                'address' => [
                    'line1' => $request->address_1,
                    'city' => $request->city,
                    'state' => $request->state,
                    'country' => $request->country,
                ],
                'sponsorship_details' => [
                    'child_gender' => $request->child_gender_preference,
                    'frequency' => $request->frequency, 
                    'child_names' => array_filter([
                        $request->child_name_1, 
                        $request->child_name_2,
                        $request->child_name_3, 
                        $request->child_name_4
                    ])
                ],
                'comments' => $request->comments,
                'is_anonymous' => $request->has('is_anonymous'),
                'covered_processing_fee' => $request->has('cover_fee'),
            ];

            // 5. Save Record to Database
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

            // 6. Send Email Receipts
            try {
                // Send the "Thank You" receipt to the DONOR
                Mail::to($donation->email)->send(new DonationReceipt($donation));

                // Send the "New Donation Alert" to the ADMIN
                Mail::to('info@karabaticaremissions.org')->send(new AdminDonationAlert($donation));
            } catch (\Exception $emailException) {
                // We log the email failure, but we DO NOT crash the application 
                // because the payment was still successful.
                Log::error('Failed to send donation receipt email: ' . $emailException->getMessage());
            }

            return redirect()->route('donate')->with('success', 'Thank you! Your donation of $' . number_format($request->final_calculated_amount, 2) . ' was processed successfully.');

        } catch (\Stripe\Exception\CardException $e) {
            // Error from the card itself (declined, expired, etc)
            return redirect()->back()->withInput()->with('error', $e->getError()->message);
        } catch (\Exception $e) {
            // General errors (connection, logic, etc)
            Log::error('Donation Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }
}