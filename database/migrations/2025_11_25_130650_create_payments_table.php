<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');  
            $table->enum('payment_method', ['بطاقة', 'تحويل بنكي']);
            $table->enum('status', ['ناجح', 'فاشل']);   
            $table->string('transaction_id')->nullable(); 
            $table->timestamps();
            
        });
        
    }


    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
