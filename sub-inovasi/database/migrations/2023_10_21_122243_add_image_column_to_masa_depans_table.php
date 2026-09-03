<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageColumnToMasaDepansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masa_depans', function (Blueprint $table) {
            $table->string('image', 255);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('masa_depans', function (Blueprint $table) {
          if (Schema::hasColumn('masa_depans', 'image')) {
              $table->dropColumn('image');
          }
        });
    }
}
