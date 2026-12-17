<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SocialiteController extends Controller
{
    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback()
    {
        try {
            $githubUser = Socialite::driver('github')->user();
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'فشل تسجيل الدخول عبر GitHub');
        }

        $email = $githubUser->getEmail();

        // A GitHub account can hide its email; without one there is nothing to
        // identify the account by and the users table has no email to store.
        if (empty($email)) {
            return redirect('/login')->with('error', 'فشل تسجيل الدخول عبر GitHub');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {

            $user = User::create([
                'name' => $githubUser->getName() ?? $githubUser->getNickname(),
                'email' => $email,
                'password' => bcrypt(uniqid()), 
            ]);
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect($user->homeRoute(request()->session()->pull('url.intended')));
    }
}
