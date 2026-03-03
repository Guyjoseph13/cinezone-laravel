<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Film;

class Categorie extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nom'];
    public function films()
{
    return $this->hasMany(Film::class);
}
}
