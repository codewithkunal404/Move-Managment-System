@extends('layouts.app')
@section('title', 'Submit Move-Out Request')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Submit Move-Out Request</h1>
        <p class="text-gray-500 mt-1">Fill in the details to begin your move-out process.</p>
    </div>

    {{-- Unit Info Card --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 mb-6 shadow-sm">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-door-open text-blue-600"></i>
            </div>
            <div>
                <p class="font-semibold text-gray-800">Unit {{ $agreement->unit->unit_number }}</p>
                <p class="text-sm text-gray-500">{{ $agreement->unit->building }} • Floor {{ $agreement->unit->floor }}</p>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4 mt-4 pt-4 border-t border-gray-100">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Monthly Rent</p>
                <p class="font-semibold text-gray-800">₹{{ number_format($agreement->monthly_rent) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Security Deposit</p>
                <p class="font-semibold text-gray-800">₹{{ number_format($agreement->security_deposit) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Since</p>
                <p class="font-semibold text-gray-800">{{ $agreement->start_date->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('tenant.moveout.store') }}"
          class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-5">
        @csrf
        <input type="hidden" name="agreement_id" value="{{ $agreement->id }}">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Preferred Move-Out Date <span class="text-red-500">*</span>
            </label>
            <input type="date" name="move_out_date" value="{{ old('move_out_date') }}"
                   min="{{ now()->addDays(1)->toDateString() }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            @error('move_out_date')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Reason for Moving Out</label>
            <textarea name="reason" rows="4" placeholder="Optional — let us know why you're moving..."
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm resize-none">{{ old('reason') }}</textarea>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
            <i class="fas fa-info-circle mr-1"></i>
            After submitting, a caretaker will inspect your unit. The security deposit refund will be
            calculated after the inspection and deducting any applicable charges.
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="flex-1 bg-blue-600 text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition text-sm">
                <i class="fas fa-paper-plane mr-2"></i>Submit Move-Out Request
            </button>
            <a href="{{ url()->previous() }}"
               class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 text-sm hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
