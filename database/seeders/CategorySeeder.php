<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Form Validation' , 
                'code' => 'FORM_VALIDATION' , 
                'description' => 'This kind of errors are related to validation errors from each client form pages(Contact form, Admin resource forms, etc.).',
                'icon' => 'alert-box-outline' ,
                'color'=> '#F06292', 
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'name' => 'Database', 
                'code' => 'DATABASE' ,
                'description' => 'Error establishing a Database connection.', 
                'icon' => 'database-alert-outline', 
                'color'=> '#E57373',
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'name' => 'Mailer' , 
                'code' => 'MAILER' , 
                'description' => 'This kind of error occurs when encountered delivering a message.',
                'icon' => 'email-alert-outline', 
                'color'=> '#AB47BC',
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'name' => 'Server Request' , 
                'code' => 'SERVER_REQUEST' , 
                'description' => 'If server encountered an internal error or misconfiguration and was unable to complete a request.',
                'icon' => 'server', 
                'color'=> '#673AB7',
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'name' => 'PHP Error' , 
                'code' => 'PHP_ERROR' , 
                'description' => 'These occurred from a syntax error.',
                'icon' => 'alert-circle-outline', 
                'color'=> '#5C6BC0',
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'name' => 'Payment' , 
                'code' => 'PAYMENT' , 
                'description' => 'A kind of error if the payment verification is failed.',
                'icon' => 'credit-card-outline', 
                'color'=> '#29B6F6',
                'created_at' =>  Carbon::now()->format('Y-m-d H:i:s')
            ],
        ];

        Category::insert($categories);
        
    }
}
