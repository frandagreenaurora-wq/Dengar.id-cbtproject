<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('counselors', function (Blueprint $table) {
            if (! Schema::hasColumn('counselors', 'name')) {
                $table->string('name')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('counselors', 'nip')) {
                $table->string('nip')->nullable()->after('name');
            }
            if (! Schema::hasColumn('counselors', 'employee_number')) {
                $table->string('employee_number')->nullable()->after('nip');
            }
            if (! Schema::hasColumn('counselors', 'status')) {
                $table->string('status')->default('active')->after('employee_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('counselors', function (Blueprint $table) {
            $columns = array_values(array_filter(['name', 'nip', 'employee_number', 'status'], fn (string $c) => Schema::hasColumn('counselors', $c)));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
