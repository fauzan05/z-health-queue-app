<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tenant_name' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Generate slug untuk tenant
            $slug = Str::slug($request->tenant_name);
            $originalSlug = $slug;
            $counter = 1;
            
            while (Tenant::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // 1. Buat Tenant baru
            $tenant = Tenant::create([
                'name' => $request->tenant_name,
                'slug' => $slug,
                'timezone' => 'Asia/Jakarta',
                'is_active' => true,
            ]);

            // 2. Buat Role Admin untuk tenant ini
            $adminRole = Role::create([
                'id_tenant' => $tenant->id_tenant,
                'name' => 'Admin',
                'slug' => 'admin',
            ]);

            // 3. Generate kode verifikasi 6 digit
            $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // 4. Buat User sebagai Admin tenant
            $user = User::create([
                'id_tenant' => $tenant->id_tenant,
                'id_role' => $adminRole->id_role,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'verification_code' => $verificationCode,
                'verification_code_sent_at' => now(),
            ]);
                        
            // 5. Kirim email kode verifikasi
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $user->name));

            DB::commit();

            // Redirect ke halaman verifikasi dengan email
            return redirect()->route('verification.code.show')->with([
                'email' => $user->email,
                'message' => 'Kode verifikasi telah dikirim ke email Anda.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log error untuk debugging
            Log::error('Registration Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());
            
            return back()->withErrors(['error' => 'Terjadi kesalahan saat registrasi, silakan coba lagi.'])->withInput();
        }
    }

    /**
     * Display the verification form.
     */
    public function showVerification(): Response
    {
        return Inertia::render('Auth/VerifyEmail', [
            'email' => session('email'),
        ]);
    }

    /**
     * Handle verification code submission.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ]);

        $user = User::where('email', $request->email)
            ->where('verification_code', $request->code)
            ->first();

        if (!$user) {
            return back()->withErrors(['code' => 'Kode verifikasi tidak valid.']);
        }

        // Cek apakah kode sudah kadaluarsa (10 menit)
        if ($user->verification_code_sent_at->addMinutes(10)->isPast()) {
            return back()->withErrors(['code' => 'Kode verifikasi telah kadaluarsa.']);
        }

        // Update user sebagai terverifikasi
        $user->update([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_sent_at' => null,
        ]);

        return redirect()->route('login')->with('status', 'Email berhasil diverifikasi. Silakan login.');
    }

    /**
     * Resend verification code.
     */
    public function resendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)
            ->whereNull('email_verified_at')
            ->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan atau sudah terverifikasi.']);
        }

        // Generate kode baru
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'verification_code' => $verificationCode,
            'verification_code_sent_at' => now(),
        ]);

        // Kirim ulang email
        Mail::to($user->email)->send(new VerificationCodeMail($verificationCode, $user->name));

        return back()->with('message', 'Kode verifikasi baru telah dikirim ke email Anda.');
    }
}
