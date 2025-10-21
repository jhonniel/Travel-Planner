<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table to fix foreign key constraints
        // First, create a temporary table with the correct structure
        DB::statement('CREATE TABLE itineraries_temp (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            travel_id INTEGER NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            date DATE NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME,
            location VARCHAR(255) NOT NULL,
            activity_type VARCHAR(255) NOT NULL,
            estimated_cost DECIMAL(10,2),
            notes TEXT,
            "order" INTEGER,
            created_by INTEGER NOT NULL,
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (travel_id) REFERENCES travels(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
        )');

        // Copy data from old table to new table
        DB::statement('INSERT INTO itineraries_temp SELECT * FROM itineraries');

        // Drop the old table
        DB::statement('DROP TABLE itineraries');

        // Rename the new table
        DB::statement('ALTER TABLE itineraries_temp RENAME TO itineraries');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate the old table structure
        DB::statement('CREATE TABLE itineraries_temp (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            travel_id INTEGER NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            date DATE NOT NULL,
            start_time TIME NOT NULL,
            end_time TIME,
            location VARCHAR(255) NOT NULL,
            activity_type VARCHAR(255) NOT NULL,
            estimated_cost DECIMAL(10,2),
            notes TEXT,
            "order" INTEGER,
            created_by INTEGER NOT NULL,
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (travel_id) REFERENCES travel(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
        )');

        // Copy data back
        DB::statement('INSERT INTO itineraries_temp SELECT * FROM itineraries');

        // Drop the current table
        DB::statement('DROP TABLE itineraries');

        // Rename back
        DB::statement('ALTER TABLE itineraries_temp RENAME TO itineraries');
    }
};
