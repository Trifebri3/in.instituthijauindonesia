<?php

namespace App\Services;

use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Support\Str;

class SmartDomainService
{
    public function officialDomain(): string
    {
        return Str::lower((string) (
            PortalSetting::getValue('internal_domain')
            ?? config('services.in_portal.internal_domain', 'instituthijauindonesia.or.id')
        ));
    }

    public function extractDomain(string $email): string
    {
        $parts = explode('@', Str::lower(trim($email)));
        return $parts[1] ?? '';
    }

    /**
     * Verifikasi apakah identitas Google merupakan akun internal tervalidasi.
     * Tidak hanya mengandalkan teks domain: memeriksa email_verified, domain resmi,
     * dan klaim hosted domain (hd) Google Workspace bila tersedia.
     */
    public function isVerifiedWorkspaceIdentity(string $email, bool $emailVerified, ?string $hostedDomain = null): bool
    {
        if (!$emailVerified) {
            return false;
        }

        $official = $this->officialDomain();
        $domain = $this->extractDomain($email);

        if ($domain !== $official) {
            return false;
        }

        if ($hostedDomain !== null && $hostedDomain !== '' && Str::lower($hostedDomain) !== $official) {
            return false;
        }

        return true;
    }

    public function resolveInitialMode(User $user): string
    {
        if ($user->canAccessInternalMode()) {
            return 'internal';
        }

        return 'public';
    }

    public function resolveActiveMode(?User $user, ?string $sessionMode): string
    {
        if (!$user || !$user->canAccessInternalMode()) {
            return 'public';
        }

        if (in_array($sessionMode, ['internal', 'public'], true)) {
            return $sessionMode;
        }

        return $this->resolveInitialMode($user);
    }

    public function shouldAutoProvisionInternal(): bool
    {
        return PortalSetting::getValue('auto_provision_internal', '1') === '1';
    }
}
