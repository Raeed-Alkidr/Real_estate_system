<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
       
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
     
        DB::statement("ALTER TABLE maintenance_requests DROP FOREIGN KEY maintenance_requests_user_id_foreign");
        
        
        DB::statement("ALTER TABLE maintenance_requests ADD CONSTRAINT maintenance_requests_user_id_foreign FOREIGN KEY (user_id) REFERENCES app_users(id) ON DELETE CASCADE");
        
     
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
     
        DB::statement("ALTER TABLE maintenance_requests DROP FOREIGN KEY maintenance_requests_user_id_foreign");
        DB::statement("ALTER TABLE maintenance_requests ADD CONSTRAINT maintenance_requests_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};