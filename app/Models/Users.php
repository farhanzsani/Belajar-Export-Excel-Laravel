<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'name',
        'email',
        'password'
    ];

    public function Data()
    {
        return $this->hasMany(Data::class, 'user_id');
    }
}
