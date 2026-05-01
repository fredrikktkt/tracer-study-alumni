<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    // STEP 1: Form email
    public function showEmailForm() {
        return view('auth.register-email');
    }

    public function submitEmail(Request $request) {
        $request->validate([
            'email' => ['required', 'email', 'regex:/^[a-zA-Z0-9._%+-]+@unima\.ac\.id$/', 'unique:users,email'],
        ], [
            'email.regex' => 'Email harus menggunakan domain @unima.ac.id',
            'email.unique' => 'Email sudah terdaftar, silakan login.',
        ]);

        // Hapus kode lama sebelum buat yang baru
        VerificationCode::where('email', $request->email)->delete();

        // Generate kode 6 digit
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        VerificationCode::create([
            'email' => $request->email,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::to($request->email)->send(new VerificationCodeMail($code));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Coba lagi.']);
        }

        session(['register_email' => $request->email]);
        return redirect()->route('register.verify');
    }

    // STEP 2: Form kode verifikasi
    public function showVerifyForm() {
        if (!session('register_email')) return redirect()->route('register.email');
        return view('auth.register-verify', ['email' => session('register_email')]);
    }

    public function submitVerify(Request $request) {
    $request->validate(['code' => 'required|digits:6']);
    
    $email = session('register_email') ?? $request->email;

    // DEBUG sementara - hapus setelah selesai
    Log::info('submitVerify debug', [
        'session_email' => session('register_email'),
        'request_email' => $request->email,
        'code'          => $request->code,
        'email_used'    => $email,
    ]);

    $verification = VerificationCode::where('email', $email)
        ->where('code', $request->code)
        ->where('used', false)
        ->where('expires_at', '>', now())
        ->latest()
        ->first();

    if (!$verification) {
        return back()->withErrors(['code' => 'Kode salah atau sudah kadaluarsa.']);
    }

    $verification->update(['used' => true]);
    session(['email_verified' => true]);
    return redirect()->route('register.password');
}

    // STEP 3: Form password
    public function showPasswordForm() {
        if (!session('email_verified')) return redirect()->route('register.email');
        return view('auth.register-password');
    }

    public function submitPassword(Request $request) {
        $request->validate([
            'password' => [
                'required', 'confirmed', 'min:8',
                'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[@$!%*#?&]/'
            ],
        ], [
            'password.regex' => 'Password harus mengandung huruf besar, kecil, angka, dan simbol (@$!%*#?&).',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Tolak password yang terlalu umum
        $commonPasswords = ['Password1!', 'Admin123!', 'Unima123!', 'Password123!', 'Qwerty123!'];
        if (in_array($request->password, $commonPasswords)) {
            return back()->withErrors(['password' => 'Password terlalu umum, gunakan password yang lebih unik.']);
        }

        $user = User::create([
            'email' => session('register_email'),
            'password' => Hash::make($request->password),
            'is_verified' => true,
        ]);

        Auth::login($user);
        session()->forget(['email_verified']);

        return redirect()->route('register.profile');
    }

    // STEP 4: Isi data alumni
    public function showProfileForm() {
        if (!Auth::check()) return redirect()->route('register.email');
        return view('auth.register-profile');
    }

    public function submitProfile(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:alumni,nim',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'foto_profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=100,min_height=100',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_profile')) {
            $fotoPath = $request->file('foto_profile')->store('foto_profile', 'public');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->alumni()->create([
            'nama_lengkap' => $request->nama_lengkap,
            'nim' => $request->nim,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'foto_profile' => $fotoPath,
        ]);

        $user->update(['profile_completed' => true]);
        session()->forget('register_email');

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil!');
    }
}