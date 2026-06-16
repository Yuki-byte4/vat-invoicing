@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">VAT Rate</h1>
<form method="POST" action="{{ route('vat.update') }}" class="bg-white p-6 rounded shadow max-w-sm space-y-4">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-medium text-gray-700">VAT Rate (%)</label>
        <input name="rate" type="number" step="0.01" min="0" max="100"
               value="{{ old('rate', $vat->rate) }}"
               class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm">
        @error('rate')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Update</button>
</form>
@endsection