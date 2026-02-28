<?php

namespace App\Http\Controllers;

use App\Models\MoveOutRequest;
use App\Services\MoveOutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantMoveOutController extends Controller
{
    public function __construct(private MoveOutService $service) {}

    /**
     * Show tenant move-out request form
     */
    public function create()
    {
        $tenant    = Auth::user()->tenant;
        $agreement = $tenant?->activeAgreement();

        if (!$agreement) {
            return redirect()->back()->with('error', 'No active tenancy agreement found.');
        }

        // Check if already pending request
        $existing = MoveOutRequest::where('tenant_id', $tenant->id)
            ->whereNotIn('status', ['completed'])
            ->first();

        if ($existing) {
            return redirect()->route('tenant.moveout.show', $existing)
                ->with('info', 'You already have an active move-out request.');
        }

        return view('moveout.create', compact('tenant', 'agreement'));
    }

    /**
     * Submit move-out request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'agreement_id'   => 'required|exists:tenancy_agreements,id',
            'move_out_date'  => 'required|date|after:today',
            'reason'         => 'nullable|string|max:1000',
        ]);

        $moveOut = $this->service->submitRequest($validated);

        return redirect()->route('tenant.moveout.show', $moveOut)
            ->with('success', 'Move-out request submitted successfully! Caretaker will be notified.');
    }

    /**
     * Tenant views their move-out status
     */
    public function show(MoveOutRequest $moveOut)
    {
        $this->authorize('view', $moveOut);

        $moveOut->load(['tenant', 'unit', 'agreement', 'damageItems', 'activities.user']);

        return view('moveout.show', compact('moveOut'));
    }
}
