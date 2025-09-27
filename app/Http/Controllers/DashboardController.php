<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\LogRequest;
use App\Models\Log;

use DatePeriod;
use DateTime;
use DateInterval;

class DashboardController extends Controller
{
    public function getLogsChartData(Request $request) {
        $default_start_date = date('Y-m-d', strtotime('-30 days', strtotime(date('Y-m-d'))));
        $default_end_date = date('Y-m-d', strtotime('+1 days', strtotime(date('Y-m-d'))));
    
        $period = new DatePeriod(
            new DateTime($default_start_date),
            new DateInterval('P1D'),
            new DateTime($default_end_date)
        );
    
        $data = [];
    
        foreach($period as $day) {
            $formatted_date = $day->format('Y-m-d');
            $records = Log::whereDate('created_at', $formatted_date)->get();

            array_push($data, [
                'date' => $formatted_date,
                'data' => $records
            ]);
        }
    
        return response($data);
    }
}
