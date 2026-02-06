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
        Schema::create('brand_logos', function (Blueprint $table) {
            $table->id();
            $table->Integer('brand_id')->nullable()->index();
            $table->enum('logo_type', ['primary', 'secondary'])->default('primary');
            $table->string('logo_url')->nullable();
            
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->longText('preview');
            $table->longText('canvas')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_logos');
    }
};
