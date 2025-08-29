<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\GoogleUser;
use App\Models\GithubUser;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', function () {
    return view('auth.login');
});

// Dashboard (Protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Google OAuth Routes
|--------------------------------------------------------------------------
*/

// Google Login Redirect
Route::get('auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

// Google Callback
Route::get('auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();

    // Store/Update User in Main Users Table
    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name'     => $googleUser->getName(),
            'email'    => $googleUser->getEmail(),
            'password' => bcrypt(str()->random(16)),
        ]
    );

    // Store/Update Extra Google Data in google_users Table
    GoogleUser::updateOrCreate(
        ['google_id' => $googleUser->getId()],
        [
            'user_id'        => $user->id,
            'google_id'      => $googleUser->getId(),
            'given_name'     => $googleUser->user['given_name'] ?? null,
            'family_name'    => $googleUser->user['family_name'] ?? null,
            'picture'        => $googleUser->user['picture'] ?? null,
            'email_verified' => $googleUser->user['email_verified'] ?? false,
            'token'          => $googleUser->token,
            'expires_in'     => $googleUser->expiresIn,
            'scopes'         => json_encode($googleUser->approvedScopes),
        ]
    );

    // Login the User
    Auth::login($user);

    return redirect('/dashboard');
});

/*
|--------------------------------------------------------------------------
| GitHub OAuth Routes
|--------------------------------------------------------------------------
*/

// GitHub Login Redirect
Route::get('auth/github', function () {
    return Socialite::driver('github')->redirect();
})->name('github.login');

// GitHub Callback
Route::get('auth/github/callback', function () {
    $githubUser = Socialite::driver('github')->stateless()->user();

    // Store/Update User in Main Users Table
    $user = User::updateOrCreate(
        ['email' => $githubUser->getEmail()],
        [
            'name'     => $githubUser->getName() ?? $githubUser->getNickname(),
            'email'    => $githubUser->getEmail(),
            'password' => bcrypt(str()->random(16)),
        ]
    );

    // Store/Update GitHub-Specific Data in github_users Table
    GithubUser::updateOrCreate(
        ['github_id' => $githubUser->getId()],
        [
            'user_id'       => $user->id,
            'github_id'     => $githubUser->getId(),
            'nickname'      => $githubUser->getNickname(),
            'avatar'        => $githubUser->getAvatar(),
            'token'         => $githubUser->token,
            'refresh_token' => $githubUser->refreshToken ?? null,
            'expires_in'    => $githubUser->expiresIn,
        ]
    );

    // Login the User
    Auth::login($user);

    return redirect('/dashboard');
});

require __DIR__ . '/auth.php';
