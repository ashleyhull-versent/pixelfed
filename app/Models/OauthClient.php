<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthClient extends Model
{
    protected $table = 'oauth_clients';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
