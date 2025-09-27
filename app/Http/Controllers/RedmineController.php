<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Log;
use App\Models\Issue;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CreateIssueRequest;


class RedmineController extends Controller
{
    public function projects() {

        $settings = Settings::first();

        if (!$settings || !$settings->redmine_superadmin_access_key) {
            return response('error', 400);
        }

        $headers = [
            'Accept' => 'application/json',
            'X-Redmine-API-Key' => $settings->redmine_superadmin_access_key,
        ];

        $path = config('redmine.api_url') . 'projects.json?limit=100';
        $response = Http::withHeaders($headers)->get($path);
        $data = json_decode($response->body(), true);

        if (!$data) {
            return response(['message' => 'Cannot connect to redmine'], 400);
        }

        return response()->json($data['projects']);
    }

    public function assignee($client_id) {

        $members = [];
        $endpoints;
        $settings = Settings::first();
        $client = Client::where('id', $client_id)->first();

        if (!$client) {
            return response('No client data', 400);
        }

        if (!$client->redmine_project_id) {
            return response('No redmine project id', 400);
        }

        if (!$settings || !$settings->redmine_superadmin_access_key) {
            return response('error', 400);
        }

        $headers = [
            'Accept' => 'application/json',
            'X-Redmine-API-Key' => $settings->redmine_superadmin_access_key
        ];

        if ($client->redmine_project_id) {
            $endpoints = 'projects/' . $client->redmine_project_id . '/memberships.json?limit=100';
        } else {
            $endpoints = 'users.json?limit=100';
        }
        $path = config('redmine.api_url') . $endpoints;
        $response = Http::withHeaders($headers)->get($path);
       
        if (empty($response['memberships'])) {
            return response(['message' => 'Cannot connect to redmine'], 400);
        }

        $memberships = $response['memberships'];
        $countMembers = count($memberships);

        for ($i = 0; $i < $countMembers; $i++) {
            $member = $memberships[$i];

            if (!empty($member['user'])) {
                array_push($members, $member['user']);
            }
        }

        return response()->json($members);
    }

