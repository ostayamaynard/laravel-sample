<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Http\Resources\SettingsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(): AnonymousResourceCollection
    {
        $settings = Settings::all();

        return SettingsResource::collection($settings);
    }

    /**
     * Show the form for creating a new resource.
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): SettingsResource
    {
        $settings = Settings::create($request->all());

        return new SettingsResource($settings);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function show($id): SettingsResource
    {
        $settings = Settings::find($id);

        return new SettingsResource($settings);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function edit(Settings $settings)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id): SettingsResource
    {
        $settings = Settings::findOrFail($id);

        $settings->update($request->all());

        return new SettingsResource($settings->refresh());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Settings  $settings
     * @return \Illuminate\Http\Response
     */
    public function destroy(Settings $settings)
    {
        //
    }

    public function getSettings(){
        $settings = Settings::firstOrFail();

        return new SettingsResource($settings);
    }

    public function updateSeverityAlerts(Request $request){
        $settings = Settings::first();
        
        $settings->email_alerts_receiver = $request->email_alerts_receiver;
        $settings->alert_when = $request->alert_when;
        $settings->allow_clients_to_add_receipients = $request->allow_clients_to_add_receipients;

        $settings->save();

        return new SettingsResource($settings);
    }

    public function updateRedmineIntegration(Request $request){
        $settings = Settings::first();
        
        $settings->redmine_superadmin_access_key = $request->redmine_superadmin_access_key ?? '';
        $settings->redmine_project_id = $request->redmine_project_id ?? '';

        $settings->save();

        return new SettingsResource($settings);
    }
}
