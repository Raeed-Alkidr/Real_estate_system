<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
   
    public function up(): void
    {
    
        Schema::table('invoices', function (Blueprint $table) {
          
            $table->string('status', 50)->default('غير_مدفوعة')->change();
        });
        
        
        DB::table('invoices')
            ->where('status', 'مسدد')
            ->update(['status' => 'مدفوعة']);
            
        DB::table('invoices')
            ->where('status', 'متأخر')
            ->update(['status' => 'غير_مدفوعة']);
            
        DB::table('invoices')
            ->where('status', 'قيد الانتظار')
            ->update(['status' => 'غير_مدفوعة']);
        
      
        DB::statement("ALTER TABLE invoices 
            MODIFY COLUMN status 
            ENUM('غير_مدفوعة', 'مدفوعة', 'ملغية') 
            NOT NULL DEFAULT 'غير_مدفوعة'");
    }

  
    public function down(): void
    {
      
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('status', 50)->default('قيد الانتظار')->change();
        });
        
      
        DB::table('invoices')
            ->where('status', 'مدفوعة')
            ->update(['status' => 'مسدد']);
            
        DB::table('invoices')
            ->where('status', 'غير_مدفوعة')
            ->update(['status' => 'قيد الانتظار']);
        
       
        DB::statement("ALTER TABLE invoices 
            MODIFY COLUMN status 
            ENUM('مسدد', 'متأخر', 'قيد الانتظار') 
            NOT NULL DEFAULT 'قيد الانتظار'");
    }
};