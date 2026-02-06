<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('brand_logos', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id')->after('id')->index();
            // Uncomment if you want to enforce foreign key constraint:
            // $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('brand_logos', function (Blueprint $table) {
            // Uncomment if you added the foreign key constraint above:
            // $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
        });
    }
};
