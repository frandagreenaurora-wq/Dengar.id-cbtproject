<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            if (! Schema::hasColumn('follow_ups', 'student_id')) {
                $table->foreignId('student_id')->nullable()->after('counselor_id')->constrained('students')->nullOnDelete();
            }
            if (! Schema::hasColumn('follow_ups', 'consent_status')) {
                $table->string('consent_status')->default('pending')->after('student_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('follow_ups', function (Blueprint $table) {
            if (Schema::hasColumn('follow_ups', 'student_id')) {
                $table->dropForeign(['student_id']);
                $table->dropColumn('student_id');
            }
            if (Schema::hasColumn('follow_ups', 'consent_status')) {
                $table->dropColumn('consent_status');
            }
        });
    }
};
