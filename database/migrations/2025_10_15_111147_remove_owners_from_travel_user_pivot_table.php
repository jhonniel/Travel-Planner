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
        // Remove all entries where the user is the owner of the travel
        // Owners should only be identified by the created_by field, not in the pivot table
        DB::statement('
            DELETE FROM travel_user
            WHERE EXISTS (
                SELECT 1 FROM travels
                WHERE travels.id = travel_user.travel_id
                AND travels.created_by = travel_user.user_id
            )
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add owners to the pivot table
        DB::statement('
            INSERT INTO travel_user (travel_id, user_id, role, accepted, joined_at, created_at, updated_at)
            SELECT id, created_by, "owner", 1, created_at, created_at, updated_at
            FROM travels
            WHERE NOT EXISTS (
                SELECT 1 FROM travel_user
                WHERE travel_user.travel_id = travels.id
                AND travel_user.user_id = travels.created_by
            )
        ');
    }
};
