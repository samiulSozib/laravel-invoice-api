<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shops extends Model
{
    //

    protected $fillable = [
        'name',
        'phone_number_1',
        'phone_number_2',
        'address',
        'logo',
        'website',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
