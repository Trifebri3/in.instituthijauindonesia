<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SmartDomainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PortalAuthController extends Controller
{
    public function __construct(private SmartDomainService $domainService)
    {
    }

    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('portal.home');
        }

        return view('auth.login', [
            'intended' => (string) $request->query('intended', ''),
            'redirectUrl' => (string) $request->query('redirect', ''),
        ]);
    }

    public function loginLocal(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        $user = Auth::user();
        if ($user->is_blocked) {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda sedang ditangguhkan oleh administrator.']);
        }

        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();
        $request->session()->put('portal_mode', $this->domainService->resolveInitialMode($user));

        return $this->redirectAfterLogin($request);
    }

    public function redirectToGoogle(Request $request)
    {
        $clientId = (string) config('services.google.client_id');
        $redirectUri = (string) config('services.google.redirect');

        if ($clientId === '') {
            return redirect()->route('login')->with('error', 'Konfigurasi Google OAuth belum lengkap.');
        }

        $state = Crypt::encryptString(json_encode([
            'nonce' => Str::random(24),
            'intended' => (string) $request->query('intended', ''),
            'redirect' => (string) $request->query('redirect', ''),
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]));

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online',
            'prompt' => 'select_account',
            'hd' => $this->domainService->officialDomain(),
            'state' => $state,
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('login')->with('error', 'Login Google dibatalkan.');
        }

        $stateData = [];
        $rawState = (string) $request->query('state', '');
        if ($rawState !== '') {
            try {
                $decoded = json_decode(Crypt::decryptString($rawState), true);
                if (!is_array($decoded) || ($decoded['expires_at'] ?? 0) < now()->timestamp) {
                    return redirect()->route('login')->with('error', 'Sesi login Google kedaluwarsa. Silakan ulangi.');
                }
                $stateData = $decoded;
            } catch (\Throwable $e) {
                return redirect()->route('login')->with('error', 'State OAuth tidak valid.');
            }
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->with('error', 'Kode otorisasi Google tidak ditemukan.');
        }

        try {
            $tokenResponse = Http::when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                ->asForm()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'redirect_uri' => config('services.google.redirect'),
                    'grant_type' => 'authorization_code',
                ]);

            if (!$tokenResponse->successful() || empty($tokenResponse->json('access_token'))) {
                Log::warning('Google token exchange failed', ['body' => $tokenResponse->body()]);
                return redirect()->route('login')->with('error', 'Gagal memverifikasi token Google.');
            }

            $userInfoResponse = Http::when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                ->withToken($tokenResponse->json('access_token'))
                ->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if (!$userInfoResponse->successful()) {
                return redirect()->route('login')->with('error', 'Gagal mengambil profil akun Google.');
            }

            $info = $userInfoResponse->json();
            $email = Str::lower(trim((string) ($info['email'] ?? '')));
            $emailVerified = (bool) ($info['email_verified'] ?? false);
            $googleId = (string) ($info['sub'] ?? '');
            $name = Str::limit(trim((string) ($info['name'] ?? $email)), 250, '');
            $avatar = $info['picture'] ?? null;
            $hostedDomain = $info['hd'] ?? null;

            if ($email === '' || !$emailVerified) {
                return redirect()->route('login')->with('error', 'Email Google harus terverifikasi untuk masuk ke IN Portal.');
            }

            $domain = $this->domainService->extractDomain($email);
            $isVerifiedInternal = $this->domainService->isVerifiedWorkspaceIdentity($email, $emailVerified, $hostedDomain);

            if (!$isVerifiedInternal) {
                $officialDomain = $this->domainService->officialDomain();
                return redirect()->route('portal.home')->with(
                    'error',
                    "Login Google IN Portal khusus untuk akun resmi @{$officialDomain}. Untuk peserta atau pengguna umum, silakan login melalui Portal Program (program.instituthijauindonesia.or.id)."
                );
            }

            $officialAdmins = ['dti@instituthijauindonesia.or.id', 'admin@instituthijauindonesia.or.id'];
            $isOfficialAdmin = in_array($email, $officialAdmins, true);

            $user = User::where('google_id', $googleId)
                ->orWhereRaw('LOWER(email) = ?', [$email])
                ->first();

            if ($user) {
                if ($user->is_blocked) {
                    return redirect()->route('login')->with('error', 'Akun Anda ditangguhkan oleh administrator.');
                }

                $user->update([
                    'google_id' => $user->google_id ?: $googleId,
                    'avatar_url' => $avatar ?: $user->avatar_url,
                    'domain' => $domain,
                    'is_internal' => $isVerifiedInternal,
                    'is_provisioned' => $isVerifiedInternal
                        ? ($user->is_provisioned || $this->domainService->shouldAutoProvisionInternal())
                        : false,
                    'role' => $isOfficialAdmin
                        ? 'super_admin'
                        : ($isVerifiedInternal && $user->role === 'public_user' ? 'internal_staff' : $user->role),
                    'email_verified_at' => $user->email_verified_at ?: now(),
                    'last_login_at' => now(),
                ]);
            } else {
                $autoProvision = $isVerifiedInternal && $this->domainService->shouldAutoProvisionInternal();
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(40)),
                    'google_id' => $googleId,
                    'avatar_url' => $avatar,
                    'domain' => $domain,
                    'is_internal' => $isVerifiedInternal,
                    'is_provisioned' => $autoProvision,
                    'is_blocked' => false,
                    'role' => $isOfficialAdmin ? 'super_admin' : ($autoProvision ? 'internal_staff' : 'public_user'),
                    'preferred_mode' => $autoProvision ? 'internal' : 'public',
                    'email_verified_at' => now(),
                    'last_login_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();
            $request->session()->put('portal_mode', $this->domainService->resolveInitialMode($user));

            $intended = (string) ($stateData['intended'] ?? '');
            $redirect = (string) ($stateData['redirect'] ?? '');

            if ($intended !== '') {
                return redirect()->route('sso.launch', ['slug' => $intended]);
            }
            if ($redirect !== '') {
                return redirect()->route('sso.authorize', ['redirect' => $redirect]);
            }

            // Pengguna umum (non-@instituthijauindonesia.or.id) diarahkan ke endpoint utama program.instituthijauindonesia.or.id
            if (!$user->canAccessInternalMode()) {
                return redirect()->route('sso.launch', ['slug' => 'program']);
            }

            return redirect()->route('portal.home');
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat autentikasi Google.');
        }
    }

    /**
     * Google One Tap (1-Click Sign-In) menggunakan Google ID Token (JWT).
     */
    public function handleGoogleOneTap(Request $request)
    {
        $credential = trim((string) $request->input('credential', ''));
        if ($credential === '') {
            return response()->json(['status' => 'error', 'message' => 'Kredensial Google tidak ditemukan.'], 422);
        }

        try {
            $resp = Http::when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                ->timeout(10)
                ->get('https://oauth2.googleapis.com/tokeninfo', [
                    'id_token' => $credential,
                ]);

            if (!$resp->successful()) {
                return response()->json(['status' => 'error', 'message' => 'Token Google One Tap tidak valid.'], 401);
            }

            $info = $resp->json();
            $expectedClientId = (string) config('services.google.client_id');
            $aud = (string) ($info['aud'] ?? '');
            $iss = (string) ($info['iss'] ?? '');
            $email = Str::lower(trim((string) ($info['email'] ?? '')));
            $emailVerified = filter_var($info['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $hostedDomain = $info['hd'] ?? null;

            if ($expectedClientId === '' || !hash_equals($expectedClientId, $aud)) {
                return response()->json(['status' => 'error', 'message' => 'Client ID Google tidak sesuai.'], 403);
            }

            if (!in_array($iss, ['https://accounts.google.com', 'accounts.google.com'], true)) {
                return response()->json(['status' => 'error', 'message' => 'Issuer token Google tidak valid.'], 403);
            }

            if (!$this->domainService->isVerifiedWorkspaceIdentity($email, $emailVerified, $hostedDomain)) {
                $officialDomain = $this->domainService->officialDomain();
                return response()->json([
                    'status' => 'error',
                    'message' => "Login Google IN Portal khusus untuk akun resmi @{$officialDomain}. Untuk umum, silakan login melalui program.instituthijauindonesia.or.id.",
                ], 403);
            }

            $googleId = (string) ($info['sub'] ?? '');
            $name = Str::limit(trim((string) ($info['name'] ?? $email)), 250, '');
            $avatar = $info['picture'] ?? null;

            $user = User::where('google_id', $googleId)
                ->orWhereRaw('LOWER(email) = ?', [$email])
                ->first();

            if ($user) {
                if ($user->is_blocked) {
                    return response()->json(['status' => 'error', 'message' => 'Akun Anda ditangguhkan oleh administrator.'], 403);
                }

                $user->update([
                    'google_id' => $user->google_id ?: $googleId,
                    'avatar_url' => $avatar ?: $user->avatar_url,
                    'domain' => $this->domainService->extractDomain($email),
                    'is_internal' => true,
                    'is_provisioned' => $user->is_provisioned || $this->domainService->shouldAutoProvisionInternal(),
                    'role' => $user->role === 'public_user' ? 'internal_staff' : $user->role,
                    'email_verified_at' => $user->email_verified_at ?: now(),
                    'last_login_at' => now(),
                ]);
            } else {
                $autoProvision = $this->domainService->shouldAutoProvisionInternal();
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(40)),
                    'google_id' => $googleId,
                    'avatar_url' => $avatar,
                    'domain' => $this->domainService->extractDomain($email),
                    'is_internal' => true,
                    'is_provisioned' => $autoProvision,
                    'is_blocked' => false,
                    'role' => $autoProvision ? 'internal_staff' : 'public_user',
                    'preferred_mode' => $autoProvision ? 'internal' : 'public',
                    'email_verified_at' => now(),
                    'last_login_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();
            $request->session()->put('portal_mode', $this->domainService->resolveInitialMode($user));

            return response()->json([
                'status' => 'ok',
                'redirect' => route('portal.home'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Google One Tap error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Gagal memproses Google One Tap.'], 500);
        }
    }

    /**
     * Switch Mode (Internal <-> Public) tanpa logout.
     */
    public function switchMode(Request $request)
    {
        $targetMode = $request->input('mode');
        $user = Auth::user();

        if (!in_array($targetMode, ['internal', 'public'], true)) {
            return back()->with('error', 'Mode tampilan tidak valid.');
        }

        if ($targetMode === 'internal' && (!$user || !$user->canAccessInternalMode())) {
            return back()->with('error', 'Mode Internal hanya tersedia untuk akun resmi @instituthijauindonesia.or.id yang terverifikasi.');
        }

        $request->session()->put('portal_mode', $targetMode);

        return redirect()->route('portal.home')->with(
            'success',
            $targetMode === 'internal' ? 'Beralih ke Internal Mode.' : 'Beralih ke Public Mode.'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.home');
    }

    private function redirectAfterLogin(Request $request)
    {
        $intended = (string) $request->input('intended', '');
        $redirect = (string) $request->input('redirect', '');

        if ($intended !== '') {
            return redirect()->route('sso.launch', ['slug' => $intended]);
        }
        if ($redirect !== '') {
            return redirect()->route('sso.authorize', ['redirect' => $redirect]);
        }

        return redirect()->route('portal.home');
    }
}