    public function createRedmineIssue(CreateIssueRequest $request) {
            
        $settings = Settings::first();
        $log = Log::where('id', $request->log_id)->first();

        if (!$log) {
            return response()->json('No log data', 400);
        }

        $client = Client::where('id', $log->client_id)->first();
        $user = Auth::user();
        $project_id = $client->redmine_project_id;

        if (!$client) {
            return response()->json(["message" => 'No client data'], 400);
        }

        if (!$project_id) {
            if (!$settings->redmine_project_id) {
                return response()->json(["message" => 'No redmine project id'], 400);
            } else {
                $project_id = $settings->redmine_project_id; 
            }
        }

        if (!$user->redmine_api_key) {
            return response()->json(["message" => 'User logged in is not a redmine user'], 400);
        }

        if ($log->issue_id) {
            return response()->json(["message" => 'This error log has been subjected to an issue already.'], 400);
        } 

        # Add API key to the headers
        $headers = [
            'Accept' => 'application/json',
            'X-Redmine-API-Key' => $user->redmine_api_key
        ];

        $path = config('redmine.api_url') . 'issues.json';
        $description = $this->redmineDescriptionFormat($request->log_id);

        # Data for the new issue in redmine
        $response = Http::withHeaders($headers)->post($path, [
            'issue' => [
                'project_id' => (int)$project_id,
                'subject' => $request->subject,
                'description' => $description,
                'assigned_to_id' => (int)$request->assignee,
                'priority_id' => 2,
                'tracker_id' => 1,
                'due_date'  =>  $request->due_date,
                'estimated_hours' => (int)$request->hours,
                "custom_fields" => [
                    [
                        "id" => 1,
                        "value" => 1
                    ]
                ],
            ]
        ]);

        // Check if the request was successful
        if ($response->getStatusCode() == 201) {
            $response_data = json_decode($response->getBody(), true);
            $ticket_id = $response_data["issue"]["id"];

            # Data for issues table in centralized error
            $issue = [
                'ticket' => $ticket_id,
                'client_id' => $log->client_id,
                'subject' => $request->subject,
                'history' => json_encode([
                    [
                        'date' => date('Y-m-d H:i:s'),
                        'action' => 'created',
                    ]
                ]),
            ];

            $issue = Issue::create($issue);

            # Group all logs with the same title, category, and error_code together by issue ID
            Log::where('message', '=', $log->message)
                ->where('category_id', '=', $log->category_id)
                ->where('error_code_id', '=', $log->error_code_id)
                ->where('issue_id', '=', null)
                ->update([
                    'issue_id' => $issue->id,
                    'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                ]);

            return response()->json(
                array_merge(
                    ["message" => "Issue created successfully!", "ticket_id" => $ticket_id], 
                    $response->json()
                ),
                201
            );
        } else {
            return response()->json(['message' => 'Error while creating issue to redmine.'], $response->getStatusCode());
        }
    }
    
    public function redmineDescriptionFormat($log_id){

        $log = Log::with([
            'category',
            'client',
            'errorCode',
        ])
        ->where('id', $log_id)->first();

        $sameError = Log::where([
            ['category_id', $log->category_id],
            ['client_id', $log->client_id],
            ['error_code_id', $log->error_code_id]
        ])
        ->get()->toArray();

        $groupedByDate = [];
        $redmine = [];

        foreach($sameError as $group) {
            $dateCon = date_create($group['created_at']);
            $groupedByDate[date_format($dateCon,'Y-m-d')][] = $group;
        }

        foreach($groupedByDate as $index => $date) {
            $date = [
                'date' => $date[0]['created_at'],
                'count' => count($date),
                'username' => $date[0]['user_name']
            ];
            array_push($redmine, $date);
        }
        $output = "h1. %{color: #ff0000;}$log->message!%\n\n---\n\n";
        $output .= "h3. %{color: #ff6600;}DETAILS%\n\n";
        if ($log->category_id) {
            $output .= "CATEGORY: *" . $log->category->name . "*\n";
        }
        if ($log->error_code_id) {
            $output .= "ERROR CODE: *" . $log->errorCode->code . "*\n";
        }
        $output .= "CLIENT: *" . $log->client->name . "*\n";
        $output .= "LOG DATE: *" . $log->created_at . "*\n\n---\n\n";
        $output .= "h3. %{color: #ff6600;}USER AGENT%\n\n" . $log->user_agent . "\n\n---\n\n";
        $output .= "h3. %{color: #ff6600;}OCCURRENCE%\n\n";
        $output .= "|_. Date |_. Count |_. Username |\n";
        foreach ($redmine as $index=>$occurrences) {
            $date = date_create($occurrences['date']); 
            $output .= "| " . date_format($date,'Y-m-d') . " | " . $occurrences['count'] . " | " . $occurrences['username'] . " |\n";
        }
        if ($log->exception_trace) {
        $output .= "\n---\n\n";
        $output .= "h3. %{color: #ff6600;}EXCEPTION TRACE%\n\n" .$log->exception_trace ;
        }
        
        // return (string)$output; 
        // return str_replace("\n","",$output);
        // return str_replace("<br>", "",($output));
        return $output;
    }

    public function redmineIssue($issueId) {

        $redmine_issue = null;
        $settings = Settings::first();
        $db_issue = Issue::where('id', $issueId)->first();
        
        if (!$db_issue) {
            return response('No Issue data', 400);
        }

        if (!$db_issue->ticket) {
            return response('No ticket number', 400);
        }

        if (!$settings || !$settings->redmine_superadmin_access_key) {
            return response('error', 400);
        }

        $headers = [
            'Accept' => 'application/json',
            'X-Redmine-API-Key' => $settings->redmine_superadmin_access_key
        ];

        if (!$db_issue->id) {
            return response('Please specify an issue.', 400);
        }

        $path = config('redmine.api_url') . 'issues/' .$db_issue->ticket.'.json';
        $response = Http::withHeaders($headers)->get($path);
       
        if (empty($response['issue'])) {
            return response(['message' => 'Cannot connect to redmine'], 400);
        }

        $redmine_issue = $response['issue'];
        $history = ($db_issue->history) ? json_decode($db_issue->history, true) : [];

        # If Issue has been closed, check flag in issue then save history column
        if ($db_issue->isClosed_flag == false){
            $date = $redmine_issue['closed_on'];
            $search = array("T","Z");
            $replace = array(" ", " ");
            $closed_date =  (string)str_replace($search, $replace, $date);
            
            if (str_contains($redmine_issue['status']['name'], "Closed") || $redmine_issue['status']['is_closed']){
                $closed_param = [
                    "date" => $closed_date,
                    "action" => 'closed'
                ];
                
                $arr3 = [...$history, ...[$closed_param]];
                $db_issue->history = $arr3;
                $db_issue->isClosed_flag = true;
                $db_issue->save();
            }
        }

        # Retrieve Logs with the same issue Id
        $logs = Log::where('issue_id', $issueId)->get()->toArray();
        
        $logs_formatted = array_map(function($log) {
            return [
                'date' => date('Y-m-d', strtotime($log['created_at'])),
                'datetime' => date('Y-m-d H:i:s', strtotime($log['created_at'])),
                'time' => date('H:i:s', strtotime($log['created_at'])),
                'content' => $log
            ];
        }, $logs);

        $logs_grouped = collect($logs_formatted)->sortBy([['date','desc']])->groupBy('date')->toArray();
        
        $issue_history = [];
        foreach($history as $hk => $hv) {
            $issue_history[date('Y-m-d', strtotime($hv['date']))] = [
                'date' => date('Y-m-d', strtotime($hv['date'])),
                'datetime' => date('Y-m-d H:i:s', strtotime($hv['date'])),
                'time' => date('H:i:s', strtotime($hv['date'])),
                'content' => $hv['action']
            ];
        }
            
        $log_history = array_merge($logs_grouped, $issue_history);
        // $log_history_grouped = collect($log_history)
        //     ->sortBy([['date','desc']]) //sort log items before grouped
        //     ->groupBy('date') // group by date
        //     ->sortBy([['date','desc']]); //sort grouped items

        $redmine_issue['history'] = collect($log_history)->sortBy([['date','desc']]);

        return response()->json($redmine_issue);
    }
}
