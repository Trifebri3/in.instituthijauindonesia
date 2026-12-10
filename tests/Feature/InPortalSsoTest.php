<?php

namespace Tests\Feature;

use App\Models\SsoToken;
use App\Models\User;
use App\Services\SmartDomainService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InPortalSsoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_smart_domain_service_verifies_official_workspace_only(): void
    {
        $service = app(SmartDomainService::class);

        $this->assertTrue($service->isVerifiedWorkspaceIdentity('tri@instituthijauindonesia.or.id', true, 'instituthijauindonesia.or.id'));
        $this->assertFalse($service->isVerifiedWorkspaceIdentity('tri@instituthijauindonesia.or.id', false, 'instituthijauindonesia.or.id'));
        $this->assertFalse($service->isVerifiedWorkspaceIdentity('nama@gmail.com', true, null));
        $this->assertFalse($service->isVerifiedWorkspaceIdentity('tri@instituthijauindonesia.or.id', true, 'evil.com'));
    }

    public function test_guest_sees_public_mode_and_cannot_launch_internal_only_app(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Public Mode');
        $response->assertSee('E-Learning IHI');
        $response->assertDontSee('KMO Internal IHI');

        $this->get('/sso/launch/elearning')->assertRedirect('https://e-learning.instituthijauindonesia.or.id');
        $this->get('/sso/launch/kmo')->assertRedirect('/login?intended=kmo');
    }

    public function test_internal_user_can_switch_modes_without_logging_out(): void
    {
        $staff = User::where('email', 'tri@instituthijauindonesia.or.id')->firstOrFail();

        $this->actingAs($staff)
            ->get('/')
            ->assertStatus(200)
            ->assertSee('Internal Mode')
            ->assertSee('KMO — Management');

        $this->actingAs($staff)
            ->post('/mode/switch', ['mode' => 'public'])
            ->assertRedirect('/');

        $this->actingAs($staff)
            ->withSession(['portal_mode' => 'public'])
            ->get('/')
            ->assertStatus(200)
            ->assertSee('Public Mode')
            ->assertDontSee('KMO — Management');
    }

    public function test_public_user_cannot_switch_to_internal_mode(): void
    {
        $publicUser = User::where('email', 'peserta@gmail.com')->firstOrFail();

        $this->actingAs($publicUser)
            ->post('/mode/switch', ['mode' => 'internal'])
            ->assertRedirect();

        $this->assertNotEquals('internal', session('portal_mode'));
    }

    public function test_sso_launch_and_one_time_token_validation_for_learningsystem_apps(): void
    {
        $staff = User::where('email', 'tri@instituthijauindonesia.or.id')->firstOrFail();

        foreach (['elearning', 'program', 'alumni', 'forum', 'care'] as $slug) {
            $resp = $this->actingAs($staff)->get("/sso/launch/{$slug}");
            $resp->assertStatus(302);

            $location = $resp->headers->get('Location');
            $this->assertStringContainsString('/sso/callback', $location);
            $this->assertStringContainsString('issuer=in', $location);

            parse_str(parse_url($location, PHP_URL_QUERY), $query);
            $token = $query['token'] ?? '';
            $this->assertSame(64, strlen($token));

            $validateResp = $this->withHeaders([
                'X-IN-API-KEY' => config('services.in_portal.api_key'),
            ])->postJson('/api/sso/validate', ['token' => $token]);

            $validateResp->assertStatus(200)
                ->assertJsonPath('status', 'success')
                ->assertJsonPath('data.user.email', 'tri@instituthijauindonesia.or.id')
                ->assertJsonPath('data.user.is_internal', true);

            // Second use of the same one-time token must fail
            $this->withHeaders([
                'X-IN-API-KEY' => config('services.in_portal.api_key'),
            ])->postJson('/api/sso/validate', ['token' => $token])
                ->assertStatus(401);
        }
    }

    public function test_google_redirect_includes_official_workspace_hd_hint(): void
    {
        $response = $this->get('/auth/google');
        $response->assertStatus(302);

        $location = $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', $location);
        $this->assertStringContainsString('hd=instituthijauindonesia.or.id', $location);
    }

    public function test_google_onetap_accepts_official_workspace_and_rejects_public_domain(): void
    {
        config(['services.google.client_id' => 'test-client-id']);

        Http::fake([
            'https://oauth2.googleapis.com/tokeninfo*' => Http::sequence()
                ->push([
                    'aud' => 'test-client-id',
                    'iss' => 'https://accounts.google.com',
                    'sub' => 'google-sub-123',
                    'email' => 'staf@instituthijauindonesia.or.id',
                    'email_verified' => 'true',
                    'hd' => 'instituthijauindonesia.or.id',
                    'name' => 'Staf Resmi IHI',
                ], 200)
                ->push([
                    'aud' => 'test-client-id',
                    'iss' => 'https://accounts.google.com',
                    'sub' => 'google-sub-999',
                    'email' => 'umum@gmail.com',
                    'email_verified' => 'true',
                    'name' => 'Pengguna Gmail',
                ], 200),
        ]);

        $this->postJson('/auth/google/onetap', ['credential' => 'fake-jwt-1'])
            ->assertStatus(200)
            ->assertJsonPath('status', 'ok');

        $this->assertAuthenticated();
        $this->post('/logout');

        $this->postJson('/auth/google/onetap', ['credential' => 'fake-jwt-2'])
            ->assertStatus(403);
    }

    public function test_dti_app_only_visible_and_accessible_for_dti_account(): void
    {
        $staff = User::where('email', 'tri@instituthijauindonesia.or.id')->firstOrFail();
        $dti = User::where('email', 'dti@instituthijauindonesia.or.id')->firstOrFail();

        $this->actingAs($staff)->get('/')->assertStatus(200)->assertDontSee('DTI Support &amp; IT Portal')->assertDontSee('Login Web Utama Public IHI')->assertDontSee('Login Web Profil Program IHI');
        $this->actingAs($staff)->get('/sso/launch/dti')->assertStatus(403);
        $this->actingAs($staff)->get('/sso/launch/website-ihi')->assertStatus(403);

        $this->actingAs($dti)->get('/')->assertStatus(200)->assertSee('DTI Support')->assertSee('Login Web Utama Public IHI')->assertSee('Login Web Profil Program IHI');
        $this->actingAs($dti)->get('/sso/launch/dti')->assertStatus(302);
        $this->actingAs($dti)->get('/sso/launch/website-ihi')->assertStatus(302);
        $this->actingAs($dti)->get('/sso/launch/profil-ihi')->assertStatus(302);

        // Super Admin di IN dapat mengatur role (misal Admin Program / internal_admin) untuk mengakses website-ihi & profil-ihi
        $admin = User::where('email', 'admin@instituthijauindonesia.or.id')->firstOrFail();
        $websiteApp = \App\Models\PortalApplication::where('slug', 'website-ihi')->firstOrFail();
        $this->actingAs($admin)->put("/admin/applications/{$websiteApp->id}", [
            'name' => $websiteApp->name,
            'category_id' => $websiteApp->category_id,
            'url' => $websiteApp->url,
            'sso_callback_url' => $websiteApp->sso_callback_url,
            'visibility' => 'internal_only',
            'sso_enabled' => 1,
            'is_active' => 1,
            'allowed_roles' => ['super_admin', 'internal_staff'],
        ])->assertRedirect();

        $this->actingAs($staff)->get('/sso/launch/website-ihi')->assertStatus(302);
    }

    public function test_admin_portal_access_control(): void
    {
        $admin = User::where('email', 'admin@instituthijauindonesia.or.id')->firstOrFail();
        $publicUser = User::where('email', 'peserta@gmail.com')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($publicUser)->get('/admin')->assertStatus(403);
    }

    public function test_seo_geo_sitemap_and_llms_endpoints(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('application/ld+json', false)
            ->assertSee('geo.region', false)
            ->assertSee('Portal Satu Pintu', false);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);

        $this->get('/llms.txt')
            ->assertStatus(200)
            ->assertSee('IN — Institut Hijau Indonesia');
    }
}
