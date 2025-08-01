<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Create a new donation.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'amount' => 'required|numeric|min:5|max:10000',
            'is_anonymous' => 'boolean',
            'message' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:stripe,paypal',
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);

        if (!$campaign->isActive()) {
            return response()->json([
                'message' => 'This campaign is not currently accepting donations'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $donation = Donation::create([
                'campaign_id' => $request->campaign_id,
                'user_id' => $request->user()->id,
                'amount' => $request->amount,
                'is_anonymous' => $request->boolean('is_anonymous'),
                'message' => $request->message,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
            ]);

            $paymentResult = $this->paymentService->processPayment([
                'amount' => $request->amount,
                'currency' => 'USD',
                'payment_method' => $request->payment_method,
                'donation_id' => $donation->donation_id,
                'user' => $request->user(),
                'campaign' => $campaign,
            ]);

            if ($paymentResult['success']) {
                $donation->update([
                    'status' => 'completed',
                    'payment_id' => $paymentResult['payment_id'],
                    'payment_metadata' => $paymentResult['metadata'],
                    'processed_at' => now(),
                    'fee_amount' => $paymentResult['fee_amount'] ?? 0,
                    'net_amount' => $request->amount - ($paymentResult['fee_amount'] ?? 0),
                ]);

                $campaign->increment('current_amount', $request->amount);
                $campaign->increment('donors_count');

                DB::commit();

                return response()->json([
                    'message' => 'Donation completed successfully',
                    'donation' => $donation->load(['campaign', 'user']),
                ], 201);
            } else {
                $donation->update([
                    'status' => 'failed',
                    'failure_reason' => $paymentResult['error'],
                ]);

                DB::rollBack();

                return response()->json([
                    'message' => 'Payment failed: ' . $paymentResult['error']
                ], 422);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'message' => 'An error occurred while processing your donation'
            ], 500);
        }
    }

    /**
     * Get donation details.
     */
    public function show(string $donationId): JsonResponse
    {
        $donation = Donation::with(['campaign', 'user'])
                           ->where('donation_id', $donationId)
                           ->firstOrFail();

        if ($donation->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['donation' => $donation]);
    }

    /**
     * Get user's donation history.
     */
    public function myDonations(Request $request): JsonResponse
    {
        $donations = Donation::with(['campaign'])
                            ->where('user_id', $request->user()->id)
                            ->orderBy('created_at', 'desc')
                            ->paginate($request->get('per_page', 10));

        return response()->json([
            'donations' => $donations->items(),
            'pagination' => [
                'current_page' => $donations->currentPage(),
                'last_page' => $donations->lastPage(),
                'per_page' => $donations->perPage(),
                'total' => $donations->total(),
            ],
        ]);
    }

    /**
     * Get donation statistics for user.
     */
    public function myStats(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $stats = [
            'total_donated' => Donation::where('user_id', $userId)
                                     ->where('status', 'completed')
                                     ->sum('amount'),
            'total_donations' => Donation::where('user_id', $userId)
                                        ->where('status', 'completed')
                                        ->count(),
            'campaigns_supported' => Donation::where('user_id', $userId)
                                            ->where('status', 'completed')
                                            ->distinct('campaign_id')
                                            ->count(),
            'recent_donations' => Donation::with(['campaign'])
                                         ->where('user_id', $userId)
                                         ->where('status', 'completed')
                                         ->orderBy('created_at', 'desc')
                                         ->limit(5)
                                         ->get(),
        ];

        return response()->json(['stats' => $stats]);
    }

    /**
     * Generate donation receipt.
     */
    public function receipt(string $donationId): JsonResponse
    {
        $donation = Donation::with(['campaign', 'user'])
                           ->where('donation_id', $donationId)
                           ->where('status', 'completed')
                           ->firstOrFail();

        if ($donation->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $receipt = [
            'donation_id' => $donation->donation_id,
            'amount' => $donation->amount,
            'currency' => $donation->currency,
            'date' => $donation->processed_at,
            'campaign' => [
                'title' => $donation->campaign->title,
                'category' => $donation->campaign->category->name,
            ],
            'donor' => [
                'name' => $donation->is_anonymous ? 'Anonymous' : $donation->user->full_name,
                'email' => $donation->user->email,
            ],
            'payment_method' => $donation->payment_method,
            'fee_amount' => $donation->fee_amount,
            'net_amount' => $donation->net_amount,
        ];

        return response()->json(['receipt' => $receipt]);
    }
}
