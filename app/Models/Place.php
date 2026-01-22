<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = ['name', 'description', 'repair', 'work'];

    public function usings()
    {
        return $this->hasMany(Using::class);
    }
}
