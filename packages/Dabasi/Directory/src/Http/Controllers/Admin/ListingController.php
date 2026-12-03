<?php

namespace Dabasi\\Directory\\Http\\Controllers\\Admin;

use Dabasi\\Directory\\Models\\BusinessListing;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Routing\\Controller;
use Illuminate\\Validation\\Rule;
use Illuminate\\View\\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string', Rule::in(['pending', 'approved', 'rejected', 'suspended'])],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $listings = BusinessListing::query()
            ->with(['category:id,name', 'owner:id,first_name,last_name,email'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when(trim($filters['q'] ?? '') !== '', function ($query) use ($filters) {
                $term = trim($filters['q']);
                $query->where(function ($nested) use ($term) {
                    $nested->where('name', 'like', '%'.$term.'%')
                        ->orWhere('city', 'like', '%'.$term.'%')
                        ->orWhere('public_id', $term);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('dabasi::admin.listings.index', compact('listings', 'filters'));
    }

    public function moderate(Request $request, string $publicId): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'string', Rule::in(['approve', 'reject', 'suspend', 'restore'])],
            'moderation_note' => ['required_if:decision,reject,suspend', 'nullable', 'string', 'max:1000'],
        ]);

        $listing = BusinessListing::query()->where('public_id', $publicId)->firstOrFail();

        $allowedTransitions = [
            'approve' => ['pending'],
            'reject' => ['pending'],
            'suspend' => ['approved'],
            'restore' => ['suspended'],
        ];

        abort_unless(in_array($listing->status, $allowedTransitions[$validated['decision']], true), 409);

        $nextStatus = match ($validated['decision']) {
            'approve', 'restore' => 'approved',
            'reject' => 'rejected',
            'suspend' => 'suspended',
        };

        $listing->forceFill([
            'status' => $nextStatus,
            'moderation_note' => $validated['moderation_note'] ?? null,
            'approved_at' => $nextStatus === 'approved' ? now() : $listing->approved_at,
        ])->save();

        return redirect()->route('admin.dabasi.listings.index', $request->only('status', 'q'))
            ->with('success', 'تم تحديث حالة النشاط بنجاح.');
    }
}
