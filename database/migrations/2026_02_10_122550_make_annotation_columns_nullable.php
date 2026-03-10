<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('annotations', function (Blueprint $table) {
            // Make selected_text nullable (comments might not have selected text)
            if (Schema::hasColumn('annotations', 'selected_text')) {
                $table->text('selected_text')->nullable()->change();
            }

            // Make comment nullable (highlights might not have comments)
            if (Schema::hasColumn('annotations', 'comment')) {
                $table->text('comment')->nullable()->change();
            }

            // Make coordinates nullable (comments might not have coordinates)
            if (Schema::hasColumn('annotations', 'coordinates')) {
                $table->json('coordinates')->nullable()->change();
            }

            // Make color nullable (not all annotation types need color)
            if (Schema::hasColumn('annotations', 'color')) {
                $table->string('color')->nullable()->change();
            }
        });
    }

    public function down()
    {
        Schema::table('annotations', function (Blueprint $table) {
            // Revert if needed
            $table->text('selected_text')->nullable(false)->change();
            $table->text('comment')->nullable(false)->change();
            $table->json('coordinates')->nullable(false)->change();
            $table->string('color')->nullable(false)->change();
        });
    }
};