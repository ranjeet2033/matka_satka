<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('color_prediction_rounds', function (Blueprint $table) {
            $table->id();
            $table->enum('room', ['30s', '1m', '3m', '5m'])->index();
            $table->string('period_number', 32)->unique();
            $table->unsignedBigInteger('slot_index');
            $table->unsignedSmallInteger('duration_seconds');
            $table->dateTime('started_at');
            $table->dateTime('ends_at')->index();
            $table->dateTime('settled_at')->nullable();
            $table->enum('status', ['betting', 'locked', 'settled'])->default('betting')->index();
            $table->unsignedTinyInteger('result_number')->nullable();
            $table->enum('result_color', ['green', 'red', 'green_violet', 'red_violet'])->nullable();
            $table->enum('result_size', ['big', 'small'])->nullable();
            $table->unsignedTinyInteger('admin_preset_number')->nullable();
            $table->enum('result_source', ['auto', 'admin_manual', 'auto_lowest_payout'])->nullable();
            $table->foreignId('set_by_admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('total_bets_count')->default(0);
            $table->unsignedBigInteger('total_bet_amount')->default(0);
            $table->unsignedBigInteger('total_payout_amount')->default(0);
            $table->timestamps();

            $table->unique(['room', 'slot_index']);
        });

        Schema::create('color_prediction_bets', function (Blueprint $table) {
            $table->id();
            $table->string('bet_uid', 32)->unique();
            $table->foreignId('round_id')->constrained('color_prediction_rounds')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('room', ['30s', '1m', '3m', '5m'])->index();
            $table->enum('bet_type', ['color', 'number', 'size']);
            $table->string('bet_value', 16);
            $table->unsignedInteger('amount');
            $table->unsignedInteger('fee_amount')->default(0);
            $table->unsignedInteger('effective_amount');
            $table->decimal('multiplier', 5, 2)->default(2.00);
            $table->unsignedInteger('payout_amount')->default(0);
            $table->enum('status', ['pending', 'won', 'lost', 'refunded'])->default('pending')->index();
            $table->dateTime('settled_at')->nullable();
            $table->timestamps();

            $table->index(['round_id', 'bet_type', 'bet_value']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('color_prediction_bets');
        Schema::dropIfExists('color_prediction_rounds');
    }
};
