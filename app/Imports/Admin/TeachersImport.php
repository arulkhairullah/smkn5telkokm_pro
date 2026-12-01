<?php

namespace App\Imports\Admin;

use App\Models\Profile;
use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToModel;

class TeachersImport implements ToModel
{
    private $number = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if ($this->number != 0)
        {
            if ($this->hasNIK($row))
            {
                $this->updateData($row);
            }
            else
            {
                $this->createData($row);
            }
        }
        else
        {
            $this->number = 1;
        }
    }

    /**
     * hasNIK Functionality
     * checking existing NIK
     *
     * @param data
     * @return true / false
     */
    public function hasNIK($row)
    {
        return Profile::whereNik($row[4])->get()->isNotEmpty();
    }

    /**
     * Functionality for creating data
     *
     * @param data
     * @return void
     */
    public function createData($row)
    {
        $profile = new Profile([
            'full_name'     => $row[1],
            'gender'        => $row[2],
            'phone_number'  => $row[3],
            'nik'           => $row[4],
            'email'         => $row[5],
        ]);

        $teacher = Teacher::create([
            'nip' => $row[6]
        ]);

        $teacher->profile()->save($profile);
    }

    /**
     * updateData Functionality
     * updating data
     *
     * @param data
     * @return void
     */
    public function updateData($row)
    {
        $profile = Profile::whereNik($row[4])->get()->first();

        $profile->update([
            'full_name'     => $row[1],
            'gender'        => $row[2],
            'phone_number'  => $row[3],
            'nik'           => $row[4],
            'email'         => $row[5],
        ]);

        $teacher = $profile->profilehas;
        $teacher->update([
            'nip' => $row[6]
        ]);
    }
}
