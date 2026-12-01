<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_progress', function (Blueprint $table) {
            if (! Schema::hasColumn('student_progress', 'follow_up_id')) {
                $table->foreignId('follow_up_id')->nullable()->after('counselor_id')->constrained('follow_ups')->nullOnDelete();
            }
            if (! Schema::hasColumn('student_progress', 'session_date')) {
                $table->date('session_date')->nullable()->after('title');
            }
            if (! Schema::hasColumn('student_progress', 'next_schedule')) {
                $table->string('next_schedule')->nullable()->after('next_schedule_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_progress', function (Blueprint $table) {
            if (Schema::hasColumn('student_progress', 'follow_up_id')) {
                $table->dropForeign(['follow_up_id']);
                $table->dropColumn('follow_up_id');
            }
            if (Schema::hasColumn('student_progress', 'session_date')) {
                $table->dropColumn('session_date');
            }
            if (Schema::hasColumn('student_progress', 'next_schedule')) {
                $table->dropColumn('next_schedule');
            }
        });
    }
};
