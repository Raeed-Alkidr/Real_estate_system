<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
           
            if (!Schema::hasColumn('contracts', 'monthly_rent')) {
                $table->decimal('monthly_rent', 10, 2)->nullable()->after('end_date');
            }
            
            if (!Schema::hasColumn('contracts', 'security_deposit')) {
                $table->decimal('security_deposit', 10, 2)->nullable()->after('monthly_rent');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['monthly_rent', 'security_deposit']);
        });
    }
};