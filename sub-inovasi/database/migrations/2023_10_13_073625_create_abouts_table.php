<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('image', 255);
            $table->string('konten_1', 255);
            $table->string('benefit', 255);
            $table->string('benefit_1', 255);
            $table->string('benefit_2', 255);
            $table->string('benefit_3', 255);
            $table->string('konten_2', 255);
            $table->string('konten_3', 255);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('abouts');
    }
}
