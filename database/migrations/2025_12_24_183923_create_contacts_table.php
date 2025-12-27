<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
Schema::create('contacts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('app_users')->onDelete('cascade');
    $table->string('phone')->nullable();
    $table->string('whatsapp')->nullable();
    $table->string('email')->nullable();
    $table->string('facebook')->nullable();
    $table->string('instagram')->nullable();
    $table->string('twitter')->nullable();
    $table->text('address')->nullable();
    $table->text('working_hours')->nullable();
    $table->boolean('is_public')->default(true);
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
