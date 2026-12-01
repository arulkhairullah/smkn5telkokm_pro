<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder minimal untuk deployment Docker.
 *
 * Tidak memakai UsersTableSeeder/DatabaseSeeder karena keduanya bergantung pada
 * file Excel storage/ dan factory lama yang sudah tidak kompatibel dengan Laravel 7.
 */
class DockerSeeder extends Seeder
{
    public function run()
    {
        if (Role::count() === 0) {
            $this->call(RolesTableSeeder::class);
        }

        $admin = Role::where('name', 'admin')->first();
        $relation = Role::where('name', 'relation')->first();

        $accounts = [
            [
                'role_id' => $admin->id,
                'username' => env('ADMIN_USERNAME', 'superadmin'),
                'email' => env('ADMIN_EMAIL', 'admin@smkn5telkom.sch.id'),
                'password' => env('ADMIN_PASSWORD', 'change-me'),
                'full_name' => 'Administrator',
            ],
            [
                'role_id' => $relation->id,
                'username' => 'humas',
                'email' => 'humas@smkn5telkom.sch.id',
                'password' => 'change-me',
                'full_name' => 'Humas',
            ],
        ];

        foreach ($accounts as $account) {
            if (DB::table('users')->where('username', $account['username'])->exists()) {
                continue;
            }

            $profileId = DB::table('profiles')->insertGetId([
                'profilehas_type' => User::class,
                'profilehas_id' => 0,
                'full_name' => $account['full_name'],
                'email' => $account['email'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $userId = DB::table('users')->insertGetId([
                'role_id' => $account['role_id'],
                'profile_id' => $profileId,
                'username' => $account['username'],
                'email' => $account['email'],
                'password' => Hash::make($account['password']),
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('profiles')->where('id', $profileId)->update([
                'profilehas_id' => $userId,
            ]);
        }
    }
}
