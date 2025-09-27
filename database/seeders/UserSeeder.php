<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->data() as $data) {
            User::forceCreate(array_merge($data, [
                'password' => bcrypt('password'),
            ]));
        }
    }

    /**
     * Get user data.
     *
     * @return array
     */
    public function data()
    {
        return [
            [
                'name' => 'Admin',
                'email' => 'admin@example.org',
                'user_type' => 'SUPERADMIN'
            ]
        ];
    }
}
