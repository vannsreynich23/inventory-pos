<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Demo settings kept in the session (no database table)
class SettingsController extends Controller
{
    private function defaults(): array
    {
        return [
            'store_name'     => 'Mini-POS',
            'currency'       => 'USD',
            'vat_rate'       => config('shop.vat_rate'),
            'low_stock'      => 5,
            'receipt_header' => 'Thank you for shopping with us.',
            'receipt_footer' => 'Please keep this receipt.',
            'block_negative' => true,
            'flag_low'       => true,
        ];
    }

    public function index()
    {
        $settings = array_merge($this->defaults(), session('settings', []));

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name'     => 'required|string|max:100',
            'currency'       => 'required|string|max:5',
            'vat_rate'       => 'required|numeric|min:0|max:100',
            'low_stock'      => 'required|integer|min:0|max:10000',
            'receipt_header' => 'nullable|string|max:150',
            'receipt_footer' => 'nullable|string|max:150',
        ]);

        // An unchecked box sends nothing, so read it as true/false
        $data['block_negative'] = $request->boolean('block_negative');
        $data['flag_low'] = $request->boolean('flag_low');

        session(['settings' => $data]);

        return redirect()->route('settings.index')->with('success', 'Settings saved for this session.');
    }

    public function reset()
    {
        session()->forget('settings');

        return redirect()->route('settings.index')->with('success', 'Settings reset to defaults.');
    }
}
