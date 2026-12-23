<?php

use App\Models\NavigationItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('business_type');
            $table->string('pain')->nullable();
            $table->string('team_size')->nullable();
            $table->string('budget')->nullable();
            $table->json('sessions');
            $table->boolean('claims_stock_gift')->default(false);
            $table->string('source')->nullable();
            $table->timestamps();

            $table->index('business_type');
            $table->index('claims_stock_gift');
        });

        Schema::create('training_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_registration_id')->constrained()->cascadeOnDelete();
            $table->string('session_id');
            $table->timestamp('sent_at');

            $table->unique(['training_registration_id', 'session_id'], 'tr_session_unique');
        });

        if (Schema::hasTable('navigation_items')) {
            NavigationItem::query()->firstOrCreate(
                ['label' => 'Our Work', 'location' => 'header'],
                ['anchor' => 'our-work', 'sort_order' => 8, 'is_active' => true]
            );
            NavigationItem::query()->firstOrCreate(
                ['label' => 'Training', 'location' => 'header'],
                ['anchor' => 'training', 'sort_order' => 9, 'is_active' => true]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_reminders');
        Schema::dropIfExists('training_registrations');

        if (Schema::hasTable('navigation_items')) {
            NavigationItem::query()
                ->where('location', 'header')
                ->whereIn('label', ['Our Work', 'Training'])
                ->delete();
        }
    }
};
