<?php

namespace App\Http\Controllers;

use App\Models\AppLaunchLog;
use App\Models\PortalAnnouncement;
use App\Models\PortalApplication;
use App\Models\PortalCategory;
use App\Models\PortalSetting;
use App\Services\SmartDomainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    public function __construct(private SmartDomainService $domainService)
    {
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $activeMode = $this->domainService->resolveActiveMode($user, $request->session()->get('portal_mode'));
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = (string) $request->query('category', '');

        $categories = PortalCategory::forMode($activeMode)
            ->whereHas('applications', function ($q) use ($activeMode) {
                $allowedVisibility = $activeMode === 'internal'
                    ? ['internal_only', 'both']
                    : ['public_only', 'both'];
                $q->where('is_active', true)->whereIn('visibility', $allowedVisibility);
            })
            ->get();

        $appsQuery = PortalApplication::with('category')
            ->forMode($activeMode)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('tagline', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '', function ($q) use ($selectedCategory) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $selectedCategory));
            });

        $applications = $appsQuery->get()->filter(fn ($app) => $app->isAccessibleBy($user, $activeMode))->values();

        $featuredApps = $applications->where('is_featured', true)->values();

        $frequentApps = collect();
        if ($user) {
            $frequentIds = AppLaunchLog::where('user_id', $user->id)
                ->selectRaw('application_id, COUNT(*) as total')
                ->whereNotNull('application_id')
                ->groupBy('application_id')
                ->orderByDesc('total')
                ->limit(4)
                ->pluck('application_id');

            if ($frequentIds->isNotEmpty()) {
                $frequentApps = $applications->whereIn('id', $frequentIds)->values();
            }
        }
        if ($frequentApps->isEmpty()) {
            $frequentApps = $featuredApps->take(4);
        }

        $announcements = PortalAnnouncement::activeForMode($activeMode)->take(4)->get();

        return view('portal.index', [
            'user' => $user,
            'activeMode' => $activeMode,
            'canSwitchToInternal' => $user?->canAccessInternalMode() ?? false,
            'categories' => $categories,
            'applications' => $applications,
            'featuredApps' => $featuredApps,
            'frequentApps' => $frequentApps,
            'announcements' => $announcements,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'portalName' => PortalSetting::getValue('portal_name', 'IN — Institut Hijau Indonesia'),
            'portalTagline' => PortalSetting::getValue('portal_tagline', 'One Institution. One Digital Gateway.'),
        ]);
    }
}
