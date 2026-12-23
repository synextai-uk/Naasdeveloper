<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $og = DB::table('settings')->where('key', 'og_image_path')->value('value');
        if (is_string($og) && str_contains($og, 'og-default.svg')) {
            DB::table('settings')->where('key', 'og_image_path')->update([
                'value' => json_encode('images/og-default.jpg'),
                'updated_at' => now(),
            ]);
        }

        $favicon = DB::table('settings')->where('key', 'favicon_path')->value('value');
        if ($favicon === null || $favicon === '' || $favicon === '""' || $favicon === 'null') {
            DB::table('settings')->updateOrInsert(
                ['key' => 'favicon_path'],
                [
                    'value' => json_encode('images/favicon-32x32.png'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        // Brand defaults stay in place.
    }
};
