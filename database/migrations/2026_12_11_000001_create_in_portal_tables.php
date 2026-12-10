<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->text('avatar_url')->nullable()->after('google_id');
            $table->string('domain')->nullable()->index()->after('avatar_url');
            $table->boolean('is_internal')->default(false)->after('domain');
            $table->boolean('is_provisioned')->default(false)->after('is_internal');
            $table->boolean('is_blocked')->default(false)->after('is_provisioned');
            $table->string('role')->default('public_user')->after('is_blocked');
            $table->string('preferred_mode')->default('auto')->after('role');
            $table->timestamp('last_login_at')->nullable()->after('preferred_mode');
        });

        Schema::create('portal_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('mode')->default('both'); // internal, public, both
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('portal_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('portal_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('url');
            $table->string('sso_callback_url')->nullable();
            $table->boolean('sso_enabled')->default(false);
            $table->string('visibility')->default('both'); // internal_only, public_only, both
            $table->string('icon')->nullable();
            $table->string('badge')->nullable();
            $table->string('color')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('open_in_new_tab')->default(true);
            $table->json('allowed_roles')->nullable();
            $table->timestamps();
        });

        Schema::create('portal_announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('type')->default('info'); // info, warning, success, urgent
            $table->string('visibility')->default('both'); // internal, public, both
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('sso_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('app_slug')->nullable()->index();
            $table->string('token', 64)->unique();
            $table->string('portal_mode')->default('public');
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('app_launch_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('application_id')->nullable()->constrained('portal_applications')->cascadeOnDelete();
            $table->string('app_slug')->index();
            $table->string('portal_mode')->default('public');
            $table->boolean('via_sso')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_launch_logs');
        Schema::dropIfExists('sso_tokens');
        Schema::dropIfExists('portal_settings');
        Schema::dropIfExists('portal_announcements');
        Schema::dropIfExists('portal_applications');
        Schema::dropIfExists('portal_categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_id',
                'avatar_url',
                'domain',
                'is_internal',
                'is_provisioned',
                'is_blocked',
                'role',
                'preferred_mode',
                'last_login_at',
            ]);
        });
    }
};
