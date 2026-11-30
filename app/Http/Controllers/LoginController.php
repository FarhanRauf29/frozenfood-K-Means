<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\passwordresettoken;
use Gregwar\Captcha\CaptchaBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    public function indexlogin()
    {
        // $builder = new CaptchaBuilder();
        // $builder->build();
        // session(['captcha' => $builder->getPhrase()]);

        // return view('pages.auth.login', ['captcha' => $builder->inline()]);

        return view('pages.auth.login');
    }
    public function login(Request $request)
    {
        // $validatedcaptcha = $request->validate([
        //     'captcha' => 'required'
        // ]);

        $datauser = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);


        $cek = User::where('email', $datauser['email'])->first();

        if ($cek) {
            if ($cek->deleted === 1 || $cek->status === 0) {
                return back()->with('Failed', 'Maaf, email dan password yang anda masukan salah');
            }
        }
        // if ($request->input('captcha') !== session('captcha')) {
        //     return back()->with('Failed', 'Captcha tidak valid');
        // }

        if (Auth::attempt($datauser)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->with('Failed', 'Maaf, email dan password yang anda masukan salah');
    }

    public function lupapassword()
    {
        return view('pages/auth/resetpassword');
    }

    public function resetpassword(Request $request)
    {

        $validatedData = $request->validate([
            'email' => 'required|email|max:100|email'
        ]);


        $user = User::where('email', $validatedData['email'])->first();
        if (!$user) {
            return back()->with('Failed', 'Mohon maaf, email tidak terdaftar dalam sistem');
        }


        PasswordResetToken::where('email', $validatedData['email'])->delete();


        $token = Str::random(50);

        PasswordResetToken::create([
            'email' => $validatedData['email'],
            'token' => $token
        ]);


        $response = Password::sendResetLink($validatedData);

        if ($response == Password::RESET_LINK_SENT) {
            return redirect()->Route('login')->with('Success', 'Silahkan cek email anda untuk mereset password');
        }

        return back()->with('Failed', 'Mohon maaf, terjadi masalah dalam pengiriman tautan reset password.');
    }
    public function showResetForm($token)
    {
        return view('pages.auth.gantipassword', ['token' => $token]);
    }

    // Proses reset password
    public function gantipassword(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);

        $cek = passwordresettoken::where('email', $validatedData['email'])->first();

        $cektoken = Hash::check($validatedData['token'], $cek->token);

        if (!$cektoken) {
            return back()->with('Failed', 'Token tidak valid atau sudah kadaluarsa.');
        }

        $user = User::where('email', $cek->email)->first();
        $ubahpassword = $user->update([
            'password' => Hash::make($validatedData['password'])
        ]);

        if (!$ubahpassword) {
            return back()->with('Failed', 'Mohon maaf, ada kesalahan pada sistem kami');
        }

        $cek->delete();

        return redirect()->Route('login')->with('Success', 'Password berhasil direset.');
    }

    public function logout(Request $request)
    {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
