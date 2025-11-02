<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'REVIEWS_ID';
    public $timestamps = false;

    protected $fillable = ['USER_ID', 'id', 'RATING', 'comment'];

    public function user()
    {
        return $this->belongsTo(User::class, 'USER_ID');
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class, 'id');
    }
}
