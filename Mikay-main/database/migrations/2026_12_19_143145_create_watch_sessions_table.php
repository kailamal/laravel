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
        Schema::create('watch_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drama_id')->constrained()->cascadeOnDelete();
            $table->date('watched_on');
            $table->unsignedSmallInteger('minutes');
            $table->string('platform');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_sessions');
    }
};
