<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thing extends Model
{
    protected $fillable = ['name', 'description', 'wrnt', 'master'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'master');
    }

    public function usings()
    {
        return $this->hasMany(Using::class);
    }
}
