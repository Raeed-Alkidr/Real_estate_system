<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
{
    Schema::table('app_users', function (Blueprint $table) {
        $table->boolean('is_trusted')->default(false)->after('role');
        $table->foreignId('created_by_admin_id')
              ->nullable()
              ->constrained('app_users')
              ->after('is_trusted')
              ->onDelete('set null');
        $table->boolean('is_active')->default(true)->after('created_by_admin_id');
    });
}


    public function down(): void
    {
        Schema::table('app_users', function (Blueprint $table) {
            //
        });
    }
};
