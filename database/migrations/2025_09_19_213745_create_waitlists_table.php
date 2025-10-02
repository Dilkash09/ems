<?php
// database/migrations/2025_01_01_000002_create_waitlists_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('position')->default(0);
            $table->timestamp('joined_at');
            $table->timestamps();
            
            $table->unique(['event_id', 'user_id']); // Prevent duplicate entries
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};