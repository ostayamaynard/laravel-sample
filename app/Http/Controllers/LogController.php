<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\LogResource;
use App\Http\Requests\LogFilterRequest;
use App\Mail\SendSeverityEmail;

use App\Http\Requests\LogRequest;
use App\Models\Client;
use App\Models\Category;
use App\Models\ErrorCode;
use App\Models\Log;
use App\Models\Severity;
use Carbon\Carbon;
use Mail;
use App\Models\Settings;

use Auth;
use DatePeriod;
use DateTime;
use DateInterval;


class LogController extends Controller
{
    public function index(LogFilterRequest $request) {
        $user = Auth::user();
        $client_id = $request->has('client_id') ? $request->client_id : false;
        $category_ids = $request->has('category_ids') ? explode("," , $request->category_ids) : false;
        $error_codes = $request->has('error_codes') ? explode("," , $request->error_codes) : false;
        $start_date = $request->has('start_date') ?  Carbon::parse( $request->start_date )->startOfDay() : false ;
        $end_date = $request->has('end_date') ?  Carbon::parse( $request->end_date )->endOfDay() : false ;
        $order_by = $request->has('order_by') ? $request->order_by : 'desc';
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $search = $request->has('search') ? $request->search : null;

        if ($user->user_type == "SUPERADMIN") {
            $logs = Log::with(['client', 'category' , 'errorCode.category', 'issue']);
        } else {
            $client_ids = $user->clients()->pluck('client_id');
            $logs = Log::whereIn('client_id', $client_ids)
            ->with(['client', 'category' , 'errorCode.category', 'issue']);
        }
        
        $logs->when($client_id , function($client)  use ($client_id) {
            $client->where('client_id' ,$client_id );
        })
        ->where(function($query) use ($category_ids ,  $error_codes){
            $query->when($category_ids , function($category) use($category_ids){
                $category->whereIn('category_id' , $category_ids );
            })
            ->when($error_codes , function($error) use ($error_codes){
                $error->orWhereIn('error_code_id' ,  $error_codes);
            });
        })
        ->when($start_date && $end_date, function($log) use ($start_date, $end_date) {
            $log->whereBetween('logs.created_at' ,  [$start_date ,$end_date ]);
        })
        ->when($search, function ($query) use ($search) {
            $query->where('message', 'like', '%' . $search . '%');
        })
        ->orderBy('logs.id' , $order_by);

        if ($per_page != -1) {
            $logs = $logs->paginate($per_page);
        } else {
            $logs = $logs->paginate($logs->count());
        }
        
        return LogResource::collection($logs);
    }
        
    public function log(LogRequest $request) {
        $client = Auth::user();

        $admins = Settings::where('id',  $client->id)->firstOrFail();

        if ($client) {
            $log = new Log;

            $category = $request->has('category') ? $request->input('category') : null;
            $error_code = $request->has('error_code') ? $request->input('error_code') : null;
            $severity = $request->has('severity') ? $request->input('severity') : null;

            if ((int) $category) {
                $log->category_id = $category;
            } elseif ($category) {
                $category = Category::where('code', $category)->firstOrFail();
                $log->category_id = $category->id;
            }

            if ((int) $error_code) {
                $log->error_code_id = $error_code;
            } elseif ($error_code) {
                $error_code = ErrorCode::where('code', $error_code)->firstOrFail();
                $log->error_code_id = $error_code->id;
            }

            if ((int) $severity) {
                $log->severity_id = $severity;
            } elseif ($severity) {
                $severity = Severity::where('id', $severity)->firstOrFail();
                $log->severity_id = $severity->id;
            }
 
            $log->message = $request->input('message');
            $log->client_id = $client->id;
            $log->user_name =$request->has('user_name') ? $request->input('user_name') : 'guest';
            $log->severity_id =$request->has('severity') ? $request->input('severity') : null;
            $log->user_agent =$request->has('user_agent') ? $request->input('user_agent') : null;
            $log->exception_trace =$request->has('exception_trace') ? $request->input('exception_trace') : null;

            $log->save();

            $admin_arr = explode(',', $admins->alert_when);
            if (in_array($log->severity_id, $admin_arr)){
                $params = [
                    'message' => $log->message,
                    'category' => $log->category->name,
                    'client' => $client->name,
                    'user_name' => $log->user_name,
                    'client_url' => $client->url, 
                ];
                
    
                $severity_new = Severity::where('id', $log->severity_id)->firstOrFail();
                $admin_array = explode(',', $admins->email_alerts_receiver);
    
                if ($admins->allow_clients_to_add_receipients == 1){
                    $clients = Client::where('id', $client->id)->firstOrFail();

                    $clients_array = explode(',', $clients->severity_email_alerts_receiver);

                    //foreach($clients_array as $clientsss){
                        Mail::to( $clients_array)->queue(new SendSeverityEMail($clients_array, $severity_new->name, $params));
                    //}
                }
                //foreach($admin_array as $admin) {
                    Mail::to( $admin_array )->queue(new SendSeverityEMail($severity_new->name, $params));
                //}
            }

            return response($log, 201);
        }

        return response('CLIENT_NOT_RECOGNIZED', 403);
    }
  
