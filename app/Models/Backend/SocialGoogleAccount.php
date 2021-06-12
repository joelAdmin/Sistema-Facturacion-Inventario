<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class SocialGoogleAccount extends Model
{
    protected $fillable = ['user_id', 'provider_user_id', 'provider'];
    //provider_user_id
    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
