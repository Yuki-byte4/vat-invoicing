<?php
namespace App\Http\Controllers;

use App\Models\Buyer;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function index()
    {
        $buyers = Buyer::orderBy('name')->paginate(15);
        return view('buyers.index', compact('buyers'));
    }

    public function create()
    {
        return view('buyers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'vat_code'     => 'nullable|string|max:50',
            'company_code' => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:100',
            'phone'        => 'nullable|string|max:50',
        ]);
        Buyer::create($data);
        return redirect()->route('buyers.index')->with('success', 'Buyer added.');
    }

    public function edit(Buyer $buyer)
    {
        return view('buyers.edit', compact('buyer'));
    }

    public function update(Request $request, Buyer $buyer)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'vat_code'     => 'nullable|string|max:50',
            'company_code' => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:100',
            'phone'        => 'nullable|string|max:50',
        ]);
        $buyer->update($data);
        return redirect()->route('buyers.index')->with('success', 'Buyer updated.');
    }

    public function destroy(Buyer $buyer)
    {
        $buyer->delete();
        return redirect()->route('buyers.index')->with('success', 'Buyer deleted.');
    }

    public function show(Buyer $buyer) {}
}