<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Offre;
use App\Models\Administrateur;

/**
 * App\Models\AccesOffre
 *
 * @property int $id
 * @property int $offre_id
 * @property int $administrateur_id
 * @property int $etat
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Administrateur $administrateur
 * @property-read Offre $offre
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre query()
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereAdministrateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereEtat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereOffreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccesOffre whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AccesOffre extends Model
{
    use HasFactory;
    protected $table = 'acces_offres';

    protected $fillable = [
        'id','offre_id', 
        'administrateur_id', 'etat'
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }
}
