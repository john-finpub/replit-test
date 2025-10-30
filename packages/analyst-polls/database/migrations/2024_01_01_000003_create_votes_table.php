<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')
                  ->constrained('polls')
                  ->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('guest_fingerprint', 64)->nullable()->index();
            $table->string('ip_hash', 64)->index();
            $table->enum('choice', ['agree', 'disagree']);
            $table->timestamps();

            $table->unique(['poll_id', 'user_id'], 'unique_user_vote');
            $table->unique(['poll_id', 'guest_fingerprint'], 'unique_guest_vote');
            $table->index(['poll_id', 'choice']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
