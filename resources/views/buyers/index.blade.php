@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Buyers</h1>
    <a href="{{ route('buyers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ New Buyer</a>
</div>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">VAT Code</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($buyers as $buyer)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $buyer->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $buyer->vat_code ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $buyer->email ?? '—' }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('buyers.edit', $buyer) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('buyers.destroy', $buyer) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">No buyers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $buyers->links() }}</div>
@endsection
