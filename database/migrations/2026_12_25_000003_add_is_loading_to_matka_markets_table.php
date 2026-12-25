<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('matka_markets', 'is_loading')) {
            Schema::table('matka_markets', function (Blueprint $table) {
                $table->boolean('is_loading')->default(false)->after('is_live');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('matka_markets', 'is_loading')) {
            Schema::table('matka_markets', function (Blueprint $table) {
                $table->dropColumn('is_loading');
            });
        }
    }
};
