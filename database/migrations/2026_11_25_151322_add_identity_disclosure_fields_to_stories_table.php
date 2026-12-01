<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            if (! Schema::hasColumn('stories', 'identity_disclosure_status')) {
                $table->string('identity_disclosure_status')->default('not_requested')->after('status');
            }
            if (! Schema::hasColumn('stories', 'identity_requested_at')) {
                $table->timestamp('identity_requested_at')->nullable()->after('identity_disclosure_status');
            }
            if (! Schema::hasColumn('stories', 'identity_disclosed_at')) {
                $table->timestamp('identity_disclosed_at')->nullable()->after('identity_requested_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table) {
            $columns = array_values(array_filter(['identity_disclosure_status', 'identity_requested_at', 'identity_disclosed_at'], fn (string $c) => Schema::hasColumn('stories', $c)));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
