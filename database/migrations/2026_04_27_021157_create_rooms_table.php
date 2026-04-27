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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->string('room_number')->unique();
            $table->enum('type', ['single', 'double', 'suite', 'deluxe'])->default('double');
            $table->integer('capacity')->default(2);
            $table->decimal('rate', 8, 2); // nightly rate
            $table->enum('status', ['clean', 'occupied', 'vacant', 'maintenance'])->default('vacant');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
