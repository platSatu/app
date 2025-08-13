<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\UserVoucher;
use App\Models\Admin\Package;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class UserVoucherController extends Controller
{
    public function index()
    {
        $userVouchers = UserVoucher::with(['user', 'package'])->latest()->get();
        return view('admin.user_voucher.index', compact('userVouchers'));
    }




    public function create()
    {
        $packages = Package::all(); // pastikan memanggil model yang benar
        return view('admin.user_voucher.create', compact('packages'));
    }


    protected function generateUniqueVoucherCode()
    {
        do {
            $code = 'UV' . mt_rand(100000, 999999); // prefix UV misal
        } while (UserVoucher::where('voucher_code', $code)->exists()); // ganti jadi voucher_code

        return $code;
    }

    protected function generateUrlCode()
    {
        return 'URL' . strtoupper(Str::random(10)); // Contoh prefix + random string 10 karakter
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'status' => 'required|string|max:50',
            'used_at' => 'nullable|date',
        ]);

        $validated['id'] = (string) Str::uuid();
        $validated['voucher_code'] = $this->generateUniqueVoucherCode();
        $validated['url_code'] = $this->generateUrlCode();

        $validated['valid_from'] = null;
        $validated['valid_until'] = null;

        // Ambil user yang login
        $validated['user_id'] = Auth::id();

        UserVoucher::create($validated);

        return redirect()->route('admin.user_voucher.index')->with('success', 'User Voucher berhasil dibuat');
    }



    public function edit($id)
{
    $userVoucher = UserVoucher::findOrFail($id);
    $users = \App\Models\User::all();
    $packages = Package::all();

    return view('admin.user_voucher.edit', compact('userVoucher', 'users', 'packages'));
}

public function update(Request $request, $id)
{
    $userVoucher = UserVoucher::findOrFail($id);

    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'package_id' => 'required|exists:packages,id',
        'status' => 'required|string|max:50',
        'valid_from' => 'nullable|date',
        'valid_until' => 'nullable|date|after_or_equal:valid_from',
        'used_at' => 'nullable|date',
    ]);

    $userVoucher->update($validated);

    return redirect()->route('admin.user_voucher.index')->with('success', 'Voucher berhasil diperbarui');
}

    public function destroy(UserVoucher $user_voucher)
    {
        $user_voucher->delete();
        return redirect()->route('admin.user_voucher.index')->with('success', 'User Voucher berhasil dihapus');
    }
}
