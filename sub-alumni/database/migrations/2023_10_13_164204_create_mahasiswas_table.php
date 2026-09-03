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
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('activity_point')->default(0);
            // $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('foto')->nullable();
            $table->string('nama_lengkap');
            $table->string('nim');
            $table->string('telp')->nullable();
            $table->string('email');
            $table->string('jabatan')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->string('telp_perusahaan')->nullable()->comment('Admin only');
            $table->string('email_perusahaan')->nullable()->comment('Admin only');
            $table->string('alamat_perusahaan')->nullable()->comment('Admin only');
            $table->string('alamat')->nullable()->comment('Admin only');
            $table->string('tahun_masuk')->nullable()->comment('Admin only');
            $table->string('tahun_lulus')->nullable()->comment('Admin only');
            $table->string('fakultas')->nullable()->comment('Admin only');
            $table->string('program_studi')->nullable()->comment('Admin only');
            $table->string('pekerjaan')->nullable()->comment('Admin only');
            $table->string('hobi')->nullable()->comment('Admin only');
            $table->string('ijazah')->nullable()->comment('Admin only');
            $table->boolean('verified')->default(false)->comment('Admin only');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
