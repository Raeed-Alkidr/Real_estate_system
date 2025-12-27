<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('property_id')->constrained()->onDelete('cascade');   
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->text('rental_details');  
            $table->text('financial_terms');   
            $table->date('start_date');   
            $table->date('end_date');   
            $table->enum('status', ['نشط', 'منتهي', 'ملغي'])->default('نشط');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
