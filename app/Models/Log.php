<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Client;
use App\Models\ErrorCode;
use App\Models\Severity;
use App\Models\Issue;
use Illuminate\Support\Facades\Config;

class Log extends Model
{
    use HasFactory;

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }
    
    public function errorCode(){
        return $this->belongsTo(ErrorCode::class);
    }

    public function logSeverity(){
        return $this->hasOne(Severity::class);
    }

    public function issue(){
        return $this->belongsTo(Issue::class);
    }

    protected $appends = [
        'redmine_url',
    ];

    protected $guarded = [
        'redmine_url',
    ];

    public function getRedmineURLAttribute(){
        $redmine_url = Config::get('redmine.api_url');
        if ($this->issue_id && isset($this->issue->ticket)) {
            return ($redmine_url . 'issues/' . $this->issue->ticket);
        } else {
            return null;
        }
    }
}
