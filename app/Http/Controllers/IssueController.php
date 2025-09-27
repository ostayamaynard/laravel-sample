<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Http\Requests\IssueRequest;
use App\Http\Requests\IssueFilterRequest;
use App\Http\Resources\IssueResource;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(IssueFilterRequest $request)
    {
        $user = Auth::user();
        $client_id = $request->has('client_id') ? $request->client_id : false;
        $order_by = $request->has('order_by') ? $request->order_by : 'desc';
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $search = $request->has('search') ? $request->search : null;

        if ($user->user_type == "SUPERADMIN") {
            $issues = Issue::with(['client']);
        } else {
            $client_ids = $user->clients()->pluck('client_id');
            $issues = Issue::whereIn('client_id', $client_ids)
            ->with(['client']);
        }

        $issues->when($client_id , function($client)  use ($client_id) {
            $client->where('client_id' ,$client_id );
        })
        ->when($search, function ($query) use ($search) {
            $query->where('subject', 'like', '%' . $search . '%');
        })
        ->orderBy('issues.id' , $order_by);

        if ($per_page != -1) {
            $issues = $issues->paginate($per_page);
        } else {
            $issues = $issues->paginate($issues->count());
        }

        return IssueResource::collection($issues);
    }

    /**
     * Show the form for creating a new resource.s
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreIssueRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(IssueRequest $request)
    {
        $issue = Issue::create($request->all());

        return new IssueResource($issue);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function show(Issue $issue)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function edit(Issue $issue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateIssueRequest  $request
     * @param  \App\Models\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function update(IssueRequest $request, Issue $issue)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Issue  $issue
     * @return \Illuminate\Http\Response
     */
    public function destroy(Issue $issue)
    {
        //
    }

    public function reOpenIssue($issueId){

        $db_issue = Issue::where('ticket', $issueId)->first();
        $user = Auth::user();

        if (!$db_issue) {
            return response()->json('No issue data', 400);
        }

        if (!$user->redmine_api_key) {
            return response()->json('User logged in is not a redmine user', 400);
        }

        # Add API key to the headers
        $headers = [
            'Accept' => 'application/json',
            'X-Redmine-API-Key' => $user->redmine_api_key
        ];

        $path = config('redmine.api_url') . 'issues/' .$issueId.'.json';
        # Data for the new issue in redmine
        $response = Http::withHeaders($headers)->put($path, [
            'issue' => [
                'status_id' => 1,
                'is_closed' => false,
                'updated_on' => Carbon::now()->format('Y-m-dTH:i:sZ'),
                'closed_on' => null
            ]
        ]);

        $path = config('redmine.api_url') . 'issues/' .$issueId.'.json';
        $response = Http::withHeaders($headers)->get($path);

        $response_data = $response->json();
        $status = $response_data['issue']['status']['is_closed'];

        # Check if the request was successful
        if (!$status) {
            // $response_data = json_decode($response->getBody(), true);
            $ticket_id = $response_data["issue"]["id"];

            # Data for issues table in centralized error
            $old_history = ($db_issue->history) ? json_decode($db_issue->history, true) : [];

            $new_history = [
                "date" => Carbon::now()->format('Y-m-d H:i:s'),
                "action" => 'reopen'
            ];
            
            $arr3 = [...$old_history, ...[$new_history]];
            $db_issue->history = $arr3;
            $db_issue->isClosed_flag = false;
            $db_issue->save();

            return response()->json(
                array_merge(
                    ["message" => "Issue created successfully!", "ticket_id" => $ticket_id], 
                    $response->json()
                ),
                201
            );
        } else {
            return response()->json('Failed to update issue. You are not allowed to update the status of the issue.', 401);
        }
    }
}
