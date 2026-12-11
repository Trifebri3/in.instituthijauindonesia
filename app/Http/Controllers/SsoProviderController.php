<?php

namespace App\Http\Controllers;

use App\Models\AppLaunchLog;
use App\Models\PortalApplication;
use App\Models\PortalSetting;
use App\Models\SsoToken;
use App\Services\SmartDomainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SsoProviderController extends Controller
{
    public function __construct(private SmartDomainService $domainService)
    {
    }

    /**
     * Launch aplikasi berdasarkan slug. Jika SSO aktif, terbitkan one-time token dan redirect.
     */
    public function launch(Request $request, string $slug)
    {
        $app = PortalApplication::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $user = Auth::user();
        $mode = $this->domainService->resolveActiveMode($user, $request->session()->get('portal_mode'));

        if ($app->slug === 'dti' && (!$user || strtolower($user->email) !== 'dti@instituthijauindonesia.or.id')) {
            if (!$user) {
                return redirect()->route('login', ['intended' => $slug]);
            }
            abort(403, 'Akses aplikasi ini hanya untuk akun dti@instituthijauindonesia.or.id.');
        }

        if ($app->visibility === 'internal_only' && (!$user || !$user->canAccessInternalMode())) {
            if (!$user) {
                return redirect()->route('login', ['intended' => $slug])
                    ->with('error', 'Aplikasi internal memerlukan login akun @instituthijauindonesia.or.id.');
            }
            abort(403, 'Aplikasi ini hanya tersedia untuk civitas internal Institut Hijau Indonesia.');
        }

        if (!$app->isAccessibleBy($user, $mode)) {
            if (!$user) {
                return redirect()->route('login', ['intended' => $slug]);
            }
            abort(403, 'Role akun Anda belum memiliki izin untuk mengakses aplikasi ini.');
        }

        if ($app->sso_enabled && $app->sso_callback_url && $user) {
            if ($user->is_blocked) {
                abort(403, 'Akun Anda sedang ditangguhkan.');
            }

            $token = $this->issueToken($user->id, $app->slug, $mode, $request->ip());

            AppLaunchLog::create([
                'user_id' => $user->id,
                'application_id' => $app->id,
                'app_slug' => $app->slug,
                'portal_mode' => $mode,
                'via_sso' => true,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $separator = str_contains($app->sso_callback_url, '?') ? '&' : '?';

            return redirect()->away(
                $app->sso_callback_url . $separator . http_build_query([
                    'token' => $token,
                    'issuer' => 'in',
                ])
            );
        }

        AppLaunchLog::create([
            'user_id' => $user?->id,
            'application_id' => $app->id,
            'app_slug' => $app->slug,
            'portal_mode' => $mode,
            'via_sso' => false,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->away($app->url);
    }

    /**
     * Generic SSO authorize endpoint: GET /sso/authorize?redirect=...
     */
    public function authorizeRedirect(Request $request)
    {
        $user = Auth::user();
        $redirectUrl = trim((string) $request->query('redirect', ''));

        if (!$user) {
            return redirect()->route('login', ['redirect' => $redirectUrl]);
        }

        if ($user->is_blocked) {
            abort(403, 'Akun Anda sedang ditangguhkan.');
        }

        $parsed = parse_url($redirectUrl);
        $host = Str::lower((string) ($parsed['host'] ?? ''));

        $allowedHosts = [
            'e-learning.instituthijauindonesia.or.id',
            'program.instituthijauindonesia.or.id',
            'alumni.instituthijauindonesia.or.id',
            'forum.instituthijauindonesia.or.id',
            'care.instituthijauindonesia.or.id',
            'kmo.instituthijauindonesia.or.id',
            'meet.instituhijauindonesia.or.id',
            'meet.instituthijauindonesia.or.id',
            'shortlink.instituthijauindonesia.or.id',
            'ihi.my.id',
            'shortlin.instituthijauindonesia.or.id',
            'dti.instituthijauindonesia.or.id',
            'localhost',
            '127.0.0.1',
        ];

        if ($redirectUrl === '' || !in_array($host, $allowedHosts, true)) {
            $redirectUrl = 'https://e-learning.instituthijauindonesia.or.id/sso/callback';
        }

        $mode = $this->domainService->resolveActiveMode($user, $request->session()->get('portal_mode'));
        $token = $this->issueToken($user->id, $host, $mode, $request->ip());
        $separator = str_contains($redirectUrl, '?') ? '&' : '?';

        return redirect()->away(
            $redirectUrl . $separator . http_build_query([
                'token' => $token,
                'issuer' => 'in',
            ])
        );
    }

    /**
     * Server-to-server token validation endpoint: POST /api/sso/validate
     * Kompatibel dengan seluruh aplikasi LEARNINGSYSTEM (e-learning, program, alumni, forum, care).
     */
    public function validateToken(Request $request)
    {
        $expectedKey = (string) config('services.in_portal.api_key', '');
        $providedKey = (string) ($request->header('X-IN-API-KEY') ?: $request->header('X-LMS-API-KEY') ?: '');

        if ($expectedKey !== '' && $providedKey !== '' && !hash_equals($expectedKey, $providedKey)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized SSO client key.',
            ], 403);
        }

        $validated = $request->validate([
            'token' => ['required', 'string', 'size:64'],
        ]);

        $ssoRecord = DB::transaction(function () use ($validated) {
            $record = SsoToken::where('token', $validated['token'])
                ->whereNull('used_at')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (!$record) {
                return null;
            }

            $record->update(['used_at' => now()]);
            return $record;
        });

        if (!$ssoRecord || !$ssoRecord->user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token SSO tidak valid atau sudah kedaluwarsa.',
            ], 401);
        }

        $user = $ssoRecord->user;
        if ($user->is_blocked) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun pengguna sedang ditangguhkan.',
            ], 403);
        }

        $mappedRole = match ($user->role) {
            'super_admin' => 'super_admin',
            'internal_admin' => 'admin_program',
            'internal_staff' => $user->is_internal ? 'internal_staff' : 'student',
            default => 'student',
        };

        $sessionToken = 'in_sso_' . hash('sha256', $user->id . '|' . $ssoRecord->token . '|' . config('app.key'));

        $userPayload = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar_url,
            'avatar_url' => $user->avatar_url,
            'role' => $mappedRole,
            'portal_role' => $user->role,
            'managed_program_id' => $user->managed_program_id,
            'managed_program_name' => $user->managed_program_name,
            'roles' => [$user->portal_role_label],
            'domain' => $user->domain,
            'is_internal' => $user->is_internal,
            'is_provisioned' => $user->is_provisioned,
            'email_verified' => $user->email_verified_at !== null,
            'portal_mode' => $ssoRecord->portal_mode,
            'is_profile_complete' => true,
            'managed_program_ids' => [],
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Login SSO IN Portal berhasil.',
            'issuer' => 'in.instituthijauindonesia.or.id',
            'data' => [
                'token' => $sessionToken,
                'user' => $userPayload,
                'programs' => [],
                'sso_issuer' => 'in',
            ],
            'user' => $userPayload,
        ]);
    }

    private function issueToken(int $userId, ?string $appSlug, string $mode, ?string $ip): string
    {
        $ttl = (int) (PortalSetting::getValue('sso_token_ttl_minutes', '5') ?? 5);
        $token = bin2hex(random_bytes(32));

        SsoToken::create([
            'user_id' => $userId,
            'app_slug' => $appSlug,
            'token' => $token,
            'portal_mode' => $mode,
            'expires_at' => now()->addMinutes(max(1, $ttl)),
            'ip_address' => $ip,
        ]);

        return $token;
    }
}
