<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    /**
     * Display a listing of campaigns.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Campaign::with(['category', 'creator'])
                         ->where('status', 'active');

        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['created_at', 'goal_amount', 'current_amount', 'end_date'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $campaigns = $query->paginate($request->get('per_page', 12));

        return response()->json([
            'campaigns' => $campaigns->items(),
            'pagination' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ],
        ]);
    }

    /**
     * Store a newly created campaign.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'full_description' => 'nullable|string',
            'goal_amount' => 'required|numeric|min:1',
            'category_id' => 'required|exists:campaign_categories,id',
            'featured_image' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'string|max:255',
            'start_date' => 'nullable|date|after_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $campaign = Campaign::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'full_description' => $request->full_description,
            'goal_amount' => $request->goal_amount,
            'category_id' => $request->category_id,
            'created_by' => $request->user()->id,
            'featured_image' => $request->featured_image,
            'gallery_images' => $request->gallery_images,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'tags' => $request->tags,
            'status' => 'pending',
        ]);

        \Log::info('Campaign created:', [
            'id' => $campaign->id,
            'title' => $campaign->title,
            'status' => $campaign->status,
            'created_by' => $campaign->created_by,
        ]);

        $campaign->load(['category', 'creator']);

        return response()->json([
            'message' => 'Campaign created successfully and is pending approval',
            'campaign' => $campaign,
        ], 201);
    }

    /**
     * Display the specified campaign.
     */
    public function show(string $slug): JsonResponse
    {
        $campaign = Campaign::with([
            'category',
            'creator',
            'successfulDonations' => function ($query) {
                $query->with('user')->orderBy('created_at', 'desc')->limit(10);
            },
            'updates' => function ($query) {
                $query->published()->recent()->with('creator');
            }
        ])->where('slug', $slug)->firstOrFail();

        return response()->json(['campaign' => $campaign]);
    }

    /**
     * Update the specified campaign.
     */
    public function update(Request $request, Campaign $campaign): JsonResponse
    {
        if ($campaign->created_by !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:500',
            'full_description' => 'sometimes|nullable|string',
            'goal_amount' => 'sometimes|numeric|min:1',
            'category_id' => 'sometimes|exists:campaign_categories,id',
            'featured_image' => 'sometimes|nullable|string|max:255',
            'gallery_images' => 'sometimes|nullable|array',
            'gallery_images.*' => 'string|max:255',
            'end_date' => 'sometimes|nullable|date|after:start_date',
            'tags' => 'sometimes|nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $campaign->update($request->only([
            'title',
            'description',
            'full_description',
            'goal_amount',
            'category_id',
            'featured_image',
            'gallery_images',
            'end_date',
            'tags',
        ]));

        if ($campaign->status === 'active' && !$request->user()->isAdmin()) {
            $campaign->update(['status' => 'pending']);
        }

        $campaign->load(['category', 'creator']);

        return response()->json([
            'message' => 'Campaign updated successfully',
            'campaign' => $campaign,
        ]);
    }

    /**
     * Get campaigns created by authenticated user.
     */
    public function myCampaigns(Request $request): JsonResponse
    {
        $campaigns = Campaign::with(['category'])
                            ->where('created_by', $request->user()->id)
                            ->orderBy('created_at', 'desc')
                            ->paginate($request->get('per_page', 10));

        return response()->json([
            'campaigns' => $campaigns->items(),
            'pagination' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ],
        ]);
    }

    /**
     * Get campaign categories.
     */
    public function categories(): JsonResponse
    {
        $categories = CampaignCategory::active()->ordered()->get();

        return response()->json(['categories' => $categories]);
    }
}
