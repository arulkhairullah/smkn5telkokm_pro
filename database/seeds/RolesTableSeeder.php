<?php

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'name' => 'admin',
                'description' => 'Admin'
            ],
            [
                'name' => 'administration',
                'description' => 'Tata Usaha'
            ],
            [
                'name' => 'curriculum',
                'description' => 'Kurikulum'
            ],
            [
                'name' => 'facility',
                'description' => 'Sarana & Prasarana'
            ],
            [
                'name' => 'relation',
                'description' => 'Humas'
            ],
            [
                'name' => 'student_unit',
                'description' => 'Kesiswaan'
            ],
            [
                'name' => 'vocational',
                'description' => 'Jurusan'
            ],
            [
                'name' => 'treasurer',
                'description' => 'Bendahara'
            ],
            [
                'name' => 'library',
                'description' => 'Perpustakaan'
            ],
            [
                'name' => 'teacher',
                'description' => 'Guru'
            ],
            [
                'name' => 'student',
                'description' => 'Siswa'
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
