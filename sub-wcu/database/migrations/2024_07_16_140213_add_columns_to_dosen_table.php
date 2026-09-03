<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToDosenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_dosen', function (Blueprint $table) {
            $table->unsignedBigInteger('id_fakultas')->nullable()->after('password');
            $table->unsignedBigInteger('id_jurusan')->nullable()->after('id_fakultas');
            $table->string('foto')->nullable()->after('id_jurusan');
            $table->longText('paragraf1')->nullable()->after('foto');
            $table->longText('paragraf2')->nullable()->after('paragraf1');
            $table->longText('paragraf3')->nullable()->after('paragraf2');
            $table->longText('paragraf4')->nullable()->after('paragraf3');

            $table->foreign('id_fakultas')->references('id')->on('tb_fakultas');
            $table->foreign('id_jurusan')->references('id')->on('tb_jurusan');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_dosen', function (Blueprint $table) {
            //
        });
    }
}
