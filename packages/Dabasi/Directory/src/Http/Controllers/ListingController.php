<?php

namespace Dabasi\Directory\Http\Controllers;

use Dabasi\Directory\Models\BusinessListing;
use Dabasi\Directory\Models\ListingCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = ListingCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'name_en', 'slug']);

        return response()->json(['data' => $categories]);
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'country_code' => ['sometimes', 'string', 'size:2', 'regex:/^[a-zA-Z]{2}$/'],
            'city' => ['sometimes', 'string', 'max:120'],
            'category_id' => ['sometimes', 'integer', Rule::exists('dabasi_listing_categories', 'id')->where('is_active', true)],
            'q' => ['sometimes', 'string', 'max:120'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $listings = BusinessListing::query()
            ->with('category:id,name,name_en,slug')
            ->where('status', 'approved')
            ->whereHas('category', fn ($category) => $category->where('is_active', true))
            ->when(isset($filters['country_code']), fn ($query) => $query->where('country_code', strtoupper($filters['country_code'])))
            ->when(isset($filters['city']), fn ($query) => $query->where('city', trim($filters['city'])))
            ->when(isset($filters['category_id']), fn ($query) => $query->where('category_id', $filters['category_id']))
            ->when(isset($filters['q']), function ($query) use ($filters) {
                $term = trim($filters['q']);

                if ($term !== '') {
                    $query->where(function ($nested) use ($term) {
                        $nested->where('name', 'like', '%'.$term.'%')
                            ->orWhere('description', 'like', '%'.$term.'%');
                    });
                }
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15);

        return response()->json($listings);
    }

    public function show(string $publicId): JsonResponse
    {
        $listing = BusinessListing::query()
            ->with('category:id,name,name_en,slug')
            ->where('public_id', $publicId)
            ->where('status', 'approved')
            ->whereHas('category', fn ($category) => $category->where('is_active', true))
            ->firstOrFail();

        return response()->json(['data' => $listing]);
    }

    public function moderate(Request $request, string $publicId): JsonResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'string', Rule::in(['approve', 'reject', 'suspend', 'restore'])],
            'moderation_note' => ['required_if:decision,reject,suspend', 'nullable', 'string', 'max:1000'],
        ]);

        $listing = BusinessListing::query()->where('public_id', $publicId)->firstOrFail();

        $nextStatus = match ($validated['decision']) {
            'approve' => 'approved',
            'reject' => 'rejected',
            'suspend' => 'suspended',
            'restore' => 'approved',
        };

        $allowedTransitions = [
            'approve' => ['pending'],
            'reject' => ['pending'],
            'suspend' => ['approved'],
            'restore' => ['suspended'],
        ];

        abort_unless(in_array($listing->status, $allowedTransitions[$validated['decision']], true), 409, 'لا يمكن تنفيذ هذا الإجراء على حالة النشاط الحالية.');

        $listing->forceFill([
            'status' => $nextStatus,
            'moderation_note' => $validated['moderation_note'] ?? null,
            'approved_at' => $nextStatus === 'approved' ? now() : $listing->approved_at,
        ])->save();

        return response()->json([
            'message' => 'تم تحديث حالة النشاط.',
            'data' => $listing->fresh()->load('category:id,name,name_en,slug'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = $request->user('customer');

        abort_unless($customer, 401);

        $validated = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('dabasi_listing_categories', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'country_code' => ['required', 'string', 'size:2', 'regex:/^[a-zA-Z]{2}$/'],
            'city' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:32'],
            'whatsapp' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'url', 'max:255'],
            'timezone' => ['nullable', 'timezone'],
        ]);

        $listing = BusinessListing::create([
            ...$validated,
            'public_id' => (string) Str::uuid(),
            'owner_customer_id' => $customer->id,
            'country_code' => strtoupper($validated['country_code']),
            'city' => trim($validated['city']),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم استلام طلب إضافة النشاط وهو قيد المراجعة.',
            'data' => $listing,
        ], 201);
    }
}
