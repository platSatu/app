<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\UserVoucher;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ValidasiVoucherController extends Controller
{

    public function index()
    {
        $vouchers = UserVoucher::with('package')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10); // Atur jumlah data per halaman

        return view('frontend.indexvoucher', compact('vouchers'));
    }


    public function showForm()
    {
        return view('frontend.validasivoucher');
    }

    public function validasiVoucher(Request $request)
    {
        $request->validate([
            'voucher_code' => 'required|string',
        ]);

        $voucher = UserVoucher::with('package')->where('voucher_code', $request->voucher_code)->first();

        if (!$voucher) {
            return back()->withErrors(['voucher_code' => 'Kode voucher tidak ditemukan.'])->withInput();
        }

        if ($voucher->used_at) {
            return back()->withErrors(['voucher_code' => 'Voucher sudah pernah digunakan.'])->withInput();
        }

        // Update valid_from, valid_until dan used_at
        $now = Carbon::now();
        $durationDays = $voucher->package->duration_days ?? 0;

        $voucher->valid_from = $now;
        $voucher->valid_until = $now->copy()->addDays($durationDays);
        $voucher->used_at = $now;
        $voucher->user_id = Auth::id(); // user yang sedang login
        $voucher->status = 'used';

        $voucher->save();

        return back()->with('success', 'Voucher berhasil divalidasi dan digunakan.');
    }
}
