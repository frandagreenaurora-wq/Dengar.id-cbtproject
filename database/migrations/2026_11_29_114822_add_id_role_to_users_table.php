<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'id_role')) {
                $table->unsignedTinyInteger('id_role')->default(3)->after('id');
            }
        });

        // Backfill berdasarkan data lama
        DB::table('users')
            ->where('username', 'like', 'admin%')
            ->orWhere('email', 'like', '%admin%')
            ->update(['id_role' => 1]);

        DB::table('users')
            ->where('username', 'like', 'counselor%')
            ->update(['id_role' => 2]);

        $counselorUserIds = DB::table('counselors')->pluck('user_id')->filter();
        if ($counselorUserIds->isNotEmpty()) {
            DB::table('users')->whereIn('id', $counselorUserIds)->update(['id_role' => 2]);
        }

        DB::table('users')->whereNull('id_role')->update(['id_role' => 3]);
        DB::table('users')->where('id_role', 0)->update(['id_role' => 3]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'id_role')) {
                $table->dropColumn('id_role');
            }
        });
    }
};
