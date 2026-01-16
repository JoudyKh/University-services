<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Constants\Constants;
use Illuminate\Support\Facades\Hash;


class FacultyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create(
            [
                'username' => 'doctor',
                'name' => 'دكتور المادة',
                'password' => Hash::make("Asdf@1234#"),
                'role_id' => Role::where('name', Constants::FACULTYMEMBER_ROLE)->first()->id,
            ]
        );
        $employee = $user->employee()->create(
            [
                'name' => 'دكتور المادة',
                'email' => 'doctor@gmail.com',
                'number' => '1',
                'phone' => '0987654321',
                'status' => 'avilable'
            ]
        );
        $employee->facultyMember()->create();





        $user = User::create(
            [
                'username' => 'doctor1',
                'name' => '1دكتور المادة',
                'password' => Hash::make("Asdf@1234#"),
                'role_id' => Role::where('name', Constants::FACULTYMEMBER_ROLE)->first()->id,
            ]
        );
        $employee = $user->employee()->create(
            [
                'name' => '1دكتور المادة',
                'email' => 'doctor1@gmail.com',
                'number' => '10',
                'phone' => '0987632321',
                'status' => 'avilable'
            ]
        );
        $employee->facultyMember()->create();




        $user = User::create(
            [
                'username' => 'doctor2',
                'name' => '2دكتور المادة',
                'password' => Hash::make("Asdf@1234#"),
                'role_id' => Role::where('name', Constants::FACULTYMEMBER_ROLE)->first()->id,
            ]
        );
        $employee = $user->employee()->create(
            [
                'name' => '2دكتور المادة',
                'email' => 'doctor2@gmail.com',
                'number' => '11',
                'phone' => '0967654321',
                'status' => 'avilable'
            ]
        );
        $employee->facultyMember()->create();
    }
}
