<?php
namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\VatSetting;
use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('buyer')->orderByDesc('id')->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $buyers  = Buyer::orderBy('name')->get();
        $vat     = VatSetting::first()->rate ?? 21;
        $counter = (Invoice::max('counter') ?? 0) + 1;
        return view('invoices.create', compact('buyers', 'vat', 'counter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'             => 'required|date',
            'buyer_id'         => 'required|exists:buyers,id',
            'issued_by'        => 'required|string|max:100',
            'received_by'      => 'nullable|string|max:100',
            'vat_mode'         => 'required|in:per_line,total',
            'lines'            => 'required|array|min:1',
            'lines.*.name'     => 'required|string',
            'lines.*.price'    => 'required|numeric|min:0',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit'     => 'required|string',
        ]);

        $vatRate  = VatSetting::first()->rate ?? 21;
        $counter  = (Invoice::max('counter') ?? 0) + 1;
        $subtotal = 0;

        foreach ($request->lines as $line) {
            $subtotal += $line['price'] * $line['quantity'];
        }

        $vatAmount = round($subtotal * $vatRate / 100, 2);
        $total     = round($subtotal + $vatAmount, 2);

        $invoice = Invoice::create([
            'series'      => 'INV',
            'counter'     => $counter,
            'date'        => $request->date,
            'buyer_id'    => $request->buyer_id,
            'issued_by'   => $request->issued_by,
            'received_by' => $request->received_by,
            'vat_mode'    => $request->vat_mode,
            'subtotal'    => $subtotal,
            'vat_amount'  => $vatAmount,
            'total'       => $total,
        ]);

        foreach ($request->lines as $line) {
            InvoiceLine::create([
                'invoice_id' => $invoice->id,
                'name'       => $line['name'],
                'price'      => $line['price'],
                'unit'       => $line['unit'],
                'quantity'   => $line['quantity'],
                'line_total' => round($line['price'] * $line['quantity'], 2),
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('buyer', 'lines');
        $company = CompanySetting::first();
        $vat     = VatSetting::first();
        return view('invoices.show', compact('invoice', 'company', 'vat'));
    }

    public function edit(Invoice $invoice)
    {
        $buyers = Buyer::orderBy('name')->get();
        $vat    = VatSetting::first()->rate ?? 21;
        $invoice->load('lines');
        return view('invoices.edit', compact('invoice', 'buyers', 'vat'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'date'             => 'required|date',
            'buyer_id'         => 'required|exists:buyers,id',
            'issued_by'        => 'required|string|max:100',
            'received_by'      => 'nullable|string|max:100',
            'vat_mode'         => 'required|in:per_line,total',
            'lines'            => 'required|array|min:1',
            'lines.*.name'     => 'required|string',
            'lines.*.price'    => 'required|numeric|min:0',
            'lines.*.quantity' => 'required|numeric|min:0.01',
            'lines.*.unit'     => 'required|string',
        ]);

        $vatRate  = VatSetting::first()->rate ?? 21;
        $subtotal = 0;

        foreach ($request->lines as $line) {
            $subtotal += $line['price'] * $line['quantity'];
        }

        $vatAmount = round($subtotal * $vatRate / 100, 2);
        $total     = round($subtotal + $vatAmount, 2);

        $invoice->update([
            'date'        => $request->date,
            'buyer_id'    => $request->buyer_id,
            'issued_by'   => $request->issued_by,
            'received_by' => $request->received_by,
            'vat_mode'    => $request->vat_mode,
            'subtotal'    => $subtotal,
            'vat_amount'  => $vatAmount,
            'total'       => $total,
        ]);

        $invoice->lines()->delete();

        foreach ($request->lines as $line) {
            InvoiceLine::create([
                'invoice_id' => $invoice->id,
                'name'       => $line['name'],
                'price'      => $line['price'],
                'unit'       => $line['unit'],
                'quantity'   => $line['quantity'],
                'line_total' => round($line['price'] * $line['quantity'], 2),
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load('buyer', 'lines');
        $company = CompanySetting::first();
        $vat     = VatSetting::first();
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'company', 'vat'));
        return $pdf->stream('invoice-' . $invoice->number . '.pdf');
    }
}
