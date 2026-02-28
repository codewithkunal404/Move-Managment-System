@extends('layouts.app')
@section('title', 'Inspection Form')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.moveout.show', $moveOut) }}" class="text-blue-600 text-sm hover:underline">
        ← Back to Request #{{ $moveOut->id }}
    </a>
    <h1 class="text-2xl font-bold text-gray-900 mt-2 mb-1">Unit Inspection</h1>
    <p class="text-gray-500 text-sm mb-6">Unit {{ $moveOut->unit->unit_number }} · Tenant {{ $moveOut->tenant->name }}</p>

    <form method="POST" action="{{ route('admin.moveout.inspection.submit', $moveOut) }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf

        {{-- Inspection Result --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h2 class="font-semibold text-gray-800 mb-4">Inspection Result</h2>
            <div class="grid grid-cols-2 gap-3">
                <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition
                              peer-checked:border-green-500 has-[:checked]:border-green-500 has-[:checked]:bg-green-50">
                    <input type="radio" name="result" value="ok" class="peer" required>
                    <div>
                        <p class="font-medium text-gray-800">✅ Unit OK</p>
                        <p class="text-xs text-gray-500">No damages found</p>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition
                              has-[:checked]:border-red-500 has-[:checked]:bg-red-50">
                    <input type="radio" name="result" value="damages_found" class="peer">
                    <div>
                        <p class="font-medium text-gray-800">⚠️ Damages Found</p>
                        <p class="text-xs text-gray-500">Add damage items below</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Notes --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Inspection Notes</label>
            <textarea name="notes" rows="3" placeholder="Overall condition of the unit..."
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
        </div>

        {{-- Damage Items --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm" id="damageSection">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-gray-800">Damage Items</h2>
                <button type="button" onclick="addDamage()"
                        class="text-sm text-blue-600 hover:underline font-medium">
                    + Add Item
                </button>
            </div>
            <div id="damageList" class="space-y-3">
                <p class="text-sm text-gray-400" id="noDamageMsg">No damage items added yet.</p>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-medium hover:bg-blue-700 transition">
                Submit Inspection
            </button>
            <a href="{{ route('admin.moveout.show', $moveOut) }}"
               class="px-5 py-3 border border-gray-300 rounded-xl text-gray-700 text-sm hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
let count = 0;
function addDamage() {
    document.getElementById('noDamageMsg').style.display = 'none';
    const i = count++;
    const div = document.createElement('div');
    div.className = 'flex gap-3 items-start p-4 bg-gray-50 rounded-lg';
    div.innerHTML = `
        <div class="flex-1 grid grid-cols-2 gap-3">
            <input type="text" name="damages[${i}][description]" placeholder="e.g. Broken window"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm col-span-2 focus:ring-2 focus:ring-blue-400" required>
            <input type="number" name="damages[${i}][charge]" placeholder="Charge (₹)" step="0.01" min="0"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400" required>
            <input type="file" name="damages[${i}][photo]" accept="image/*"
                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-500">
        </div>
        <button type="button" onclick="this.parentElement.remove()"
                class="text-red-400 hover:text-red-600 mt-2 text-lg">×</button>
    `;
    document.getElementById('damageList').appendChild(div);
}
</script>
@endsection
