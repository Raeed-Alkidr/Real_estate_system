<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
     
Schema::create('rental_requests', function (Blueprint $table) {
    $table->id();
    $table->foreignId('property_id')->constrained()->onDelete('cascade');
    $table->foreignId('tenant_id')->constrained('app_users')->onDelete('cascade');
    $table->text('message')->nullable();
    $table->enum('status', ['معلق', 'موافق', 'مرفوض'])->default('معلق');
    $table->foreignId('admin_id')->nullable()->constrained('app_users')->onDelete('set null');
    $table->timestamp('approved_at')->nullable();
    $table->timestamps();
});
    }

    
    public function down(): void
    {
        Schema::dropIfExists('rental_requests');
    }
};
