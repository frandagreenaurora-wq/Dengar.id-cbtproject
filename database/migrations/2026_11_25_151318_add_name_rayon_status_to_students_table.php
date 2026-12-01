<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'name')) {
                $table->string('name')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('students', 'rayon')) {
                $table->string('rayon')->nullable()->after('class_name');
            }
            if (! Schema::hasColumn('students', 'status')) {
                $table->string('status')->default('active')->after('rayon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $columns = array_values(array_filter(['name', 'rayon', 'status'], fn (string $c) => Schema::hasColumn('students', $c)));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
