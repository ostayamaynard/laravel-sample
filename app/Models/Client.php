<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;

class Client extends Model implements AuthenticatableContract
{
    use HasFactory, Authenticatable;

    protected $fillable = [
        'name',
        'api_token',
        'url',
        'information',
        'logo',
        'redmine_project_id',
        'severity_email_alerts_receiver'
    ];

    protected $hidden = array('api_token');

    /*
     * Register the media collections.
     *
     * @return void
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
    }

    /**
     * Get the course image URL.
     *
     * @return string
     */
    public function getImageAttribute()
    {
        return optional($this->getFirstMedia('logo'))->getUrl();
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_clients');
    }
}
