<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_setting', function (Blueprint $table) {
            $table->increments('setting_id');
            $table->string('alamat');
            $table->text('map');
            $table->string('phone');
            $table->string('email');
            $table->string('intagram');
            $table->string('facebook');
            $table->string('whatsapp');
            $table->string('youtube');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_setting');
    }
}
