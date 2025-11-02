<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';         // your table name
    protected $primaryKey = 'USER_ID'; // your primary key
    public $timestamps = false;        // set to true if you have timestamps

    protected $fillable = ['NAME','PASSWORD'];

    protected $hidden = ['PASSWORD'];

    // Let Laravel know the password attribute name if you want:
    public function getAuthPassword()
    {
        return $this->PASSWORD;
    }
}
