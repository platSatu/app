<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frontend\UserDeposit;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Duitku\Config as DuitkuConfig;
use Duitku\Pop as DuitkuPop;
use Illuminate\Support\Facades\Log;

class DepositUserController extends Controller
{
    public function create()
    {
        return view('frontend.formdeposit');
    }


    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:1000000000',
        ]);

        if ($request->amount % 10000 !== 0) {
            return response()->json(['error' => 'Jumlah deposit harus kelipatan 10000'], 400);
        }

        DB::beginTransaction();
        try {
            $user = auth()->user();
            $order_id = 'DP-' . time();

            // Simpan data deposit ke database
            $deposit = UserDeposit::create([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'user_id' => $user->id,
                'amount' => $request->amount,
                'transaction_type' => 'deposit',
                'payment_status' => 'pending',
                'payment_method' => 'duitku',
                'transaction_date' => now(),
                'order_id' => $order_id,
                'balance' => 0,
                'transaction_id' => 0,
                'kredit' => 0,
                'debit' => 0,
                'saldo' => 0,
            ]);

            // Konfigurasi Duitku
            $duitkuConfig = new \Duitku\Config(env('DUITKU_MERCHANT_KEY'), env('DUITKU_MERCHANT_CODE'));
            $duitkuConfig->setSandboxMode(true);  // ubah ke false kalau sudah live
            $duitkuConfig->setSanitizedMode(true);
            $duitkuConfig->setDuitkuLogs(true);

            // Detail customer
            $customerDetail = [
                'firstName' => $user->name,
                'lastName' => '',
                'email' => $user->email,
                'phoneNumber' => $user->phone ?? '081234567890',
            ];

            $params = [
                'paymentAmount' => (string) $request->amount,
                'merchantOrderId' => $order_id,
                'productDetails' => 'Deposit Saldo',
                'email' => $user->email,
                'phoneNumber' => $user->phone ?? '081234567890',
                'customerVaName' => $user->name,
                'itemDetails' => [
                    [
                        'name' => 'Deposit Saldo',
                        'price' => (int) $request->amount,
                        'quantity' => 1,
                    ],
                ],
                'customerDetail' => $customerDetail,
                'callbackUrl' => route('duitku.callback'),
                'returnUrl' => route('deposit.success'),
                'expiryPeriod' => 60,
            ];

            Log::debug('Params request ke Duitku', ['params' => $params]);

            $responseRaw = \Duitku\Pop::createInvoice($params, $duitkuConfig);
            Log::debug('Response raw dari Duitku', ['response' => $responseRaw]);

            $response = json_decode($responseRaw, true);
            Log::debug('Response decode dari Duitku', ['response' => $response]);

            if (!is_array($response) || !isset($response['reference'], $response['paymentUrl'])) {
                throw new \Exception('Gagal membuat invoice dari Duitku');
            }

            DB::commit();

            return response()->json([
                'reference' => $response['reference'],
                'paymentUrl' => $response['paymentUrl'],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error membuat invoice Duitku', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'user_id' => auth()->id(),
            ]);

            return response()->json(['error' => 'Gagal membuat invoice'], 500);
        }
    }



}
