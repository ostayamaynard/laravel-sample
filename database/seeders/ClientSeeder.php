<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Client;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Client::insert([
            [
                'name' => 'Test Client1',
                'api_token' => 'testkey123',
                'url' => 'test url'
            ],
        ]);
    }
}
