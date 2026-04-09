<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function showVerifyForm(){
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request){
        $request->validate(['otp'   => 'required|numeric']);
        $email =session('email_for_otp');

        $user = User::where('email', $email)->where('otp', $request->otp)->first();

        if (!$user || $user->otp_expires_at < now()){
            return back()->withErrors(['otp' => "Kode OTP salah atau sudah kadaluarsa"]);
        }

        //Update status user
        $user->update([
        'status' => 'verify',
        'otp' => null,
        'otp_expires_at' => null,
        'email_verified_at' => now()
        ]);

    Auth::login($user);
    session()->forget('email_for_otp');

    return redirect('/pengunjung');
    }
}
