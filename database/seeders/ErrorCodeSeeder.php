<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ErrorCode;

class ErrorCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ErrorCode::insert([
            [
                'code' => 'FILE_ERROR',
                'category_id' => 1,
                'description' => 'Deals with attachments error. Example: Submitting a .gif file in an upload image field that only allows .jpeg and .png files.',
            ],
            [
                'code' => 'TEXT_FIELD_VALIDATION',
                'category_id' => 1,
                'description' => 'Deals with text field validations (require fields, min and max characters, etc). Example: Submitting a "pass" in the password field that requires at least 7 characters minimum.',
            ],
            [
                'code' => 'TEXT_FORMAT',
                'category_id' => 1,
                'description' => 'Deals with text, date, time, number, and money formats. Example: Submitting a non-email format entry in the email field.',
            ],
            [
                'code' => 'CONNECTION_TO_DB_ERROR',
                'category_id' => 2,
                'description' => 'Error connecting to Database. Example: Cannot connect to database.',
            ],
            [
                'code' => 'DB_SCHEMA',
                'category_id' => 2,
                'description' => 'Database schema related errors. Example: API calling out a non-existing schema.',
            ],
            [
                'code' => 'DB_QUERIES',
                'category_id' => 2,
                'description' => 'Database queries related errors. May be caused by Syntax error. Example: Searching for data that does not increase in the database.',
            ],
            [
                'code' => 'CONNECTION_TO_MAILER',
                'category_id' => 3,
                'description' => 'Connection to mailer related errors.',
            ],
            [
                'code' => 'MAIL_CONFIGURATION_ERROR',
                'category_id' => 3,
                'description' => 'Mail configuration related errors. This is error is caused by an incorrect mailer configuration. Example: Incorrect username/password for mailer credentials.',
            ],
            [
                'code' => 'MAIL_SENDING_ERROR',
                'category_id' => 3,
                'description' => 'Error sending mail. Example: Mail sending failed due to non-existing email recipient.',
            ],
            [
                'code' => 'REQ_404',
                'category_id' => 4,
                'description' => 'This is a client-side error that shows "Not found". Usually occurs when a user/client follows a broken or dead link. Can also occur when a requested file is not found.',
            ],
            [
                'code' => 'REQ_500',
                'category_id' => 4,
                'description' => 'Internal Server Error. This is a server-side error. Example: UI cannot connect to API.',
            ],
            [
                'code' => 'REQ_403',
                'category_id' => 4,
                'description' => 'This a client-side error that shows "Forbidden". This error will appear when a client is trying to access restricted. Example: Client user trying to access Admin pages. ',
            ],
            [
                'code' => 'REQ_401',
                'category_id' => 4,
                'description' => 'This a client-side error that shows "Unauthorized". This is caused by accessing websites they are not authorized but not restricted. Example: Failed login due to invalid credentials.',
            ],
            [
                'code' => 'CARD_PROCESSES_FAILURE',
                'category_id' => 5,
                'description' => 'Card processing failed.',
            ],
            [
                'code' => 'CARD_VALIDATION',
                'category_id' => 5,
                'description' => 'Payment processing failed due to invalid card information. Example: Invalid CVV entered.',
            ],
            [
                'code' => 'SETTLEMENT_PROCESS_FAILURE',
                'category_id' => 5,
                'description' => 'Error in changing of payment status. This can be caused by cancelling or when payment is made the status did not changed from pending to paid even though payment was successful.',
            ],
            [
                'code' => 'ACCOUNT_PROCESS_FAILURE',
                'category_id' => 5,
                'description' => 'Account creation failure.  Example: Client receiving error when creating an account on a payment service api.',
            ],
            [
                'code' => 'PAYMENT_PROCESS_FAILURE',
                'category_id' => 5,
                'description' => 'Payment processing failed.',
            ],
        ]);
    }
}
