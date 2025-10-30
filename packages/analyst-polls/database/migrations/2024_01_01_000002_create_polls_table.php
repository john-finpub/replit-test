<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('polls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('analyst_action_id')
                  ->constrained('analyst_actions')
                  ->onDelete('cascade');
            $table->enum('status', ['active', 'closed'])->default('active')->index();
            $table->unsignedInteger('total_votes_cached')->default(0);
            $table->unsignedInteger('agree_votes_cached')->default(0);
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polls');
    }
};
