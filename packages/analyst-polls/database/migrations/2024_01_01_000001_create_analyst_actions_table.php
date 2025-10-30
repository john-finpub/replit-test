<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyst_actions', function (Blueprint $table) {
            $table->id();
            $table->string('source_firm');
            $table->string('ticker', 10)->index();
            $table->string('previous_rating')->nullable();
            $table->string('new_rating');
            $table->text('headline');
            $table->timestamp('acted_at')->index();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['ticker', 'acted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyst_actions');
    }
};
