<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $users = DB::table('users')
            ->whereNotNull('deleted_at')
            ->get();

        foreach ($users as $user) {
            $updates = [];
            $suffix = 'deleted_' . $user->id . '_' . now()->format('YmdHis') . '_' . Str::lower(Str::random(6));

            if (!empty($user->email) && strpos($user->email, 'deleted_' . $user->id . '_') !== 0) {
                $updates['email'] = $suffix . '_' . $user->email;
            }

            if (!empty($user->phone) && strpos($user->phone, 'deleted_' . $user->id . '_') !== 0) {
                $updates['phone'] = $suffix . '_' . $user->phone;
            }

            if (Schema::hasColumn('users', 'is_active')) {
                $updates['is_active'] = false;
            }

            if (!empty($updates)) {
                $updates['updated_at'] = now();

                DB::table('users')
                    ->where('id', $user->id)
                    ->update($updates);
            }
        }

        if (Schema::hasTable('account_deletion_requests') && Schema::hasColumn('account_deletion_requests', 'deleted_at')) {
            DB::table('account_deletion_requests')
                ->where('status', 'approved')
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => now(),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Intentionally left empty because original email/phone values cannot be restored safely.
    }
};
