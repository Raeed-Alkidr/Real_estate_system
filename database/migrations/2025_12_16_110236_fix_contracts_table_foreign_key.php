<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            
            if (Schema::hasColumn('contracts', 'owner_id')) {
                $table->dropForeign(['owner_id']);
            }
        });


        Schema::table('contracts', function (Blueprint $table) {

            $table->foreign('user_id')
                  ->references('id')
                  ->on('app_users')
                  ->onDelete('cascade');
            

            if (Schema::hasColumn('contracts', 'owner_id')) {
                $table->foreign('owner_id')
                      ->references('id')
                      ->on('app_users')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            
            if (Schema::hasColumn('contracts', 'owner_id')) {
                $table->dropForeign(['owner_id']);
            }
        });
    }
};