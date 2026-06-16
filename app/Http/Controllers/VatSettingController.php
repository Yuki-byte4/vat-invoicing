<?php
namespace App\Http\Controllers;

use App\Models\VatSetting;
use Illuminate\Http\Request;

class VatSettingController extends Controller
{
    public function edit()
    {
        $vat = VatSetting::first() ?? new VatSetting(['rate' => 21]);
        return view('vat.edit', compact('vat'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        $vat = VatSetting::first();
        if ($vat) {
            $vat->update($data);
        } else {
            VatSetting::create($data);
        }

        return redirect()->route('vat.edit')->with('success', 'VAT rate updated.');
    }
}