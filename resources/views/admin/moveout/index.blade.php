@extends('layouts.app')
@section('title', 'Move-Out Requests')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Move-Out Requests</h1>
        <p class="text-gray-500 text-sm">Manage all tenant move-out requests</p>
    </div>
</div>

{{-- Status Filter Tabs --}}
<div class="flex gap-2 mb-6 flex-wrap">
    @php
        $tabs = ['all'=>'All','pending'=>'Pending','inspection_scheduled'=>'Inspection Scheduled',
                 'inspection_done'=>'Inspected','settlement_generated'=>'Settlement Ready',
                 'approved'=>'Approved','completed'=>'Completed'];
    @endphp
    @foreach($tabs as $val => $label)
    <a href="{{ route('admin.moveout.index', ['status'=>$val]) }}"
       class="px-4 py-1.5 rounded-full text-sm font-medium transition
              {{ $status==$val ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
        {{ $label }}
        @if(isset($counts[$val]))
            <span class="ml-1 {{ $status==$val ? 'opacity-80' : 'text-gray-400' }}">
                ({{ $counts[$val] }})
            </span>
        @endif
    </a>
    @endforeach
</div>

{{-- Table --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-100">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tenant</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Unit</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Move-Out Date</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Submitted</th>
                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($moveOuts as $m)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-5 py-3 text-sm text-gray-400">#{{ $m->id }}</td>
                <td class="px-5 py-3">
                    <p class="text-sm font-medium text-gray-800">{{ $m->tenant->name }}</p>
                    <p class="text-xs text-gray-400">{{ $m->tenant->email }}</p>
                </td>
                <td class="px-5 py-3 text-sm text-gray-700 font-medium">{{ $m->unit->unit_number }}</td>
                <td class="px-5 py-3 text-sm text-gray-700">
                    {{ $m->requested_move_out_date->format('d M Y') }}
                </td>
                <td class="px-5 py-3">
                    @php $c = $m->statusColor(); @endphp
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        @if($c=='yellow') bg-yellow-100 text-yellow-800
                        @elseif($c=='blue') bg-blue-100 text-blue-800
                        @elseif($c=='purple') bg-purple-100 text-purple-800
                        @elseif($c=='orange') bg-orange-100 text-orange-800
                        @elseif($c=='green') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-700 @endif">
                        {{ $m->statusLabel() }}
                    </span>
                </td>
                <td class="px-5 py-3 text-sm text-gray-500">{{ $m->created_at->format('d M') }}</td>
                <td class="px-5 py-3 text-right">
                    <a href="{{ route('admin.moveout.show', $m) }}"
                       class="text-blue-600 hover:underline text-sm font-medium">View →</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-10 text-center text-gray-400 text-sm">
                    No move-out requests found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($moveOuts->hasPages())
    <div class="px-5 py-3 border-t border-gray-100">
        {{ $moveOuts->links() }}
    </div>
    @endif
</div>
@endsection
