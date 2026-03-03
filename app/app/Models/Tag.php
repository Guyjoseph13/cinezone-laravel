<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['nom'];
    public function films()
{
    return $this->belongsToMany(Film::class);
}
}
