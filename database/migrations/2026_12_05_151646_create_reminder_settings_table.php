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
    Schema::create('reminder_settings', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('days_offset');
        $table->enum('timing', ['before', 'on', 'after']);
        $table->boolean('is_enabled')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_settings');
    }
};
