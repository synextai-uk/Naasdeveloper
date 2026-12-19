<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('pending_email')->nullable()->after('email');
            $table->string('pending_email_token', 64)->nullable()->after('pending_email');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('type'); // system|location|guide|cost|compare|checklist
            $table->string('slug')->nullable();
            $table->string('path');
            $table->string('title');
            $table->string('group')->default('core');
            $table->boolean('is_system')->default(true);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('content')->nullable();
            $table->timestamps();
            $table->index(['type', 'is_published']);
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('nav')->nullable();
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('who')->nullable();
            $table->longText('body')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('outcomes')->nullable();
            $table->string('process_fit')->nullable();
            $table->string('cover_path')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->morphs('faqable');
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('seo_meta', function (Blueprint $table) {
            $table->id();
            $table->morphs('seoable');
            $table->string('focus_keyword')->nullable();
            $table->string('secondary_keywords')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->string('h1')->nullable();
            $table->string('canonical')->nullable();
            $table->string('robots')->default('index,follow');
            $table->string('og_title')->nullable();
            $table->string('og_description', 320)->nullable();
            $table->string('og_image')->nullable();
            $table->string('schema_type')->nullable();
            $table->string('breadcrumb_label')->nullable();
            $table->timestamps();
            $table->unique(['seoable_type', 'seoable_id']);
        });

        Schema::create('seo_audits', function (Blueprint $table) {
            $table->id();
            $table->morphs('auditable');
            $table->unsignedTinyInteger('score')->default(0);
            $table->json('checks')->nullable();
            $table->timestamps();
            $table->unique(['auditable_type', 'auditable_id']);
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk')->default('public');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime')->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->string('alt')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('tour_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('tour_intent')->nullable();
            $table->string('preferred_slot')->nullable();
            $table->string('attendees')->nullable();
            $table->string('project_type')->nullable();
            $table->string('location')->nullable();
            $table->string('plot_size')->nullable();
            $table->string('service')->nullable();
            $table->text('message')->nullable();
            $table->string('preferred_contact')->nullable();
            $table->string('source_url')->nullable();
            $table->string('status')->default('new');
            $table->string('confirmed_slot')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_read')->default(false);
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->string('form_origin')->default('contact')->after('source_url');
            $table->boolean('is_read')->default(false)->after('form_origin');
            $table->string('ip', 45)->nullable()->after('is_read');
            $table->string('user_agent', 500)->nullable()->after('ip');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('cover_alt')->nullable()->after('cover_path');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('cover_alt');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['form_origin', 'is_read', 'ip', 'user_agent']);
        });

        Schema::dropIfExists('tour_requests');
        Schema::dropIfExists('media');
        Schema::dropIfExists('seo_audits');
        Schema::dropIfExists('seo_meta');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('services');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'pending_email', 'pending_email_token', 'last_login_at', 'last_login_ip']);
        });
    }
};
