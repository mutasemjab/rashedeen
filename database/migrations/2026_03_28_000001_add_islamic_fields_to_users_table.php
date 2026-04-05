<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->unique()->after('name');
            $table->string('avatar')->nullable()->after('email');
            $table->string('country')->nullable()->after('address');
            $table->string('city')->nullable()->after('country');
            $table->unsignedInteger('points')->default(0)->after('city');
            $table->string('fcm_token')->nullable()->after('points');
            $table->boolean('notifications_enabled')->default(true)->after('fcm_token');
            $table->enum('status', ['active', 'banned'])->default('active')->after('notifications_enabled');

            // Drop old medical fields — not needed for Islamic app
            $table->dropColumn(['medical_history', 'allergies', 'activate']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email', 'avatar', 'country', 'city', 'points', 'fcm_token', 'notifications_enabled', 'status']);
            $table->text('medical_history')->nullable();
            $table->text('allergies')->nullable();
            $table->tinyInteger('activate')->default(1);
        });
    }
};
