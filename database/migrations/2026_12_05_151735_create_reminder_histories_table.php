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
    Schema::create('reminder_histories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
        $table->foreignId('reminder_setting_id')->constrained()->onDelete('cascade');
        $table->dateTime('sent_at')->nullable();
        $table->string('recipient_email');
        $table->enum('status', ['sent', 'failed'])->default('sent');
        $table->text('error_message')->nullable();
        $table->timestamps();

        $table->unique(['invoice_id', 'reminder_setting_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_histories');
    }
};
