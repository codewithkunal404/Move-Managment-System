@extends('layouts.app')
@section('title', 'Approve Settlement')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.moveout.show', $moveOut) }}" class="text-blue-600 text-sm hover:underline">
        ← Back to Request #{{ $moveOut->id }}
    </a>
    <h1 class="text-2xl font-bold text-gray-900 mt-2 mb-1">Review & Approve Move-Out</h1>
    <p class="text-gray-500 text-sm mb-6">{{ $moveOut->tenant->name }} · Unit {{ $moveOut->unit->unit_number }}</p>

    {{-- Settlement Summary --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm mb-6">
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-receipt text-blue-500"></i> Final Settlement
        </h2>
        <div class="space-y-2 text-sm max-w-sm">
            <div class="flex justify-between py-2">
                <span class="text-gray-600">Security Deposit</span>
                <span class="font-medium">₹{{ number_format($moveOut->deposit_refund, 2) }}</span>
            </div>
            <div class="flex justify-between py-2 text-red-600">
                <span>Prorated Rent</span>
                <span>– ₹{{ number_format($moveOut->prorated_rent, 2) }}</span>
            </div>
            @if($moveOut->damage_charges > 0)
            <div class="flex justify-between py-2 text-red-600">
                <span>Damage Charges</span>
                <span>– ₹{{ number_format($moveOut->damage_charges, 2) }}</span>
            </div>
            @endif
            @if($moveOut->late_charges > 0)
            <div class="flex justify-between py-2 text-red-600">
                <span>Late Charges</span>
                <span>– ₹{{ number_format($moveOut->late_charges, 2) }}</span>
            </div>
            @endif
            <div class="flex justify-between py-3 border-t-2 border-gray-300 font-bold text-base">
                <span>Net Refund</span>
                <span class="text-green-600">₹{{ number_format($moveOut->net_refund, 2) }}</span>
            </div>
        </div>
    </div>

    {{-- Effects of Approval --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 text-sm text-amber-800">
        <p class="font-semibold mb-2">⚠️ Approving this move-out will:</p>
        <ul class="list-disc list-inside space-y-1">
            <li>Set Unit <strong>{{ $moveOut->unit->unit_number }}</strong> status → <strong>Available</strong></li>
            <li>Set Tenant <strong>{{ $moveOut->tenant->name }}</strong> status → <strong>Closed</strong></li>
            <li>Archive the tenancy agreement</li>
        </ul>
    </div>

    {{-- Approval Form --}}
    <form method="POST" action="{{ route('admin.moveout.approve', $moveOut) }}"
          class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Manager Notes (optional)</label>
            <textarea name="manager_notes" rows="3"
                      placeholder="Any final notes for this move-out..."
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="flex-1 bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition"
                    onclick="return confirm('Confirm approval of this move-out?')">
                <i class="fas fa-check mr-2"></i>Approve Move-Out
            </button>
            <a href="{{ route('admin.moveout.show', $moveOut) }}"
               class="px-5 py-3 border border-gray-300 rounded-xl text-gray-700 text-sm hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
