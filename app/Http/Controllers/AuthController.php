<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use function Symfony\Component\Clock\now;

class AuthController extends Controller
{
    public function login(Request $request) {
        $request->validate([
            'email'     => 'required|email|max:50',
            'password'  => 'required|string|max:50',
        ],[
            'email.required'   => 'Email wajib di isi',
            'email.max'        => 'Format email maksimal 50 karakter',
            'password.required'=> 'Password tidak boleh kosong',
            'password.max'     => 'Password Maximal 50 Karakter',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)){
            $user = Auth::user();
            if (Auth::user()->role == 'pengunjung'){
                return redirect('/home');
            } elseif($user->role == 'superadmin'){
                return redirect('/home');
            } else{
                return redirect('/pengunjung');
            }
        }
        
        return back()->with('failed', 'Email atau password anda salah');
    }

    public function register(Request $request) {
        $request->validate([
            'name'              => 'required|max:50',
            'email'             => 'required|max:50|unique:users,email',
            'password'          => 'required|max:50|min:6',
            'confirm_password'  => 'required|max:50|min:6|same:password',
        ],[
            'name.required'     => 'nama wajib di isi',
            'name.max'          => 'nama maximal 50 karakter',
            'email.required'    => 'Email tidak boleh kosong',
            'email.max'         => 'Email maximal 50 karakter',
            'email.unique'      => 'Email ini sudah terdaftar!',
            'password.required' => 'password tidak boleh kosong',
            'password.min'      => 'password minimal 6 karakter',
            'password.max'      => 'maximal password 50 karakter',
            'confirm_password.required' =>'Konfirmasi password anda tidak boleh kosong',
            'confirm_password.max'      => 'Maximal password 50 karakter',
            'confirm_password.min'      => 'Minimal password 6 karakter',
            'confirm_password.same'     => 'Konfirmasi password tidak cocok.',
        ]);

        $otp = rand(100000, 999999);

       try {
         $user = User::create([
            'name'           =>$request->name,
            'email'          =>$request->email,
            'password'       =>Hash::make($request->password),
            'status'         =>'unverified',
            'otp'            =>$otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10), //Otp berlaku 10 menit
        ]);
        // 3. Kirim Otp ke Email untuk proses verifikasi
        Mail::to($user->email)->send(new \App\Mail\SendOtpMail($otp));
        //simpan data ke database
        DB::commit();
        // 4. Simpan email di session untuk proses verifikasi nanti
        session(['email_for_otp' => $user->email]);
        return redirect('/verify-otp')->with('success', 'Silahkan cek email untuk kode OTP.');
       } catch (\Exception $e) {
        // Jika terjadi error (misal email gagal kirim), ini akan membatalkan simpan user
        DB::rollBack(); 

        // Catat error di log untuk proses pengembangan
        Log::error('Registrasi gagal:' . $e->getMessage());
        return back()->with('error', 'Terjadi kesalahan sistem, Silahkan coba lagi nanti.');
       }
    }

    //fungsi untuk menampilkan halaman form otp
    public function showVerifyForm(){
        if (!session('email_for_otp')){
            return redirect('/register');
        }
        return view('Auth.verify-otp');
    }

    //fungsi untuk memproses validasi OTP
    public function verifyOtp(Request $request){
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $email = session('email_for_otp');

        //Untuk mencari user berdasarkan email dan OTP yang masih berlaku (belum expired)
        $user = User::where('email', $email)
                    ->where('otp', $request->otp)
                    ->where('otp_expires_at', '>', now())
                    ->first();
        if(!$user){
            return back()->with('error', 'Kode OTP salah atau sudah kadaluwarsa');
        }
        //Hapus session email karena sudah tidak dibutuhkan
        session()->forget('email_for_otp');

        return redirect('/login')->with('succes', 'Akun anda berhasil diverifikasi! Silahkan Login');
    }

    public function logout() {
      Auth::logout(Auth::user());
      return redirect('/login');
    }
}
