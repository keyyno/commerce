<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $addresses = Address::where('user_id', $user->id)
                            ->orderByDesc('is_default')
                            ->orderByDesc('created_at')
                            ->get();

        return view('user.profile', compact('user', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'          => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'full_address'   => 'required|string',
        ]);

        $userId = Auth::id();

        // If this is the first address, make it default
        $isFirst = Address::where('user_id', $userId)->count() === 0;

        Address::create([
            'user_id'        => $userId,
            'label'          => $request->label,
            'recipient_name' => $request->recipient_name,
            'phone'          => $request->phone,
            'full_address'   => $request->full_address,
            'is_default'     => $isFirst || $request->boolean('is_default'),
        ]);

        // If set as default, unset others
        if ($request->boolean('is_default') && !$isFirst) {
            $latest = Address::where('user_id', $userId)->latest()->first();
            Address::where('user_id', $userId)
                   ->where('id', '!=', $latest->id)
                   ->update(['is_default' => false]);
        }

        return back()->with('success', 'Alamat berhasil ditambahkan!');
    }

    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'label'          => 'required|string|max:50',
            'recipient_name' => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'full_address'   => 'required|string',
        ]);

        $address->update([
            'label'          => $request->label,
            'recipient_name' => $request->recipient_name,
            'phone'          => $request->phone,
            'full_address'   => $request->full_address,
        ]);

        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, assign default to the first remaining
        if ($wasDefault) {
            $next = Address::where('user_id', Auth::id())->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Alamat berhasil dihapus!');
    }

    public function setDefault(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        // Unset all defaults for this user
        Address::where('user_id', Auth::id())
               ->update(['is_default' => false]);

        $address->update(['is_default' => true]);

        return back()->with('success', 'Alamat utama berhasil diubah!');
    }
}
