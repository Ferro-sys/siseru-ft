<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('type'); // classroom, meeting_room, lab, auditorium
            $table->integer('capacity');
            $table->text('description')->nullable();
            $table->string('location');
            $table->json('facilities')->nullable(); // projector, AC, whiteboard, etc.
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
