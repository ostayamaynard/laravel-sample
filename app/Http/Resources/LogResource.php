<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ClientResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ErrorCodeResource;

class LogResource extends JsonResource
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
            "id" => $this->id,
            "category_id" => $this->category_id,
            "client_id" => $this->client_id,
            "error_code_id"=> $this->error_code_id,
            "user_name"=> $this->user_name,
            "message"=> $this->message,
            "user_agent"=> $this->user_agent,
            "exception_trace"=> $this->exception_trace,
            "created_at"=> date('Y-m-d H:i:s', strtotime($this->created_at)),
            "client" => new ClientResource( $this->whenLoaded('client') ),
            "category" => new CategoryResource( $this->whenLoaded('category') ),
            "error_code" => new ErrorCodeResource( $this->whenLoaded('errorCode') ),
            "issue" => new IssueResource( $this->whenLoaded('issue') ),
            "issue_id" => $this->issue_id,
            "severity_id" => $this->severity_id,
            "redmine_url" => $this->redmine_url,
        ];
    }
}
