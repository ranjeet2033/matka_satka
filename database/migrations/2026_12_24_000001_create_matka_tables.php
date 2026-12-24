<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matka_markets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->enum('category', ['mumbai', 'delhi', 'starline'])->default('mumbai');
            $table->string('open_time', 30)->nullable();
            $table->string('close_time', 30)->nullable();
            $table->string('schedule', 40)->default('Daily');
            $table->boolean('is_highlighted')->default(false);
            $table->boolean('is_live')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('current_open_patti', 15)->nullable();
            $table->string('current_jodi', 15)->nullable();
            $table->string('current_close_patti', 15)->nullable();
            $table->string('prev_jodi', 15)->nullable();
            $table->string('final_ank', 10)->nullable();
            $table->date('last_result_date')->nullable();
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
        });

        Schema::create('matka_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained('matka_markets')->cascadeOnDelete();
            $table->date('result_date');
            $table->string('slot_label', 30)->nullable();
            $table->string('open_patti', 15)->nullable();
            $table->string('open_ank', 5)->nullable();
            $table->string('jodi', 15)->nullable();
            $table->string('close_patti', 15)->nullable();
            $table->string('close_ank', 5)->nullable();
            $table->boolean('is_holiday')->default(false);
            $table->timestamps();

            $table->index(['market_id', 'result_date']);
        });

        Schema::create('matka_tips', function (Blueprint $table) {
            $table->id();
            $table->string('tip_type', 40);
            $table->foreignId('market_id')->nullable()->constrained('matka_markets')->nullOnDelete();
            $table->string('title', 160)->nullable();
            $table->date('tip_date')->nullable();
            $table->json('payload')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['tip_type', 'is_active', 'sort_order']);
        });

        Schema::create('matka_forum_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('forum_slug', 80)->default('satta-matka-guessing-forum');
            $table->foreignId('market_id')->nullable()->constrained('matka_markets')->nullOnDelete();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('title', 160)->nullable();
            $table->text('content');
            $table->string('open_ank', 20)->nullable();
            $table->string('jodi', 40)->nullable();
            $table->string('patti', 60)->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['forum_slug', 'is_approved', 'created_at']);
        });

        Schema::create('matka_bets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('market_id')->constrained('matka_markets')->cascadeOnDelete();
            $table->date('bet_date');
            $table->enum('session', ['open', 'close', 'jodi', 'sangam'])->default('open');
            $table->string('game_type', 30);
            $table->string('digit', 30);
            $table->decimal('amount', 12, 2);
            $table->decimal('potential_win', 12, 2)->default(0);
            $table->enum('status', ['pending', 'won', 'lost', 'cancelled'])->default('pending');
            $table->decimal('win_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['user_id', 'bet_date']);
            $table->index(['market_id', 'bet_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matka_bets');
        Schema::dropIfExists('matka_forum_posts');
        Schema::dropIfExists('matka_tips');
        Schema::dropIfExists('matka_results');
        Schema::dropIfExists('matka_markets');
    }
};
