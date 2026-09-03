<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('age_sync_progress', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->unique()->comment('Sync year (e.g., 2026)');
            $table->integer('total_contacts')->default(0)->comment('Total contacts to process');
            $table->integer('processed')->default(0)->comment('Successfully processed contacts');
            $table->integer('failed')->default(0)->comment('Failed contacts');
            $table->integer('last_batch')->default(0)->comment('Last completed batch number');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'failed'])->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('error_log')->nullable()->comment('Error details if failed');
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
        Schema::dropIfExists('age_sync_progress');
    }
};
