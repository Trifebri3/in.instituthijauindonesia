<?php

namespace App\Http\Controllers;

use App\Models\AppLaunchLog;
use App\Models\PortalAnnouncement;
use App\Models\PortalApplication;
use App\Models\PortalCategory;
use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AdminPortalController extends Controller
{
    public function index()
    {
        $profilPrograms = $this->fetchProfilPrograms();

        return view('admin.index', [
            'users' => User::orderByDesc('is_internal')->orderBy('name')->get(),
            'profilPrograms' => $profilPrograms,
            'applications' => PortalApplication::with('category')->orderBy('sort_order')->get(),
            'categories' => PortalCategory::orderBy('sort_order')->get(),
            'announcements' => PortalAnnouncement::latest()->get(),
            'settings' => PortalSetting::pluck('value', 'key'),
            'stats' => [
                'total_users' => User::count(),
                'internal_users' => User::where('is_internal', true)->count(),
                'public_users' => User::where('is_internal', false)->count(),
                'total_apps' => PortalApplication::where('is_active', true)->count(),
                'sso_apps' => PortalApplication::where('sso_enabled', true)->where('is_active', true)->count(),
                'total_launches' => AppLaunchLog::count(),
                'sso_launches' => AppLaunchLog::where('via_sso', true)->count(),
            ],
            'topApps' => AppLaunchLog::selectRaw('app_slug, COUNT(*) as launches')
                ->groupBy('app_slug')
                ->orderByDesc('launches')
                ->limit(8)
                ->get(),
            'recentLogs' => AppLaunchLog::with('user')->latest('created_at')->limit(15)->get(),
        ]);
    }

    public function storeApplication(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:80', 'unique:portal_applications,slug'],
            'category_id' => ['nullable', 'exists:portal_categories,id'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'url' => ['required', 'url'],
            'sso_callback_url' => ['nullable', 'url'],
            'visibility' => ['required', 'in:internal_only,public_only,both'],
            'color' => ['nullable', 'string', 'max:20'],
            'badge' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['sso_enabled'] = $request->boolean('sso_enabled');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 50;

        PortalApplication::create($data);

        return back()->with('success', 'Aplikasi berhasil ditambahkan ke Application Registry.');
    }

    public function updateApplication(Request $request, PortalApplication $application)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['nullable', 'exists:portal_categories,id'],
            'url' => ['required', 'url'],
            'sso_callback_url' => ['nullable', 'url'],
            'visibility' => ['required', 'in:internal_only,public_only,both'],
            'sort_order' => ['nullable', 'integer'],
            'allowed_roles' => ['nullable', 'array'],
            'allowed_roles.*' => ['in:super_admin,internal_admin,internal_staff,public_user'],
        ]);

        $data['sso_enabled'] = $request->boolean('sso_enabled');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['allowed_roles'] = $request->input('allowed_roles', []);

        $application->update($data);

        return back()->with('success', "Konfigurasi {$application->name} diperbarui.");
    }

    public function destroyApplication(PortalApplication $application)
    {
        $application->delete();
        return back()->with('success', 'Aplikasi dihapus dari registry.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'mode' => ['required', 'in:internal,public,both'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 20;
        $data['is_active'] = true;

        PortalCategory::updateOrCreate(['slug' => $data['slug']], $data);

        return back()->with('success', 'Kategori berhasil disimpan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:super_admin,internal_admin,internal_staff,public_user'],
            'managed_program_id' => ['nullable', 'integer', 'min:1'],
            'managed_program_name' => ['nullable', 'string', 'max:150'],
        ]);

        $programId = $data['managed_program_id'] ?? null;
        $programName = $data['managed_program_name'] ?? null;
        if ($programId && !$programName) {
            $found = collect($this->fetchProfilPrograms())->firstWhere('id', (int) $programId);
            $programName = $found['name'] ?? ('Program #' . $programId);
        } elseif (!$programId) {
            $programName = null;
        }

        $user->update([
            'role' => $data['role'],
            'managed_program_id' => $programId,
            'managed_program_name' => $programName,
            'is_internal' => $request->boolean('is_internal'),
            'is_provisioned' => $request->boolean('is_provisioned'),
            'is_blocked' => $request->boolean('is_blocked'),
        ]);

        return back()->with('success', "Hak akses {$user->name} diperbarui.");
    }

    private function fetchProfilPrograms(): array
    {
        try {
            $resp = Http::when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
                ->timeout(3)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-IN-API-KEY' => (string) config('services.in_portal.api_key', ''),
                ])
                ->get('https://profil.instituthijauindonesia.or.id/api/programs-list');

            if ($resp->successful()) {
                return $resp->json('programs') ?? [];
            }
        } catch (\Throwable) {
            // Abaikan jika server profil belum terhubung
        }

        return [];
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
            'type' => ['required', 'in:info,warning,success,urgent'],
            'visibility' => ['required', 'in:internal,public,both'],
        ]);

        $data['is_active'] = true;
        $data['created_by'] = Auth::id();

        PortalAnnouncement::create($data);

        return back()->with('success', 'Pengumuman portal dipublikasikan.');
    }

    public function toggleAnnouncement(PortalAnnouncement $announcement)
    {
        $announcement->update(['is_active' => !$announcement->is_active]);
        return back()->with('success', 'Status pengumuman diperbarui.');
    }

    public function updateSettings(Request $request)
    {
        $keys = [
            'portal_name' => 'general',
            'portal_tagline' => 'general',
            'internal_domain' => 'sso',
            'sso_token_ttl_minutes' => 'sso',
        ];

        foreach ($keys as $key => $group) {
            if ($request->has($key)) {
                PortalSetting::setValue($key, (string) $request->input($key), $group);
            }
        }

        PortalSetting::setValue('auto_provision_internal', $request->boolean('auto_provision_internal') ? '1' : '0', 'sso');
        PortalSetting::setValue('allow_public_guest', $request->boolean('allow_public_guest') ? '1' : '0', 'public');

        return back()->with('success', 'Pengaturan Portal & SSO berhasil disimpan.');
    }
}
