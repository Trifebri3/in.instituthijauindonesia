<?php

namespace Database\Seeders;

use App\Models\PortalAnnouncement;
use App\Models\PortalApplication;
use App\Models\PortalCategory;
use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@instituthijauindonesia.or.id'],
            [
                'name' => 'Super Admin IHI',
                'password' => Hash::make('IHIAdmin2026!'),
                'domain' => 'instituthijauindonesia.or.id',
                'is_internal' => true,
                'is_provisioned' => true,
                'is_blocked' => false,
                'role' => 'super_admin',
                'preferred_mode' => 'internal',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dti@instituthijauindonesia.or.id'],
            [
                'name' => 'Digital Technology & Innovation',
                'password' => Hash::make('IHIDti2026!'),
                'domain' => 'instituthijauindonesia.or.id',
                'is_internal' => true,
                'is_provisioned' => true,
                'is_blocked' => false,
                'role' => 'super_admin',
                'preferred_mode' => 'internal',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'tri@instituthijauindonesia.or.id'],
            [
                'name' => 'Tri Febriansah',
                'password' => Hash::make('IHIStaff2026!'),
                'domain' => 'instituthijauindonesia.or.id',
                'is_internal' => true,
                'is_provisioned' => true,
                'is_blocked' => false,
                'role' => 'internal_staff',
                'preferred_mode' => 'internal',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peserta@gmail.com'],
            [
                'name' => 'Peserta Publik IHI',
                'password' => Hash::make('IHIPublic2026!'),
                'domain' => 'gmail.com',
                'is_internal' => false,
                'is_provisioned' => false,
                'is_blocked' => false,
                'role' => 'public_user',
                'preferred_mode' => 'public',
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            // Shared & Public categories
            ['name' => 'Learning & Education', 'slug' => 'learning-education', 'description' => 'Akses E-Learning dan materi pembelajaran.', 'icon' => 'book-open', 'mode' => 'both', 'sort_order' => 1],
            ['name' => 'Programs & Registration', 'slug' => 'programs-registration', 'description' => 'Informasi program dan pendaftaran peserta IHI.', 'icon' => 'clipboard-document-check', 'mode' => 'both', 'sort_order' => 2],
            ['name' => 'Digital Community', 'slug' => 'digital-community', 'description' => 'Green Forum dan jejaring alumni.', 'icon' => 'user-group', 'mode' => 'both', 'sort_order' => 3],
            ['name' => 'Institutional Services', 'slug' => 'institutional-services', 'description' => 'Layanan CARE dan dukungan institusi.', 'icon' => 'shield-check', 'mode' => 'both', 'sort_order' => 4],
            ['name' => 'Contact & Help Center', 'slug' => 'contact-help-center', 'description' => 'Pusat bantuan dan layanan WhatsApp resmi.', 'icon' => 'chat-bubble-left-right', 'mode' => 'public', 'sort_order' => 5],

            // Internal-only categories
            ['name' => 'Digital Workspace', 'slug' => 'digital-workspace', 'description' => 'Kolaborasi dan Meeting internal.', 'icon' => 'squares-2x2', 'mode' => 'internal', 'sort_order' => 6],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Shortlink, DTI, dan Inovasi Digital.', 'icon' => 'cpu-chip', 'mode' => 'internal', 'sort_order' => 7],
            ['name' => 'Management', 'slug' => 'management', 'description' => 'Monitoring, KMO, dan Dashboard Institusi.', 'icon' => 'chart-bar', 'mode' => 'internal', 'sort_order' => 8],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $record = PortalCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            $catMap[$cat['slug']] = $record->id;
        }

        $apps = [
            // LEARNINGSYSTEM SSO-enabled ecosystem
            [
                'category_id' => $catMap['learning-education'],
                'name' => 'E-Learning IHI (LMS)',
                'slug' => 'elearning',
                'tagline' => 'Sistem Pembelajaran & Kelas Daring',
                'description' => 'Platform pembelajaran terpadu dengan materi, tugas, ujian, dan sertifikat IHI. Terintegrasi SSO.',
                'url' => 'https://e-learning.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://e-learning.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'both',
                'icon' => 'academic-cap',
                'badge' => 'SSO Active',
                'color' => '#059669',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $catMap['programs-registration'],
                'name' => 'Portal Program IHI',
                'slug' => 'program',
                'tagline' => 'Pendaftaran & Manajemen Program',
                'description' => 'Gerbang program unggulan, seleksi peserta, biodata, dan administrasi program IHI.',
                'url' => 'https://program.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://program.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'both',
                'icon' => 'clipboard-document-check',
                'badge' => 'SSO Active',
                'color' => '#0d9488',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => $catMap['digital-community'],
                'name' => 'Green Forum IHI',
                'slug' => 'forum',
                'tagline' => 'Komunitas & Diskusi Hijau',
                'description' => 'Ruang diskusi, berbagi gagasan, dan kolaborasi civitas, peserta, dan alumni IHI.',
                'url' => 'https://forum.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://forum.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'both',
                'icon' => 'chat-bubble-oval-left-ellipsis',
                'badge' => 'SSO Active',
                'color' => '#16a34a',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $catMap['digital-community'],
                'name' => 'Portal Alumni IHI',
                'slug' => 'alumni',
                'tagline' => 'Alumni Impact Network',
                'description' => 'Jejaring alumni nasional, peta dampak, pelaporan kontribusi, dan sertifikasi alumni.',
                'url' => 'https://alumni.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://alumni.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'both',
                'icon' => 'user-group',
                'badge' => 'SSO Active',
                'color' => '#0284c7',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'category_id' => $catMap['institutional-services'],
                'name' => 'CARE Institute',
                'slug' => 'care',
                'tagline' => 'Pusat Layanan & Tiket Dukungan',
                'description' => 'Layanan bantuan, pengaduan, konsultasi program, dan dukungan teknis IHI.',
                'url' => 'https://care.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://care.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'both',
                'icon' => 'lifebuoy',
                'badge' => 'SSO Active',
                'color' => '#d97706',
                'is_featured' => true,
                'sort_order' => 5,
            ],

            // Internal-only apps
            [
                'category_id' => $catMap['management'],
                'name' => 'KMO — Management & Request Konten',
                'slug' => 'kmo',
                'tagline' => 'Aplikasi Management & Request Konten Internal',
                'description' => 'Sistem manajemen konten, perencanaan produksi, dan pengajuan request konten internal Institut Hijau Indonesia.',
                'url' => 'https://kmo.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://kmo.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'icon' => 'folder-open',
                'badge' => 'SSO Internal',
                'color' => '#0f766e',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'category_id' => $catMap['digital-workspace'],
                'name' => 'IHI Meet — Booking Zoom',
                'slug' => 'meet',
                'tagline' => 'Aplikasi Booking & Penjadwalan Zoom Internal',
                'description' => 'Sistem reservasi ruang rapat Zoom, penjadwalan meeting, dan manajemen tautan rapat internal IHI.',
                'url' => 'https://meet.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://meet.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'icon' => 'video-camera',
                'badge' => 'SSO Internal',
                'color' => '#4f46e5',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'category_id' => $catMap['technology'],
                'name' => 'Shortlink IHI',
                'slug' => 'shortlin',
                'tagline' => 'Pemendek Tautan & Manajemen Link Resmi',
                'description' => 'Layanan shortlink resmi Institut Hijau Indonesia untuk tautan kampanye, program, dan internal.',
                'url' => 'https://ihi.my.id',
                'sso_callback_url' => 'https://ihi.my.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'icon' => 'link',
                'badge' => 'SSO Internal',
                'color' => '#7c3aed',
                'is_featured' => true,
                'sort_order' => 8,
            ],
            [
                'category_id' => $catMap['technology'],
                'name' => 'DTI Support & IT Portal',
                'slug' => 'dti',
                'tagline' => 'Digital Technology & Innovation',
                'description' => 'Pusat layanan infrastruktur TI, panduan, dan CMS layanan digital DTI.',
                'url' => 'https://dti.instituthijauindonesia.or.id',
                'sso_callback_url' => 'https://dti.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'icon' => 'wrench-screwdriver',
                'badge' => 'DTI SSO',
                'color' => '#334155',
                'is_featured' => false,
                'sort_order' => 9,
            ],
            [
                'category_id' => $catMap['technology'],
                'name' => 'Login Web Utama Public IHI',
                'slug' => 'website-ihi',
                'tagline' => 'Login Admin Web Utama IHI',
                'description' => 'Akses login admin & pengelolaan Website Utama Public Institut Hijau Indonesia (Super Admin DTI & role yang diizinkan).',
                'url' => 'https://instituthijauindonesia.or.id/login',
                'sso_callback_url' => 'https://instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'allowed_roles' => ['super_admin'],
                'icon' => 'globe-alt',
                'badge' => 'DTI SSO',
                'color' => '#15803d',
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'category_id' => $catMap['technology'],
                'name' => 'Login Web Profil Program IHI',
                'slug' => 'profil-ihi',
                'tagline' => 'Login CMS Web Profil Program IHI',
                'description' => 'Akses login CMS & pengelolaan Web Profil Program Institut Hijau Indonesia (Super Admin DTI & Admin Program yang diizinkan).',
                'url' => 'https://profil.instituthijauindonesia.or.id/login',
                'sso_callback_url' => 'https://profil.instituthijauindonesia.or.id/sso/callback',
                'sso_enabled' => true,
                'visibility' => 'internal_only',
                'allowed_roles' => ['super_admin'],
                'icon' => 'identification',
                'badge' => 'DTI SSO',
                'color' => '#047857',
                'is_featured' => false,
                'sort_order' => 11,
            ],

            // Public-oriented apps (sistem layanan)
            [
                'category_id' => $catMap['contact-help-center'],
                'name' => 'WhatsApp Layanan IHI',
                'slug' => 'whatsapp-layanan',
                'tagline' => 'Respon Cepat Layanan Publik',
                'description' => 'Hubungi tim layanan Institut Hijau Indonesia langsung melalui WhatsApp resmi.',
                'url' => 'https://wa.me/6287889645086',
                'sso_callback_url' => null,
                'sso_enabled' => false,
                'visibility' => 'public_only',
                'icon' => 'chat-bubble-left-right',
                'badge' => 'WhatsApp',
                'color' => '#22c55e',
                'is_featured' => true,
                'sort_order' => 12,
            ],
        ];

        foreach ($apps as $app) {
            PortalApplication::updateOrCreate(['slug' => $app['slug']], $app);
        }

        PortalAnnouncement::updateOrCreate(
            ['title' => 'Integrasi SSO Ekosistem Learning System Aktif'],
            [
                'content' => 'Civitas @instituthijauindonesia.or.id dapat masuk sekali di IN Portal dan langsung mengakses seluruh aplikasi Learning System tanpa login ulang.',
                'type' => 'info',
                'visibility' => 'internal',
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $settings = [
            ['key' => 'portal_name', 'value' => 'IN — Institut Hijau Indonesia', 'group' => 'general'],
            ['key' => 'portal_tagline', 'value' => 'One Institution. One Digital Gateway.', 'group' => 'general'],
            ['key' => 'internal_domain', 'value' => 'instituthijauindonesia.or.id', 'group' => 'sso'],
            ['key' => 'auto_provision_internal', 'value' => '1', 'group' => 'sso'],
            ['key' => 'allow_public_guest', 'value' => '1', 'group' => 'public'],
            ['key' => 'sso_token_ttl_minutes', 'value' => '5', 'group' => 'sso'],
        ];

        foreach ($settings as $setting) {
            PortalSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
