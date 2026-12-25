<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_session_registrations', function (Blueprint $table) {
            // Asked only in the first version of the form.
            $table->string('role', 30)->nullable()->change();

            $table->string('business_type', 80)->nullable()->index();
            $table->string('business_name', 120)->nullable();
            $table->string('interest', 30)->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('notes')->nullable();
        });
    }

    public function down(): void
    {
        // 'role' stays nullable: newer rows have no value for it.
        Schema::table('live_session_registrations', function (Blueprint $table) {
            $table->dropIndex(['business_type']);
            $table->dropIndex(['status']);
            $table->dropColumn(['business_type', 'business_name', 'interest', 'status', 'notes']);
        });
    }
};
