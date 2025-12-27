<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
      
            if (!Schema::hasColumn('payments', 'payment_time')) {
                $table->timestamp('payment_time')->nullable()->after('user_id');
            }
            
        
            if (!Schema::hasColumn('payments', 'amount')) {
                $table->decimal('amount', 10, 2)->nullable()->after('payment_time');
            }
            
      
            if (!Schema::hasColumn('payments', 'notes')) {
                $table->text('notes')->nullable()->after('transaction_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $columnsToDrop = [];
            
            if (Schema::hasColumn('payments', 'payment_time')) {
                $columnsToDrop[] = 'payment_time';
            }
            if (Schema::hasColumn('payments', 'amount')) {
                $columnsToDrop[] = 'amount';
            }
            if (Schema::hasColumn('payments', 'notes')) {
                $columnsToDrop[] = 'notes';
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};