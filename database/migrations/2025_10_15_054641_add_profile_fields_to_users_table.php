<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->date('date_of_birth')->nullable()->after('phone');
            $table->string('profile_image')->nullable()->after('date_of_birth');
            $table->text('bio')->nullable()->after('profile_image');
            $table->string('location')->nullable()->after('bio');
            $table->enum('role', ['admin', 'user'])->default('user')->after('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'date_of_birth', 'profile_image', 'bio', 'location', 'role']);
        });
    }
};
