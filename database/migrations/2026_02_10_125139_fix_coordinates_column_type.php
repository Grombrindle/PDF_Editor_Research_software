<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('annotations', function (Blueprint $table) {
            // Change coordinates to JSON type (or LONGTEXT if JSON not supported)
            $table->json('coordinates')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('annotations', function (Blueprint $table) {
            $table->text('coordinates')->nullable()->change();
        });
    }
};