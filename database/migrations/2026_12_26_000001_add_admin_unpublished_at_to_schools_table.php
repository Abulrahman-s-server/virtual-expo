<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->timestamp('admin_unpublished_at')->nullable()->after('approved_at');
        });

        // Backfill: schools an administrator already took down must not be able
        // to publish themselves. The activity log says who acted last.
        foreach (DB::table('schools')->where('is_published', false)->pluck('id') as $id) {
            $last = DB::table('activity_logs')
                ->where('school_id', $id)
                ->whereIn('action', [
                    'admin.school_published', 'admin.school_unpublished',
                    'school.published', 'school.unpublished',
                ])
                ->orderByDesc('id')
                ->first();

            if ($last?->action === 'admin.school_unpublished') {
                DB::table('schools')->where('id', $id)->update(['admin_unpublished_at' => $last->created_at]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('admin_unpublished_at');
        });
    }
};
