<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_session_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('session_key', 64);
            $table->string('full_name', 120);
            $table->string('phone', 20);
            $table->string('role', 30);
            $table->string('email', 160)->nullable();
            $table->string('telegram', 32)->nullable();
            $table->string('learning_goal', 200)->nullable();
            $table->string('locale', 2)->default('en');
            $table->timestamp('consented_at')->nullable();
            $table->timestamps();

            $table->unique(['session_key', 'phone'], 'live_session_phone_unique');
            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_session_registrations');
    }
};
