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
    Schema::create('class_rooms', function (Blueprint $table) {
        $table->id();
        $table->string('external_id')->nullable()->index();
        $table->string('name')->unique(); // Ex: L3 IG-ARI A
        $table->foreignId('program_id')->constrained()->restrictOnDelete();
        $table->foreignId('level_id')->constrained()->restrictOnDelete();
        $table->string('specialty')->nullable(); // ARI, AIP ou null
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_rooms');
    }
};
