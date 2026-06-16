@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">New Buyer</h1>
<form method="POST" action="{{ route('buyers.store') }}" class="bg-white p-6 rounded shadow max-w-xl space-y-4">
    @csrf
    @foreach(['name'=>'Name','address'=>'Address','vat_code'=>'VAT Code','company_code'=>'Company Code','email'=>'Email','phone'=>'Phone'] as $field => $label)
    <div>
        <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
        <input name="{{ $field }}" value="{{ old($field) }}"
               class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm">
        @error($field)<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    @endforeach
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Save</button>
</form>
@endsection