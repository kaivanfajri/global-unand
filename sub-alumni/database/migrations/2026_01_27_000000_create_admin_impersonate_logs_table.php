<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_impersonate_logs', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('impersonated_user_id');
            
            $table->string('impersonate_token')->unique()->index();
            $table->enum('action', ['started', 'ended', 'timeout', 'error'])->default('started');
            $table->enum('result', ['success', 'failed', 'failed_authorization', 'failed_validation', 'timeout'])->default('success');
            
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('reason')->nullable();
            
            $table->text('error_message')->nullable();
            
            $table->timestamps();
            
            $table->index(['admin_id', 'created_at']);
            $table->index(['impersonated_user_id', 'created_at']);
            $table->index(['started_at', 'ended_at']);
            
            $table->foreign('admin_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            
            $table->foreign('impersonated_user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_impersonate_logs');
    }
};
