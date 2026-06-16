@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Invoice Report</h1>
<form method="GET" action="{{ route('reports.index') }}" class="bg-white p-4 rounded shadow mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-sm font-medium text-gray-700">From</label>
        <input name="date_from" type="date" value="{{ request('date_from') }}"
               class="mt-1 border border-gray-300 rounded px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">To</label>
        <input name="date_to" type="date" value="{{ request('date_to') }}"
               class="mt-1 border border-gray-300 rounded px-3 py-2 text-sm">
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Filter</button>
    <a href="{{ route('reports.index') }}" class="text-gray-500 px-3 py-2 text-sm hover:underline">Clear</a>
</form>
<div class="bg-white rounded shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 text-left">
            <tr>
                <th class="px-4 py-3">Number</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Buyer</th>
                <th class="px-4 py-3 text-right">Subtotal</th>
                <th class="px-4 py-3 text-right">VAT</th>
                <th class="px-4 py-3 text-right">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($invoices as $invoice)
            <tr>
                <td class="px-4 py-3"><a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline">{{ $invoice->number }}</a></td>
                <td class="px-4 py-3 text-gray-500">{{ $invoice->date }}</td>
                <td class="px-4 py-3">{{ $invoice->buyer->name }}</td>
                <td class="px-4 py-3 text-right">€{{ number_format($invoice->subtotal, 2) }}</td>
                <td class="px-4 py-3 text-right">€{{ number_format($invoice->vat_amount, 2) }}</td>
                <td class="px-4 py-3 text-right font-semibold">€{{ number_format($invoice->total, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">No invoices found.</td></tr>
            @endforelse
        </tbody>
        @if($invoices->count())
        <tfoot class="bg-gray-50 font-bold">
            <tr>
                <td colspan="5" class="px-4 py-3 text-right">Grand Total:</td>
                <td class="px-4 py-3 text-right">€{{ number_format($totalAmount, 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection