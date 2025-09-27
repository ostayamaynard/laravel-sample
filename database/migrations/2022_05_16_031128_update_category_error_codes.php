<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ErrorCode;

class UpdateCategoryErrorCodes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $codes = [
            'CARD_PROCESSES_FAILURE' , 
            'CARD_VALIDATION' , 
            'SETTLEMENT_PROCESS_FAILURE',
            'ACCOUNT_PROCESS_FAILURE',
            'PAYMENT_PROCESS_FAILURE'
        ];
        ErrorCode::whereIn('code',$codes)->update(['category_id' => 6]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
