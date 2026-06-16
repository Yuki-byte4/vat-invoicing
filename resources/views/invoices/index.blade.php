@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Invoices</h1>
    <a href="{{ route('invoices.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">+ New Invoice</a>
</div>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Buyer</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($invoices as $invoice)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $invoice->number }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $invoice->date }}</td>
                <td class="px-4 py-3">{{ $invoice->buyer->name }}</td>
                <td class="px-4 py-3 font-semibold">€{{ number_format($invoice->total, 2) }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">View</a>
                    <a href="{{ route('invoices.edit', $invoice) }}" class="text-yellow-600 hover:underline">Edit</a>
                    <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="text-green-600 hover:underline">PDF</a>
                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">No invoices yet. Create your first one!</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $invoices->links() }}</div>
@endsection