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
        Schema::create('doctors', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('phone')->nullable();
    $table->string('specialty');
    $table->string('qualification')->nullable();
    $table->unsignedTinyInteger('experience_years')->default(0);
    $table->decimal('consultation_fee', 8, 2)->default(0);
    $table->json('available_days')->nullable();   // e.g. ["Mon","Tue"]
    $table->time('shift_start')->nullable();
    $table->time('shift_end')->nullable();
    $table->text('bio')->nullable();
    $table->string('photo')->nullable();
    $table->string('verification_document')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
