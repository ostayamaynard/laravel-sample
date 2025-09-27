<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientFormAddRequest;
use App\Http\Requests\ClientFormRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Hash;
use Auth;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->user_type == "SUPERADMIN") {
            $clients = Client::all();
        } else {
            $clients = $user->clients()->get();
        }

        return ClientResource::collection($clients);
    }

    public function show(Request $request, $id)
    {
        $client = Client::find($id);
        return new ClientResource($client);
    }

    public function store(ClientFormAddRequest $request)
    {
        
        if ($request->logo) {
            $path = storage_path('uploads/clients');
            $logoName = strtotime(date('YmdHis')) . '.' . $request->logo->getClientOriginalExtension();
            Storage::makeDirectory($path);
            $request->logo->move($path, $logoName);
    
            $client = Client::create([
                'name' => $request->name,
                'api_token' => Str::random(45),
                'logo' => $logoName,
                'url' => $request->url,
                'information' => $request->information,
                'redmine_project_id' => $request->redmine_project_id,
                'severity_email_alerts_receiver' => $request->severity_email_alerts_receiver,
            ]);
        }
        
        if (!$request->logo) {
            $client = Client::create([
                'name' => $request->name,
                'api_token' => Str::random(45),
                'logo' => $request->logo,
                'url' => $request->url,
                'information' => $request->information,
                'redmine_project_id' => $request->redmine_project_id,
                'severity_email_alerts_receiver' => $request->severity_email_alerts_receiver,
            ]);
        }

        return new ClientResource($client);
    }
    
    public function update(ClientFormRequest $request, $id)
    {
        $client = Client::find($id);

        $path = storage_path('uploads/clients/');

        if($request->hasFile('logo')){
            $file_old = $path.$client->logo;
            if (file_exists($file_old) && $client->logo && ($client->logo != $request->logo)) {
                unlink($file_old);
            }

            $logo = $request->logo;
            $logoName = strtotime(date('YmdHis')) . '.' . $logo->getClientOriginalExtension();
            $logo->move($path, $logoName);
            $client->logo = $logoName;
        }
        else if (!$request->hasFile('logo')) {
            $client->logo = $request->logo;
        }
        
        $client->name = $request->input('name');
        $client->url = $request->input('url');
        $client->information = $request->input('information');
        $client->redmine_project_id = $request->input('redmine_project_id');
        $client->severity_email_alerts_receiver = $request->input('severity_email_alerts_receiver');
        $client->save();

        return new ClientResource($client);
    }

    public function showApi(Request $request, Client $client) {
        $request->validate([
            'password' => 'required'
        ]);

        $check = Hash::check($request->input('password'), Auth::user()->password);

        if ($check) {
            return response()->json($client->api_token);
        } else {
            return response(['error' => 'Wrong password'], 403);
        }
    }
}
