<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    // Les colonnes qui peuvent être assignées en masse
    protected $fillable = [
        'titre',
        'categorie_id',
        'salle_id',
        'duree',
        'image',
        'synopsis',
        'trailer_url',
    ];

    /**
     * Relation avec la catégorie.
     * Un film appartient à une catégorie.
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec la salle.
     * Un film est projeté dans une salle.
     */
    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    public function projections()
{
    return $this->hasMany(Projection::class);
}

}
