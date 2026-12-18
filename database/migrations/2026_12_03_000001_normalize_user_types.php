<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * users.type is a plain string column, but App\Models\User casts it to
 * App\Enums\UserType, which only accepts "admin" and "user". Reading an
 * account with any other value would fail, and so would every page that
 * lists it. Older databases can hold other values if they were edited by
 * hand or by a fork, so this migration normalizes them:
 *
 * - "admin" in any letter case or with surrounding spaces becomes "admin";
 * - every other value becomes "user", the type with the fewest rights.
 *
 * Each row is checked in PHP, not with a SQL WHERE clause: MySQL's default
 * collations compare strings without regard to letter case, so a query for
 * values other than "admin" would not find "Admin".
 *
 * The original values are not kept, so rolling back changes nothing.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->select(['id', 'type'])->lazyById()->each(function (object $user): void {
            $type = property_exists($user, 'type') && is_string($user->type) ? $user->type : '';
            $normalized = strtolower(trim($type)) === 'admin' ? 'admin' : 'user';

            if ($type !== $normalized && property_exists($user, 'id')) {
                DB::table('users')->where('id', $user->id)->update(['type' => $normalized]);
            }
        });
    }

    public function down(): void
    {
        // Nothing to restore: the original values are not kept.
    }
};
