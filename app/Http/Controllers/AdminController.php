<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Models\CampaignCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!$request->user()->isAdmin()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return $next($request);
        });
    }

    /**
     * Get admin dashboard statistics.
     */
    public function dashboard(): JsonResponse
    {
        $stats = [
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'pending_campaigns' => Campaign::where('status', 'pending')->count(),
            'total_donations' => Donation::where('status', 'completed')->sum('amount'),
            'total_donors' => Donation::where('status', 'completed')->distinct('user_id')->count(),
            'total_users' => User::where('is_active', true)->count(),
            'recent_donations' => Donation::with(['campaign', 'user'])
                                         ->where('status', 'completed')
                                         ->orderBy('created_at', 'desc')
                                         ->limit(10)
                                         ->get(),
            'top_campaigns' => Campaign::with(['category'])
                                      ->where('status', 'active')
                                      ->orderBy('current_amount', 'desc')
                                      ->limit(5)
                                      ->get(),
        ];

        return response()->json(['stats' => $stats]);
    }

    /**
     * Get campaigns for admin management.
     */
    public function campaigns(Request $request): JsonResponse
    {
        try {
            $query = Campaign::with(['category', 'creator']);

            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            if ($request->has('search') && $request->search !== '') {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhereHas('creator', function ($userQuery) use ($search) {
                          $userQuery->where('first_name', 'LIKE', "%{$search}%")
                                   ->orWhere('last_name', 'LIKE', "%{$search}%");
                      });
                });
            }

            $campaigns = $query->orderBy('created_at', 'desc')
                              ->paginate($request->get('per_page', 15));

            \Log::info('Admin campaigns query result:', [
                'total_campaigns' => $campaigns->total(),
                'campaigns' => collect($campaigns->items())->map(function($campaign) {
                    return [
                        'id' => $campaign->id,
                        'title' => $campaign->title,
                        'status' => $campaign->status,
                        'created_by' => $campaign->created_by,
                        'approved_by' => $campaign->approved_by,
                    ];
                })->toArray()
            ]);

            return response()->json([
                'campaigns' => $campaigns->items(),
                'pagination' => [
                    'current_page' => $campaigns->currentPage(),
                    'last_page' => $campaigns->lastPage(),
                    'per_page' => $campaigns->perPage(),
                    'total' => $campaigns->total(),
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in admin campaigns:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to fetch campaigns',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve a campaign.
     */
    public function approveCampaign(Request $request, Campaign $campaign): JsonResponse
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $campaign->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
            'admin_notes' => $request->admin_notes,
        ]);

        return response()->json([
            'message' => 'Campaign approved successfully',
            'campaign' => $campaign->load(['category', 'creator', 'approver']),
        ]);
    }

    /**
     * Reject a campaign.
     */
    public function rejectCampaign(Request $request, Campaign $campaign): JsonResponse
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $campaign->update([
            'status' => 'cancelled',
            'approved_by' => $request->user()->id,
            'admin_notes' => $request->admin_notes,
        ]);

        return response()->json([
            'message' => 'Campaign rejected',
            'campaign' => $campaign->load(['category', 'creator', 'approver']),
        ]);
    }

    /**
     * Toggle campaign featured status.
     */
    public function toggleFeatured(Campaign $campaign): JsonResponse
    {
        $campaign->update([
            'is_featured' => !$campaign->is_featured,
        ]);

        return response()->json([
            'message' => $campaign->is_featured ? 'Campaign featured' : 'Campaign unfeatured',
            'campaign' => $campaign,
        ]);
    }

    /**
     * Get users for admin management.
     */
    public function users(Request $request): JsonResponse
    {
        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('employee_id', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')
                      ->paginate($request->get('per_page', 15));

        return response()->json([
            'users' => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Update user status.
     */
    public function updateUserStatus(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $user->update([
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'message' => $user->is_active ? 'User activated' : 'User deactivated',
            'user' => $user,
        ]);
    }

    /**
     * Get donations for admin management.
     */
    public function donations(Request $request): JsonResponse
    {
        $query = Donation::with(['campaign', 'user']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $donations = $query->orderBy('created_at', 'desc')
                          ->paginate($request->get('per_page', 15));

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
}
