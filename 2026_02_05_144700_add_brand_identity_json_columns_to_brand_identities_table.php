<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

public function up()
{
    Schema::table('brand_identities', function (Blueprint $table) {
        $table->json('brand_guidelines')->nullable();
        $table->json('color_palette')->nullable();
        $table->json('typography')->nullable();
        $table->json('logo_variations')->nullable();
        $table->json('imagery_style')->nullable();
        $table->json('tone_of_voice')->nullable();
    });
}

public function down()
{
    Schema::table('brand_identities', function (Blueprint $table) {
        $table->dropColumn([
            'brand_guidelines',
            'color_palette',
            'typography',
            'logo_variations',
            'imagery_style',
            'tone_of_voice',
        ]);
    });
}
   
};