    public function show(Request $request, Log $logs)
    {
        return new LogResource($logs);
    }

    public function getLogsPerCategoryTrendValues(Request $request, $category) {
        $default_start_date = date('Y-m-d', strtotime('-15 days', strtotime(date('Y-m-d'))));
        $default_end_date = date('Y-m-d', strtotime('+1 days', strtotime(date('Y-m-d'))));
    
        $period = new DatePeriod(
            new DateTime($default_start_date),
            new DateInterval('P1D'),
            new DateTime($default_end_date)
        );
    
        $data = [];

        $error_codes_id = ErrorCode::where('category_id', $category)->pluck('id');
    
        foreach($period as $day) {
            $formatted_date = $day->format('Y-m-d');
            $records = Log::whereDate('created_at', $formatted_date)
                ->where(function($log) use ($category, $error_codes_id) {
                    $log->where('category_id', $category)
                    ->orWhereIn('error_code_id', $error_codes_id);
                })
                ->get();

            array_push($data, $records->count());
        }
    
        return response($data);
    }

    public function getLogsPerAlikeTrendValues(Request $request, $id) {
        $default_start_date = date('Y-m-d', strtotime('-15 days', strtotime(date('Y-m-d'))));
        $default_end_date = date('Y-m-d', strtotime('+1 days', strtotime(date('Y-m-d'))));

        $log = Log::findOrFail($id);
    
        $period = new DatePeriod(
            new DateTime($default_start_date),
            new DateInterval('P1D'),
            new DateTime($default_end_date)
        );
    
        $data = [];

        foreach($period as $day) {
            $formatted_date = $day->format('Y-m-d');
            $records = Log::whereDate('created_at', $formatted_date)
                ->where('message', $log->message)
                ->where('client_id', $log->client_id)
                ->get();

            array_push($data, $records->count());
        }
    
        return response($data);
    }

    public function getLogsPerClientTrendValues(Request $request, $client) {
        $default_start_date = date('Y-m-d', strtotime('-15 days', strtotime(date('Y-m-d'))));
        $default_end_date = date('Y-m-d', strtotime('+1 days', strtotime(date('Y-m-d'))));

    
        $period = new DatePeriod(
            new DateTime($default_start_date),
            new DateInterval('P1D'),
            new DateTime($default_end_date)
        );
    
        $data = [];
    
        foreach($period as $day) {
            $formatted_date = $day->format('Y-m-d');
            $records = Log::whereDate('created_at', $formatted_date)
            ->where('client_id', $client)
            ->get();
            array_push($data, $records->count());
        }
    
        return response($data);
    }
  
    public function destroy($id) {
        $logs=Log::find($id);
        $logs->delete();
    }
}
