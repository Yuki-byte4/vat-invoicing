<?php
namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;

class CompanySettingController extends Controller
{
    public function edit()
    {
        $setting = CompanySetting::first() ?? new CompanySetting();
        return view('settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'vat_code'     => 'required|string|max:50',
            'company_code' => 'required|string|max:50',
            'phone'        => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:100',
            'bank_account' => 'nullable|string|max:100',
        ]);

        $setting = CompanySetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            CompanySetting::create($data);
        }

        return redirect()->route('settings.edit')->with('success', 'Settings saved.');
    }
}