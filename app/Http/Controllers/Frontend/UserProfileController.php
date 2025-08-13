<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Frontend\UserProfile;
use Illuminate\Http\RedirectResponse;

class UserProfileController extends Controller
{


    // Tampilkan profil user yang sedang login
    public function index()
    {
        $profile = UserProfile::where('user_id', Auth::id())->first();
        return view('user.profile.index', compact('profile'));
    }

    public function create()
    {
        // Policy check
        if (Auth::user()->cannot('create', UserProfile::class)) {
            abort(403, 'Anda sudah memiliki profile.');
        }
        return view('user.profile.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->cannot('create', UserProfile::class)) {
            abort(403, 'Anda sudah memiliki profile.');
        }

        $validated = $request->validate([
            'address' => 'nullable|string',
            'handphone' => 'nullable|string',
            'gender' => 'nullable|in:male,female,other',
            'profile_id' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        UserProfile::create($validated);

        return redirect()->route('dashboard.user_profiles.index')->with('success', 'Profil berhasil dibuat');
    }

    public function edit()
    {
        $profile = UserProfile::where('user_id', Auth::id())->firstOrFail();

        if (Auth::user()->cannot('update', $profile)) {
            abort(403);
        }

        return view('user.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = UserProfile::where('user_id', Auth::id())->firstOrFail();

        if (Auth::user()->cannot('update', $profile)) {
            abort(403);
        }

        $validated = $request->validate([
            'address' => 'nullable|string',
            'handphone' => 'nullable|string',
            'gender' => 'nullable|in:male,female,other',
            'profile_id' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $profile->update($validated);

        return redirect()->route('dashboard.user_profiles.index')->with('success', 'Profil berhasil diperbarui');
    }

    public function destroy()
    {
        $profile = UserProfile::where('user_id', Auth::id())->firstOrFail();

        if (Auth::user()->cannot('delete', $profile)) {
            abort(403);
        }

        $profile->delete();

        return redirect()->route('dashboard.user_profiles.index')->with('success', 'Profil berhasil dihapus');
    }
}
