<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poll_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')
                  ->constrained('polls')
                  ->onDelete('cascade');
            $table->date('snapshot_date')->index();
            $table->unsignedInteger('total_votes');
            $table->unsignedInteger('agree_votes');
            $table->unsignedInteger('disagree_votes');
            $table->decimal('agree_percentage', 5, 2);
            $table->decimal('disagree_percentage', 5, 2);
            $table->json('analyst_action_snapshot')->nullable();
            $table->timestamps();

            $table->unique(['poll_id', 'snapshot_date']);
            $table->index(['snapshot_date', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poll_snapshots');
    }
};
