<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'capacite', 'type_ecran', 'sonorisation'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }
    public function projections()
{
    return $this->hasMany(Projection::class);
}
}
