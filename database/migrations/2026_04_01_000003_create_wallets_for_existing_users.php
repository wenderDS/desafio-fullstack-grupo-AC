<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $userIds = DB::table('users')
            ->whereNotExists(function ($query): void {
                $query->select(DB::raw(1))
                    ->from('wallets')
                    ->whereColumn('wallets.user_id', 'users.id');
            })
            ->pluck('id');

        $now = now();
        foreach ($userIds as $userId) {
            DB::table('wallets')->insert([
                'user_id' => $userId,
                'balance_cents' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('wallets')->delete();
    }
};
