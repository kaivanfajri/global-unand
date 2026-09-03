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
        Schema::create('configurations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_maintenance')->default(false);
            $table->unsignedBigInteger('pinned_news_id')->nullable();
            $table->string('view_telp')->nullable();
            $table->string('view_website')->nullable();
            $table->string('view_alamat')->nullable();
            $table->string('url_telp')->nullable();
            $table->string('url_website')->nullable();
            $table->string('url_alamat')->nullable();
            $table->string('url_facebook')->nullable();
            $table->string('url_instagram')->nullable();
            $table->string('url_twitter')->nullable();
            $table->string('url_whatsapp')->nullable();
            $table->text('embed_map')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configurations');
    }
};
