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
        $driver = DB::connection()->getDriverName();

        // Add unique constraint for guest phone
        if (!$this->hasUnique('guests', 'phone')) {
            Schema::table('guests', function (Blueprint $table) {
                $table->unique('phone');
            });
        }

        // For rooms: add composite constraint (property_id + room_number)
        // Note: In SQLite, we can only add this as an additional constraint
        if (!$this->hasUnique('rooms', ['property_id', 'room_number'])) {
            Schema::table('rooms', function (Blueprint $table) {
                $table->unique(['property_id', 'room_number']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            Schema::table('guests', function (Blueprint $table) {
                $table->dropUnique('guests_phone_unique');
            });
        } catch (\Exception $e) {
            // Constraint might not exist
        }

        try {
            Schema::table('rooms', function (Blueprint $table) {
                $table->dropUnique('rooms_property_id_room_number_unique');
            });
        } catch (\Exception $e) {
            // Constraint might not exist
        }
    }

    /**
     * Check if a unique constraint exists on table
     */
    private function hasUnique($table, $columns): bool
    {
        try {
            $columns = is_array($columns) ? $columns : [$columns];
            $indexes = DB::select("SELECT name FROM sqlite_master WHERE type='index' AND tbl_name=?", [$table]);

            foreach ($indexes as $index) {
                // Very basic check - in production you'd want more robust checking
                foreach ($columns as $col) {
                    if (strpos($index->name, $col) !== false) {
                        return true;
                    }
                }
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }
};
