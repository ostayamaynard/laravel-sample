<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->logo,
            'url' => $this->url,
            'information' => $this->information,
            'redmine_project_id' => $this->redmine_project_id,
            'severity_email_alerts_receiver' => $this->severity_email_alerts_receiver
        ];
    }
}
