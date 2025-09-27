<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Settings;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Settings::insert([
            [
                'email_alerts_receiver' => 'admin@example.org',
                'alert_when' => '4',
                'allow_clients_to_add_receipients' => 0,
                'redmine_superadmin_access_key' => '',
                'redmine_project_id' => ''
            ]
        ]);
    }
}
