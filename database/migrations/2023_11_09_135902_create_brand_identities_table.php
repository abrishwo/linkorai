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
        Schema::create('brand_identities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
             $table->json('brand_guidelines')->nullable();
             $table->json('color_palette')->nullable();
             $table->json('typography')->nullable();
             $table->json('logo_variations')->nullable();
             $table->json('imagery_style')->nullable();
             $table->json('tone_of_voice')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->text('values')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }
        // $table->json('brand_guidelines')->nullable();
        // $table->json('color_palette')->nullable();
        // $table->json('typography')->nullable();
        // $table->json('logo_variations')->nullable();
        // $table->json('imagery_style')->nullable();
        // $table->json('tone_of_voice')->nullable();
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_identities');
    }
};
