<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'category_id',
        'description'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
