<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Severity;

class SeveritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Severity::insert([
            [
                'name' => 'Low',
                'send_email_flag' => 0
            ],
            [
                'name' => 'Medium',
                'send_email_flag' => 0
            ],
            [
                'name' => 'High',
                'send_email_flag' => 1
            ],
        ]);
    }
}
