<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user =User::create([
            'username' => 'admin',
            'name' => 'آدمن رئيسي',
            'password' => Hash::make("Asdf@1234#"),
            'role_id' => Role::where('name',Constants::ADMIN_ROLE)->first()->id,
        ]);
        $user->admin()->create();
    }
}
