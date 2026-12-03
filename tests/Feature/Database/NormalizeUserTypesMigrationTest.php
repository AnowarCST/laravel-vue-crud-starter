<?php

namespace Tests\Feature\Database;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * 2026_12_03_000001_normalize_user_types.
 */
class NormalizeUserTypesMigrationTest extends TestCase
{
    private const MIGRATION = 'database/migrations/2026_12_03_000001_normalize_user_types.php';

    protected function setUp(): void
    {
        parent::setUp();
        // A fresh in-memory database for every test.
        $this->assertSame(0, Artisan::call('migrate'));
    }

    public function test_unknown_types_become_user_and_admin_variants_become_admin(): void
    {
        $this->assertSame(0, Artisan::call('migrate:rollback', ['--path' => self::MIGRATION]));

        $expected = [
            'admin' => 'admin',
            'Admin' => 'admin',
            ' ADMIN ' => 'admin',
            'user' => 'user',
            'User' => 'user',
            'author' => 'user',
            'superadmin' => 'user',
            '' => 'user',
        ];
        $ids = [];
        foreach (array_keys($expected) as $i => $type) {
            $ids[$type] = DB::table('users')->insertGetId([
                'name' => "User {$i}",
                'email' => "user{$i}@example.test",
                'password' => 'not-a-real-hash',
                'type' => $type,
            ]);
        }

        $this->assertSame(0, Artisan::call('migrate', ['--path' => self::MIGRATION]));

        foreach ($expected as $type => $normalized) {
            $this->assertSame($normalized, DB::table('users')->where('id', $ids[$type])->value('type'), "'{$type}'");
        }

        // Every account can be read through the UserType cast again.
        $this->assertEqualsCanonicalizing(
            ['admin', 'admin', 'admin', 'user', 'user', 'user', 'user', 'user'],
            User::query()->get()->map(fn (User $user): string => $user->type->value)->all(),
        );
    }
}
