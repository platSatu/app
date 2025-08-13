<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Request;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    protected function generateUniqueId()
    {
        do {
            $uniqueId = 'ps' . mt_rand(100000, 999999);
        } while (User::where('unique_id', $uniqueId)->exists());

        return $uniqueId;
    }


    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cek apakah user sudah ada di DB berdasarkan email
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {

                $uniqueId = $this->generateUniqueId();

                // Jika belum ada, buat user baru
                $user = User::create([
                    'unique_id' => $uniqueId, // sesuaikan logika unique_id kamu
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)), // random password karena login via Google
                    'role' => 'user',
                    'status' => false, // status nonaktif, bisa disesuaikan
                    'saldo' => 0,
                ]);
            }

            // Update info login terakhir
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => Request::ip(),
                'user_agent' => request()->header('User-Agent'),
            ]);

            Auth::login($user);

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login gagal: ' . $e->getMessage());
        }
    }
}
