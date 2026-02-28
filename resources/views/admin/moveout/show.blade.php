@extends('layouts.app')
@section('title', 'Move-Out #' . $moveOut->id)

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('admin.moveout.index') }}" class="text-blue-600 text-sm hover:underline">
                ← Back to list
            </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-1">
                Move-Out Request #{{ $moveOut->id }}
            </h1>
            <p class="text-gray-500 text-sm">
                {{ $moveOut->tenant->name }} · Unit {{ $moveOut->unit->unit_number }}
            </p>
        </div>
        @php $c = $moveOut->statusColor(); @endphp
        <span class="px-4 py-2 rounded-full text-sm font-semibold
            @if($c=='yellow') bg-yellow-100 text-yellow-800
            @elseif($c=='blue') bg-blue-100 text-blue-800
            @elseif($c=='purple') bg-purple-100 text-purple-800
            @elseif($c=='orange') bg-orange-100 text-orange-800
            @elseif($c=='green') bg-green-100 text-green-800
            @else bg-gray-100 text-gray-700 @endif">
            {{ $moveOut->statusLabel() }}
        </span>
    </div>

    {{-- FLOW ACTION CARD --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl p-6 mb-6 text-white">
        <p class="text-blue-100 text-sm mb-3 font-medium uppercase tracking-wide">Next Action Required</p>

        @if($moveOut->status === 'pending')
            <p class="text-lg font-semibold mb-4">Schedule an inspection for this unit</p>
            <form method="POST" action="{{ route('admin.moveout.schedule-inspection', $moveOut) }}">
                @csrf
                <button class="bg-white text-blue-700 px-5 py-2 rounded-lg font-medium hover:bg-blue-50 transition text-sm">
                    <i class="fas fa-calendar-plus mr-2"></i>Schedule Inspection
                </button>
            </form>

        @elseif($moveOut->status === 'inspection_scheduled')
            <p class="text-lg font-semibold mb-4">Perform and submit the unit inspection</p>
            <a href="{{ route('admin.moveout.inspection', $moveOut) }}"
               class="inline-block bg-white text-blue-700 px-5 py-2 rounded-lg font-medium hover:bg-blue-50 transition text-sm">
                <i class="fas fa-search mr-2"></i>Start Inspection
            </a>

        @elseif($moveOut->status === 'inspection_done')
            <p class="text-lg font-semibold mb-4">Generate the settlement calculation</p>
            <form method="POST" action="{{ route('admin.moveout.calculate-settlement', $moveOut) }}">
                @csrf
                <button class="bg-white text-blue-700 px-5 py-2 rounded-lg font-medium hover:bg-blue-50 transition text-sm">
                    <i class="fas fa-calculator mr-2"></i>Calculate Settlement
                </button>
            </form>

        @elseif($moveOut->status === 'settlement_generated')
            <p class="text-lg font-semibold mb-4">Review settlement and approve move-out</p>
            <a href="{{ route('admin.moveout.settlement', $moveOut) }}"
               class="inline-block bg-white text-blue-700 px-5 py-2 rounded-lg font-medium hover:bg-blue-50 transition text-sm">
                <i class="fas fa-check-double mr-2"></i>Review & Approve
            </a>

        @elseif($moveOut->status === 'completed')
            <p class="text-lg font-semibold">✅ Move-out fully completed</p>
            <p class="text-blue-100 text-sm mt-1">Unit is now available. Tenant account closed.</p>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

        {{-- Tenant Info --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Tenant</h3>
            <p class="font-semibold text-gray-900">{{ $moveOut->tenant->name }}</p>
            <p class="text-sm text-gray-500">{{ $moveOut->tenant->email }}</p>
            <p class="text-sm text-gray-500">{{ $moveOut->tenant->phone }}</p>
            <span class="mt-2 inline-block px-2 py-0.5 rounded text-xs
                {{ $moveOut->tenant->status==='active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ ucfirst($moveOut->tenant->status) }}
            </span>
        </div>

        {{-- Unit Info --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Unit</h3>
            <p class="font-semibold text-gray-900 text-lg">{{ $moveOut->unit->unit_number }}</p>
            <p class="text-sm text-gray-500">{{ $moveOut->unit->building }} · Floor {{ $moveOut->unit->floor }}</p>
            <p class="text-sm text-gray-500 mt-1">Rent: ₹{{ number_format($moveOut->unit->monthly_rent) }}/mo</p>
            <span class="mt-2 inline-block px-2 py-0.5 rounded text-xs
                @if($moveOut->unit->status==='available') bg-green-100 text-green-700
                @elseif($moveOut->unit->status==='occupied') bg-blue-100 text-blue-700
                @else bg-yellow-100 text-yellow-700 @endif">
                {{ ucfirst($moveOut->unit->status) }}
            </span>
        </div>

        {{-- Agreement Info --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-3">Agreement</h3>
            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Start</span>
                    <span class="font-medium">{{ $moveOut->agreement->start_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Deposit</span>
                    <span class="font-medium">₹{{ number_format($moveOut->agreement->security_deposit) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="font-medium capitalize">{{ $moveOut->agreement->status }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Settlement (if calculated) --}}
    @if(in_array($moveOut->status, ['settlement_generated','approved','completed']))
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm mb-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-receipt text-green-500"></i> Final Settlement Breakdown
        </h3>
        <div class="max-w-sm space-y-2 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-600">Security Deposit Paid</span>
                <span class="font-medium">₹{{ number_format($moveOut->deposit_refund, 2) }}</span>
            </div>
            <div class="flex justify-between py-2 text-red-600">
                <span>Prorated Rent ({{ $moveOut->requested_move_out_date->day }} days)</span>
                <span>- ₹{{ number_format($moveOut->prorated_rent, 2) }}</span>
            </div>
            @if($moveOut->late_charges > 0)
            <div class="flex justify-between py-2 text-red-600">
                <span>Late Charges</span>
                <span>- ₹{{ number_format($moveOut->late_charges, 2) }}</span>
            </div>
            @endif
            @if($moveOut->damage_charges > 0)
            <div class="flex justify-between py-2 text-red-600">
                <span>Damage Charges</span>
                <span>- ₹{{ number_format($moveOut->damage_charges, 2) }}</span>
            </div>
            @endif
            @if($moveOut->other_charges > 0)
            <div class="flex justify-between py-2 text-red-600">
                <span>Other Charges</span>
                <span>- ₹{{ number_format($moveOut->other_charges, 2) }}</span>
            </div>
            @endif
            <div class="flex justify-between py-3 border-t-2 border-gray-200 font-bold text-base">
                <span>Net Refund to Tenant</span>
                <span class="text-green-600">₹{{ number_format($moveOut->net_refund, 2) }}</span>
            </div>
        </div>
    </div>
    @endif

    {{-- Damage Items --}}
    @if($moveOut->damageItems->count() > 0)
    <div class="bg-white rounded-xl border border-red-100 p-5 shadow-sm mb-6">
        <h3 class="font-semibold text-red-700 mb-3 flex items-center gap-2">
            <i class="fas fa-tools"></i> Damage Items
        </h3>
        <div class="space-y-2">
            @foreach($moveOut->damageItems as $item)
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $item->description }}</p>
                    @if($item->photo_path)
                        <a href="{{ asset('storage/'.$item->photo_path) }}" target="_blank"
                           class="text-xs text-blue-500 hover:underline">View Photo</a>
                    @endif
                </div>
                <span class="text-sm font-bold text-red-600">₹{{ number_format($item->charge, 2) }}</span>
            </div>
            @endforeach
            <div class="flex justify-between px-3 font-semibold text-sm pt-2 border-t border-red-100">
                <span>Total Damage Charges</span>
                <span class="text-red-600">₹{{ number_format($moveOut->damageItems->sum('charge'), 2) }}</span>
            </div>
        </div>
    </div>
    @endif

    {{-- Inspection Notes --}}
    @if($moveOut->inspection_notes)
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mb-6">
        <h3 class="font-semibold text-gray-800 mb-2">Inspection Notes</h3>
        <p class="text-sm text-gray-600">{{ $moveOut->inspection_notes }}</p>
        @if($moveOut->inspector)
        <p class="text-xs text-gray-400 mt-2">
            By {{ $moveOut->inspector->name }} on {{ $moveOut->inspected_at->format('d M Y, H:i') }}
        </p>
        @endif
    </div>
    @endif

    {{-- Activity Log --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-list-alt text-gray-400"></i> Activity Log
        </h3>
        <div class="space-y-3">
            @foreach($moveOut->activities as $log)
            <div class="flex gap-3 text-sm">
                <div class="w-2 h-2 rounded-full bg-blue-400 mt-1.5 flex-shrink-0"></div>
                <div>
                    <span class="font-medium text-gray-800">{{ ucwords(str_replace('_',' ',$log->action)) }}</span>
                    <span class="text-gray-500 ml-2">{{ $log->description }}</span>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $log->created_at->format('d M Y, H:i') }}
                        @if($log->user) · {{ $log->user->name }} @endif
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
