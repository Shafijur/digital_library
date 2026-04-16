<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use Laravel\Socialite\Facades\Socialite;
// use App\Models\User;
// use Illuminate\Support\Facades\Auth;

// class SocialLoginController extends Controller
// {
//     public function redirectToGoogle()
//     {
//         return Socialite::driver('google')->redirect();
//     }

//     public function handleGoogleCallback()
//     {
//         $googleUser = Socialite::driver('google')->user();

//         $user = User::updateOrCreate(
//             ['email' => $googleUser->email],
//             [
//                 'name' => $googleUser->name,
//                 'password' => bcrypt(str()->random(16)),
//             ]
//         );

//         Auth::login($user);

//         return redirect('/home');
//     }

//     public function redirectToFacebook()
//     {
//         return Socialite::driver('facebook')->redirect();
//     }

//     public function handleFacebookCallback()
//     {
//         $fbUser = Socialite::driver('facebook')->user();

//         $user = User::updateOrCreate(
//             ['email' => $fbUser->email],
//             [
//                 'name' => $fbUser->name,
//                 'password' => bcrypt(str()->random(16)),
//             ]
//         );

//         Auth::login($user);

//         return redirect('/home');
//     }
// }