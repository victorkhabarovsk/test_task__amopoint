<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class FeedItem extends Model
{
    protected $fillable = ['custom_uri', 'title', 'published_at'];
}
