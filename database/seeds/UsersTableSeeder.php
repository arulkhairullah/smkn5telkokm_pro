<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Teacher;
use App\Models\Staff;
use App\Imports\Admin\TeachersImport;
use App\Imports\Admin\StaffImport;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Excel::import(new TeachersImport, storage_path('app/public/files/smkn5telkombandaaceh_daftar_guru.xlsx'));
        Excel::import(new StaffImport, storage_path('app/public/files/smkn5telkombandaaceh_daftar_pegawai.xlsx'));

        //administrator
        $profile = Profile::wherePhoneNumber('085360943025')->first();
        $user = new User([
            'role_id' => 1,
            'username' => 'superadmin',
            'email' => 'admin@smkn5telkom.sch.id',
            'password' => Hash::make('super2020'),
        ]);
        $profile->user()->save($user);

        //Heri Susanto #public relation
        $profile = Profile::wherePhoneNumber('085311249687')->first();
        $user = new User([
            'role_id' => 5,
            'username' => 'humas',
            'email' => $profile->email,
            'password' => Hash::make('123humas'),
        ]);
        $profile->user()->save($user);
    }
}
