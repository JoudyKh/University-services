<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Constants\Constants;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminstrativeMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create(
            [
                'username' => 'adminstrative',
                'name' => 'عضو اداري',
                'password' => Hash::make("Asdf@1234#"),
                'role_id' => Role::where('name', Constants::ADMINSTRATIVE_ROLE)->first()->id,
            ]
        );
        $employee = $user->employee()->create(
            [
                'name' => 'عضو اداري',
                'email' => 'adminstrative@gmail.com',
                'number' => '2',
                'phone' => '0987654341',
                'status' => 'avilable'
            ]
        );
        $employee->adminstrativeMember()->create([
            'unit' => 'firstUnit',
            'job_title' => 'Secretarial'
        ]);
    }
    
}
