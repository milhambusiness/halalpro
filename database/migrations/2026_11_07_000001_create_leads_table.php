<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('business_name', 160)->nullable();
            $table->string('whatsapp', 24);
            $table->string('product_type', 100);
            $table->string('scheme_interest', 60);
            $table->text('message')->nullable();
            $table->timestamp('consent_at');
            $table->string('utm_source', 120)->nullable();
            $table->string('utm_medium', 120)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->string('ip_hash', 64);
            $table->string('user_agent', 512)->nullable();
            $table->timestamps();

            $table->index('created_at');
            $table->index('scheme_interest');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
