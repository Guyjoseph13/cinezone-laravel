<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projection extends Model
{
    use HasFactory;

    protected $fillable = ['film_id', 'salle_id', 'date_projection', 'heure_projection'];

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

}
