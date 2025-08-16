<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'about_us',
        'about_us_image',
        'join_team_link',
        'app_android_link',
        'app_android_image',
        'app_ios_link',
        'app_ios_image',
        'email',
        'phone',
        'facebook',
        'instagram',
        'twitter',
        'youtube',
    ];
}
