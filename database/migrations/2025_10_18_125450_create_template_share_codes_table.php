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
        Schema::create('template_share_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('travel_templates')->onDelete('cascade');
            $table->string('share_code', 12)->unique(); // 12-character unique code
            $table->boolean('is_active')->default(true);
            $table->integer('max_uses')->nullable(); // null = unlimited uses
            $table->integer('used_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['share_code', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_share_codes');
    }
};
