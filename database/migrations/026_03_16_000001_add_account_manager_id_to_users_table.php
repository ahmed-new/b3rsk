<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'account_manager_id')) {
                $table->unsignedBigInteger('account_manager_id')
                    ->nullable()
                    ->after('mediator_id');

                $table->index('account_manager_id', 'users_account_manager_id_index');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'account_manager_id')) {
                try {
                    $table->dropIndex('users_account_manager_id_index');
                } catch (\Throwable $e) {
                    // ignore if index does not exist
                }

                $table->dropColumn('account_manager_id');
            }
        });
    }
};