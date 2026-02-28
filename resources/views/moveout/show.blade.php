@extends('layouts.app')
@section('title', 'Move-Out Status')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Move-Out Request</h1>
            <p class="text-gray-500 text-sm mt-0.5">Request #{{ $moveOut->id }} • Unit {{ $moveOut->unit->unit_number }}</p>
        </div>
        @php
            $colors = ['pending'=>'yellow','inspection_scheduled'=>'blue','inspection_done'=>'purple',
                       'settlement_generated'=>'orange','approved'=>'green','completed'=>'gray'];
            $c = $colors[$moveOut->status] ?? 'gray';
        @endphp
        <span class="px-3 py-1 rounded-full text-sm font-medium
            @if($c=='yellow') bg-yellow-100 text-yellow-800
            @elseif($c=='blue') bg-blue-100 text-blue-800
            @elseif($c=='purple') bg-purple-100 text-purple-800
            @elseif($c=='orange') bg-orange-100 text-orange-800
            @elseif($c=='green') bg-green-100 text-green-800
            @else bg-gray-100 text-gray-800 @endif">
            {{ $moveOut->statusLabel() }}
        </span>
    </div>

    {{-- PROGRESS TRACKER --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6 shadow-sm">
        <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-5">Progress</h2>
        @php
            $steps = [
                ['label'=>'Request Submitted',      'icon'=>'fa-file-alt',      'step'=>1],
                ['label'=>'Inspection Scheduled',   'icon'=>'fa-calendar-check','step'=>2],
                ['label'=>'Inspection Done',        'icon'=>'fa-search',        'step'=>3],
                ['label'=>'Settlement Generated',   'icon'=>'fa-calculator',    'step'=>4],
                ['label'=>'Manager Approved',       'icon'=>'fa-check-circle',  'step'=>5],
                ['label'=>'Completed',              'icon'=>'fa-flag-checkered','step'=>6],
            ];
            $current = $moveOut->stepNumber();
        @endphp

        <div class="relative">
            <div class="absolute top-5 left-5 right-5 h-0.5 bg-gray-200"></div>
            <div class="absolute top-5 left-5 h-0.5 bg-blue-500 transition-all"
                 style="width: calc({{ (($current-1)/5)*100 }}% - 10px)"></div>

            <div class="relative flex justify-between">
                @foreach($steps as $s)
                    @php $done = $current >= $s['step']; $active = $current == $s['step']; @endphp
                    <div class="flex flex-col items-center gap-2" style="width:60px">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10
                            {{ $done ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-400' }}
                            {{ $active ? 'ring-4 ring-blue-100' : '' }}">
                            <i class="fas {{ $s['icon'] }} text-sm"></i>
                        </div>
                        <p class="text-xs text-center leading-tight
                            {{ $done ? 'text-gray-800 font-medium' : 'text-gray-400' }}">
                            {{ $s['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
        {{-- Request Details --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i> Request Details
            </h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Move-Out Date</dt>
                    <dd class="font-medium">{{ $moveOut->requested_move_out_date->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Unit</dt>
                    <dd class="font-medium">{{ $moveOut->unit->unit_number }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Submitted</dt>
                    <dd class="font-medium">{{ $moveOut->created_at->format('d M Y') }}</dd>
                </div>
                @if($moveOut->reason)
                <div class="pt-2 border-t border-gray-100">
                    <dt class="text-gray-500 mb-1">Reason</dt>
                    <dd class="text-gray-700">{{ $moveOut->reason }}</dd>
                </div>
                @endif
            </dl>
        </div>

        {{-- Settlement Summary (shown after calculation) --}}
        @if(in_array($moveOut->status, ['settlement_generated','approved','completed']))
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-calculator text-green-500"></i> Settlement Summary
            </h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Security Deposit</dt>
                    <dd class="font-medium">₹{{ number_format($moveOut->deposit_refund, 2) }}</dd>
                </div>
                <div class="flex justify-between text-red-600">
                    <dt>Prorated Rent</dt>
                    <dd>- ₹{{ number_format($moveOut->prorated_rent, 2) }}</dd>
                </div>
                @if($moveOut->late_charges > 0)
                <div class="flex justify-between text-red-600">
                    <dt>Late Charges</dt>
                    <dd>- ₹{{ number_format($moveOut->late_charges, 2) }}</dd>
                </div>
                @endif
                @if($moveOut->damage_charges > 0)
                <div class="flex justify-between text-red-600">
                    <dt>Damage Charges</dt>
                    <dd>- ₹{{ number_format($moveOut->damage_charges, 2) }}</dd>
                </div>
                @endif
                <div class="flex justify-between font-bold text-base border-t border-gray-200 pt-2 mt-2">
                    <dt class="text-gray-800">Net Refund</dt>
                    <dd class="text-green-600">₹{{ number_format($moveOut->net_refund, 2) }}</dd>
                </div>
            </dl>
        </div>
        @endif
    </div>

    {{-- Damage Items --}}
    @if($moveOut->damageItems->count() > 0)
    <div class="bg-white rounded-xl border border-red-100 p-5 shadow-sm mb-6">
        <h2 class="font-semibold text-red-700 mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle"></i> Damage Items Found
        </h2>
        <div class="space-y-2">
            @foreach($moveOut->damageItems as $item)
            <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg text-sm">
                <span class="text-gray-700">{{ $item->description }}</span>
                <span class="font-semibold text-red-600">₹{{ number_format($item->charge, 2) }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Activity Timeline --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-gray-400"></i> Activity Timeline
        </h2>
        <div class="space-y-4">
            @forelse($moveOut->activities as $activity)
            <div class="flex gap-3">
                <div class="w-8 h-8 bg-blue-50 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-circle text-blue-400 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800">{{ ucwords(str_replace('_',' ',$activity->action)) }}</p>
                    <p class="text-xs text-gray-500">{{ $activity->description }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $activity->created_at->diffForHumans() }}
                        @if($activity->user) • {{ $activity->user->name }} @endif
                    </p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400">No activity yet.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
