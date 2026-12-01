<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'status')) {
                $table->dropColumn('status');
            }
        });

        Schema::table('counselors', function (Blueprint $table) {
            if (Schema::hasColumn('counselors', 'status')) {
                $table->dropColumn('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'status')) {
                $table->string('status')->default('aktif')->after('rayon');
            }
        });

        Schema::table('counselors', function (Blueprint $table) {
            if (! Schema::hasColumn('counselors', 'status')) {
                $table->string('status')->default('active')->after('employee_number');
            }
        });
    }
};
