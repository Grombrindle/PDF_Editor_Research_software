<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('annotations', function (Blueprint $table) {
            // Add type column if it doesn't exist
            if (!Schema::hasColumn('annotations', 'type')) {
                $table->string('type')->after('comment')->default('highlight');
            }

            // Add color column if it doesn't exist
            if (!Schema::hasColumn('annotations', 'color')) {
                $table->string('color')->nullable()->after('type');
            }

            // Add variable_id column if it doesn't exist
            if (!Schema::hasColumn('annotations', 'variable_id')) {
                $table->unsignedBigInteger('variable_id')->nullable()->after('color');
                $table->foreign('variable_id')->references('id')->on('variables')->nullOnDelete();
            }
        });
    }

    public function down()
    {
        Schema::table('annotations', function (Blueprint $table) {
            $table->dropForeign(['variable_id']);
            $table->dropColumn(['type', 'color', 'variable_id']);
        });
    }
};