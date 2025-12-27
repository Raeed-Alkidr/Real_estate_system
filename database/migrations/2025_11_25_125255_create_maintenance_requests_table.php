<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('property_id')->constrained()->onDelete('cascade'); 
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('problem'); 
            $table->string('maintenance_location'); 
            $table->enum('priority', ['عاجل', 'عادي'])->default('عادي'); 
            $table->enum('status', ['معلق', 'قيد المعالجة', 'مكتمل'])->default('معلق');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
