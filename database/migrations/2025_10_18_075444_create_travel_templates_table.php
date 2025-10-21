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
        Schema::create('travel_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('destination');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('estimated_budget', 10, 2)->nullable();
            $table->string('currency', 3)->default('PHP');
            $table->json('itinerary_data'); // Store itinerary as JSON
            $table->json('expenses_data'); // Store expenses as JSON
            $table->boolean('is_public')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('image_path')->nullable();
            $table->integer('copy_count')->default(0); // Track how many times it's been copied
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_templates');
    }
};
