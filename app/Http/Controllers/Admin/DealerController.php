<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\Request;

class DealerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $dealers = Dealer::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('shop_name', 'like', "%{$q}%")
                ->orWhere('district', 'like', "%{$q}%")
                ->orWhere('area', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->orderBy('district')->orderBy('sort_order')->orderBy('shop_name')
            ->paginate(30)->withQueryString();

        return view('admin.dealers.index', compact('dealers', 'q'));
    }

    /** Turn the whole dealer system on or off on the public site; dealer records are kept either way. */
    public function toggleSystem()
    {
        $on = ! dealers_enabled();
        \App\Models\Setting::set('dealers_enabled', $on ? '1' : '0');

        return back()->with('success', $on ? 'Dealer system is on. Find a Dealer and Dealer Price are back on the website.' : 'Dealer system is off. Find a Dealer, Dealer Price and the dealer sections are hidden from the website. The dealership form stays open.');
    }

    public function create()
    {
        return view('admin.dealers.form', ['dealer' => new Dealer(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Dealer::create($this->validated($request));

        return redirect()->route('admin.dealers.index')->with('success', 'Dealer added.');
    }

    public function edit(Dealer $dealer)
    {
        return view('admin.dealers.form', compact('dealer'));
    }

    public function update(Request $request, Dealer $dealer)
    {
        $dealer->update($this->validated($request));

        return redirect()->route('admin.dealers.index')->with('success', 'Dealer updated.');
    }

    public function destroy(Dealer $dealer)
    {
        $dealer->delete();

        return back()->with('success', 'Dealer deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'shop_name' => 'required|string|max:120',
            'contact_name' => 'nullable|string|max:100',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'phone_alt' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'district' => 'required|string|max:60',
            'thana' => 'nullable|string|max:100',
            'area' => 'nullable|string|max:100',
            'address' => 'required|string|max:255',
            'map_url' => 'nullable|url:https|max:500',
            'brands' => 'nullable|string|max:150',
            'sort_order' => 'nullable|integer|min:0|max:65000',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
