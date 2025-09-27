<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'email_alerts_receiver' => $this->email_alerts_receiver,
            'alert_when' => $this->alert_when,
            'allow_clients_to_add_receipients' => $this->allow_clients_to_add_receipients,
            'redmine_superadmin_access_key' => $this->redmine_superadmin_access_key,
            'redmine_project_id' => $this->redmine_project_id,
        ];
    }
}
