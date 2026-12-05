<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });

        // Assign existing courses to the admin account.
        $adminId = DB::table('users')
            ->where('email', 'admin@example.com')
            ->value('id');

        if ($adminId) {
            DB::table('courses')
                ->whereNull('user_id')
                ->update(['user_id' => $adminId]);
        }
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};