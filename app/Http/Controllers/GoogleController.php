<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors([
                'email' => 'Login Google gagal, coba lagi.',
            ]);
        }

        // Cari berdasarkan google_id, kalau belum ada cari berdasarkan email
        $user = User::where('google_id', $googleUser->getId())
                    ->orWhere('email', $googleUser->getEmail())
                    ->first();

        if ($user) {
            // User lama: hubungkan akun Google-nya
            if (!$user->google_id) {
                $user->google_id = $googleUser->getId();
                $user->save();
            }
        } else {
            // User baru
            $user = User::create([
                'name'      => $googleUser->getName(),
                'username'  => Str::before($googleUser->getEmail(), '@'),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password'  => Hash::make(Str::random(24)), 
                'email_verified_at' => now(),
            ]);
            $user->save();
        }

        Auth::login($user, true);

        return redirect('/home');
    }
}