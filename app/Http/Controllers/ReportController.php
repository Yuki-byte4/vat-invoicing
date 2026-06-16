<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('buyer');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $invoices    = $query->orderBy('date')->get();
        $totalAmount = $invoices->sum('total');

        return view('reports.index', compact('invoices', 'totalAmount'));
    }
}