<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Constants\Constants;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => Constants::USER_ROLE,
            'display' => 'المستخدم '
        ]);

        Role::create([
            'name' => Constants::ADMIN_ROLE,
            'display' => 'المسؤول'
        ]);

        Role::create([
            'name' => Constants::EMPLOYEE_ROLE,
            'display' => 'الموظف '
        ]);

        Role::create([
            'name' => Constants::ADMINSTRATIVE_ROLE,
            'display' => 'الموظف في الهيئة الادارية'
        ]);

        Role::create([
            'name' => Constants::FACULTYMEMBER_ROLE,
            'display' => 'عضو هيئة التدريس'
        ]);
    }
}
