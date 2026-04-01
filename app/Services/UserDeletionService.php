<?php

namespace App\Services;

use App\Models\AccountDeletionRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class UserDeletionService
{
    public function deleteUser(User $user, ?AccountDeletionRequest $deletionRequest = null): void
    {
        DB::transaction(function () use ($user, $deletionRequest) {
            $user->refresh();

            $suffix = 'deleted_' . $user->id . '_' . now()->format('YmdHis') . '_' . Str::lower(Str::random(6));

            if (!empty($user->email)) {
                $user->email = $suffix . '_' . $user->email;
            }

            if (!empty($user->phone)) {
                $user->phone = $suffix . '_' . $user->phone;
            }

            if (Schema::hasColumn('users', 'is_active')) {
                $user->is_active = false;
            }

            $user->save();

            if (!$user->trashed()) {
                $user->delete();
            }

            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }

            if ($deletionRequest) {
                $deletionRequest->update([
                    'deleted_at' => now(),
                ]);
            }
        });
    }
}
