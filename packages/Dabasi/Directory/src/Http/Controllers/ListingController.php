<?php

namespace Dabasi\Directory\Http\Controllers;

use Dabasi\Directory\Models\BusinessListing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $listings = BusinessListing::query()
            ->with('category:id,name,slug')
            ->where('status', 'approved')
            ->when($request->filled('country_code'), fn ($query) => $query->where('country_code', strtoupper($request->string('country_code'))))
            ->when($request->filled('city'), fn ($query) => $query->where('city', $request->string('city')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(min($request->integer('per_page', 15), 50));

        return response()->json($listings);
    }

    public function show(string $publicId): JsonResponse
    {
        $listing = BusinessListing::query()
            ->with('category:id,name,slug')
            ->where('public_id', $publicId)
            ->where('status', 'approved')
            ->firstOrFail();

        return response()->json(['data' => $listing]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:dabasi_listing_categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'country_code' => ['required', 'string', 'size:2'],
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
            'owner_customer_id' => $request->user('customer')->id,
            'country_code' => strtoupper($validated['country_code']),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم استلام طلب إضافة النشاط وهو قيد المراجعة.',
            'data' => $listing,
        ], 201);
    }
}
