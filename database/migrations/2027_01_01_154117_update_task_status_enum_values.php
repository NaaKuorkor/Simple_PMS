<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE tbltasks
            MODIFY status ENUM('Pending', 'In Progress', 'Complete')
            NOT NULL
            ");

        DB::table('tbltasks')->update(['status' => 'Pending']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE tbltasks
            MODIFY status ENUM('pending', 'In progress', 'complete')
            NOT NULL
            ");
    }
};
