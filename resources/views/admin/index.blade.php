@extends('layouts.app')

@section('title', 'Admin Portal — IN Institut Hijau Indonesia')

@section('content')
<div class="min-h-screen bg-slate-50">
    <header class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-lg bg-emerald-500 text-slate-950 font-extrabold text-xs">IN. ADMIN</span>
                <h1 class="font-bold text-sm">Super Admin &amp; SSO Governance Portal</h1>
            </div>
            <a href="{{ route('portal.home') }}" class="px-3 py-1.5 rounded-xl bg-slate-800 text-xs font-semibold hover:bg-slate-700 transition">
                &larr; Kembali ke Portal
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Analytics Summary -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-white border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Total Pengguna</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_users'] }}</div>
                <div class="text-[11px] text-emerald-700 mt-1">{{ $stats['internal_users'] }} Internal &middot; {{ $stats['public_users'] }} Publik</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Aplikasi Aktif</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_apps'] }}</div>
                <div class="text-[11px] text-emerald-700 mt-1">{{ $stats['sso_apps'] }} Terintegrasi SSO</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Total Akses Aplikasi</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_launches'] }}</div>
                <div class="text-[11px] text-slate-500 mt-1">{{ $stats['sso_launches'] }} via SSO</div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-4">
                <div class="text-xs text-slate-500">Domain Resmi</div>
                <div class="text-sm font-mono font-bold text-emerald-700 mt-2">{{ $settings['internal_domain'] ?? 'instituthijauindonesia.or.id' }}</div>
                <div class="text-[11px] text-slate-500 mt-1">Google Workspace SSO</div>
            </div>
        </section>

        <!-- Application Management -->
        <section class="rounded-3xl bg-white border border-slate-200 p-6 space-y-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Application Registry &amp; SSO Management</h2>
                <p class="text-xs text-slate-500">Atur visibilitas aplikasi (Internal Only, Public Only, atau Internal &amp; Public) dan endpoint callback SSO.</p>
            </div>

            <form action="{{ route('admin.apps.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                @csrf
                <input type="text" name="name" placeholder="Nama Aplikasi" required class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <input type="url" name="url" placeholder="https://app.instituthijauindonesia.or.id" required class="rounded-xl border border-slate-300 px-3 py-2 text-xs md:col-span-2">
                <input type="url" name="sso_callback_url" placeholder="SSO Callback URL (opsional)" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                <select name="visibility" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="both">Internal &amp; Public</option>
                    <option value="internal_only">Internal Only</option>
                    <option value="public_only">Public Only</option>
                </select>
                <select name="category_id" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <option value="">-- Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->mode }})</option>
                    @endforeach
                </select>
                <div class="md:col-span-6 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-4 text-xs">
                        <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="sso_enabled" value="1"> Aktifkan SSO</label>
                        <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1"> Unggulan</label>
                        <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800">
                        + Tambah Aplikasi
                    </button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="py-2 pr-3">Aplikasi</th>
                            <th class="py-2 pr-3">Kategori</th>
                            <th class="py-2 pr-3">Visibilitas</th>
                            <th class="py-2 pr-3">SSO Callback</th>
                            <th class="py-2 pr-3">Status</th>
                            <th class="py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($applications as $app)
                            <tr>
                                <form action="{{ route('admin.apps.update', $app) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="py-2.5 pr-3">
                                        <input type="text" name="name" value="{{ $app->name }}" class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold w-44">
                                        <div class="text-[10px] text-slate-400 font-mono mt-0.5">{{ $app->slug }}</div>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <select name="category_id" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" @selected($app->category_id === $cat->id)>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <select name="visibility" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                            <option value="both" @selected($app->visibility === 'both')>Internal &amp; Public</option>
                                            <option value="internal_only" @selected($app->visibility === 'internal_only')>Internal Only</option>
                                            <option value="public_only" @selected($app->visibility === 'public_only')>Public Only</option>
                                        </select>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <input type="url" name="url" value="{{ $app->url }}" class="rounded-lg border border-slate-200 px-2 py-1 text-[11px] w-48 mb-1 block">
                                        <input type="url" name="sso_callback_url" value="{{ $app->sso_callback_url }}" placeholder="Callback SSO" class="rounded-lg border border-slate-200 px-2 py-1 text-[11px] w-48 block">
                                    </td>
                                    <td class="py-2.5 pr-3 space-y-1">
                                        <label class="flex items-center gap-1"><input type="checkbox" name="sso_enabled" value="1" @checked($app->sso_enabled)> SSO</label>
                                        <label class="flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($app->is_featured)> Featured</label>
                                        <label class="flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($app->is_active)> Aktif</label>
                                        <div class="pt-1 border-t border-slate-100 space-y-0.5 text-[10px]">
                                            <div class="font-bold text-slate-500">Role Akses:</div>
                                            @php $roles = $app->allowed_roles ?? []; @endphp
                                            <label class="flex items-center gap-1"><input type="checkbox" name="allowed_roles[]" value="super_admin" @checked(in_array('super_admin', $roles, true))> Super Admin</label>
                                            <label class="flex items-center gap-1"><input type="checkbox" name="allowed_roles[]" value="internal_admin" @checked(in_array('internal_admin', $roles, true))> Admin Program</label>
                                            <label class="flex items-center gap-1"><input type="checkbox" name="allowed_roles[]" value="internal_staff" @checked(in_array('internal_staff', $roles, true))> Staff</label>
                                        </div>
                                    </td>
                                    <td class="py-2.5 text-right space-x-1">
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800">Simpan</button>
                                </form>
                                        <form action="{{ route('admin.apps.destroy', $app) }}" method="POST" class="inline" onsubmit="return confirm('Hapus aplikasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-semibold hover:bg-red-100">Hapus</button>
                                        </form>
                                    </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- User Management & RBAC -->
        <section class="rounded-3xl bg-white border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">User Management &amp; Access Control (RBAC)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-200 text-slate-500">
                        <tr>
                            <th class="py-2 pr-3">Pengguna</th>
                            <th class="py-2 pr-3">Domain</th>
                            <th class="py-2 pr-3">Role</th>
                            <th class="py-2 pr-3">Program (Web Profil)</th>
                            <th class="py-2 pr-3">Status Provisioning</th>
                            <th class="py-2 text-right">Simpan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            <tr>
                                <form action="{{ route('admin.users.update', $u) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <td class="py-2.5 pr-3">
                                        <div class="font-semibold text-slate-900">{{ $u->name }}</div>
                                        <div class="text-slate-500">{{ $u->email }}</div>
                                    </td>
                                    <td class="py-2.5 pr-3 font-mono">{{ $u->domain ?: '-' }}</td>
                                    <td class="py-2.5 pr-3">
                                        <select name="role" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                            <option value="super_admin" @selected($u->role === 'super_admin')>Super Admin</option>
                                            <option value="internal_admin" @selected($u->role === 'internal_admin')>Internal Admin</option>
                                            <option value="internal_staff" @selected($u->role === 'internal_staff')>Internal Staff</option>
                                            <option value="public_user" @selected($u->role === 'public_user')>Public User</option>
                                        </select>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        @if(!empty($profilPrograms))
                                            <select name="managed_program_id" class="rounded-lg border border-slate-200 px-2 py-1 text-xs max-w-[180px]">
                                                <option value="">-- Semua / Tidak Terikat --</option>
                                                @foreach($profilPrograms as $prog)
                                                    <option value="{{ $prog['id'] }}" @selected((int) $u->managed_program_id === (int) $prog['id'])>{{ $prog['name'] }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="number" name="managed_program_id" value="{{ $u->managed_program_id }}" placeholder="ID Program" class="rounded-lg border border-slate-200 px-2 py-1 text-xs w-24">
                                            @if($u->managed_program_name)
                                                <div class="text-[10px] text-emerald-700 font-semibold mt-0.5">{{ $u->managed_program_name }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="py-2.5 pr-3 space-x-3">
                                        <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_internal" value="1" @checked($u->is_internal)> Internal</label>
                                        <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_provisioned" value="1" @checked($u->is_provisioned)> Provisioned</label>
                                        <label class="inline-flex items-center gap-1 text-red-700"><input type="checkbox" name="is_blocked" value="1" @checked($u->is_blocked)> Blocked</label>
                                    </td>
                                    <td class="py-2.5 text-right">
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-700 text-white font-semibold hover:bg-emerald-800">Update</button>
                                    </td>
                                </form>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Category, Announcements, & SSO Settings -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="rounded-3xl bg-white border border-slate-200 p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900">Pengumuman Portal</h2>
                <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="text" name="title" placeholder="Judul pengumuman" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
                    <textarea name="content" rows="2" placeholder="Isi pengumuman..." required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"></textarea>
                    <div class="flex items-center gap-2">
                        <select name="type" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            <option value="info">Info</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                            <option value="urgent">Urgent</option>
                        </select>
                        <select name="visibility" class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                            <option value="both">Internal &amp; Public</option>
                            <option value="internal">Internal Only</option>
                            <option value="public">Public Only</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold">Publikasikan</button>
                    </div>
                </form>

                <div class="space-y-2 pt-2">
                    @foreach($announcements as $ann)
                        <div class="flex items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                            <div>
                                <div class="font-semibold">{{ $ann->title }}</div>
                                <div class="text-[11px] text-slate-500">{{ $ann->visibility }} &middot; {{ $ann->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                            </div>
                            <form action="{{ route('admin.announcements.toggle', $ann) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white font-semibold">
                                    {{ $ann->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-slate-200 p-6 space-y-6">
                <div class="space-y-3">
                    <h2 class="text-base font-bold text-slate-900">Portal &amp; SSO Configuration</h2>
                    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-3 text-xs">
                        @csrf
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Nama Portal</label>
                            <input type="text" name="portal_name" value="{{ $settings['portal_name'] ?? 'IN — Institut Hijau Indonesia' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Tagline</label>
                            <input type="text" name="portal_tagline" value="{{ $settings['portal_tagline'] ?? 'One Institution. One Digital Gateway.' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Domain Internal Resmi</label>
                                <input type="text" name="internal_domain" value="{{ $settings['internal_domain'] ?? 'instituthijauindonesia.or.id' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 font-mono">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">TTL Token SSO (Menit)</label>
                                <input type="number" name="sso_token_ttl_minutes" value="{{ $settings['sso_token_ttl_minutes'] ?? '5' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2">
                            </div>
                        </div>
                        <div class="flex items-center gap-4 pt-1">
                            <label class="inline-flex items-center gap-1.5">
                                <input type="checkbox" name="auto_provision_internal" value="1" @checked(($settings['auto_provision_internal'] ?? '1') === '1')>
                                Auto-provision Workspace @instituthijauindonesia.or.id
                            </label>
                            <label class="inline-flex items-center gap-1.5">
                                <input type="checkbox" name="allow_public_guest" value="1" @checked(($settings['allow_public_guest'] ?? '1') === '1')>
                                Izinkan Akses Publik
                            </label>
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-semibold">Simpan Pengaturan</button>
                    </form>
                </div>

                <div class="pt-4 border-t border-slate-200 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900">Tambah Kategori Aplikasi</h3>
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-wrap gap-2 text-xs">
                        @csrf
                        <input type="text" name="name" placeholder="Nama Kategori" required class="flex-1 rounded-xl border border-slate-300 px-3 py-2">
                        <select name="mode" class="rounded-xl border border-slate-300 px-3 py-2">
                            <option value="internal">Internal</option>
                            <option value="public">Public</option>
                            <option value="both">Both</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white font-semibold">Tambah</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
</div>
@endsection
