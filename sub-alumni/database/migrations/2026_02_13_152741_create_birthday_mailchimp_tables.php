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
        // Config table for runtime settings
        Schema::create('birthday_mailchimp_config', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(false)->comment('Master switch for Mailchimp birthday automation');
            $table->timestamp('last_sync_at')->nullable()->comment('Last sync timestamp');
            $table->integer('last_sync_count')->default(0)->comment('Count of alumni synced in last run');
            $table->timestamp('last_send_at')->nullable()->comment('Last campaign send timestamp');
            $table->integer('last_send_count')->default(0)->comment('Count of emails sent in last campaign');
            $table->string('last_campaign_id')->nullable()->comment('Mailchimp campaign ID');
            $table->timestamps();
        });

        // Insert default config (disabled by default for safety)
        DB::table('birthday_mailchimp_config')->insert([
            'enabled' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log table for audit trail
        Schema::create('birthday_mailchimp_log', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['sync', 'send'])->comment('Operation type: sync or send');
            $table->integer('synced_count')->nullable()->comment('Count of synced contacts (for sync operations)');
            $table->integer('error_count')->nullable()->comment('Count of errors (for sync operations)');
            $table->string('campaign_id')->nullable()->comment('Mailchimp campaign ID (for send operations)');
            $table->integer('recipient_count')->nullable()->comment('Count of recipients (for send operations)');
            $table->text('error_message')->nullable()->comment('Error details if operation failed');
            $table->timestamp('created_at')->comment('Timestamp of operation');

            $table->index(['type', 'created_at']); // Index for filtering logs by type and date
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('birthday_mailchimp_log');
        Schema::dropIfExists('birthday_mailchimp_config');
    }
};
