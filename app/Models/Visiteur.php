<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Offre;

/**
 * App\Models\Visiteur
 *
 * @property int $id
 * @property int $offre_id
 * @property int $nombre_visiteurs
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Offre $offre
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur query()
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur whereNombreVisiteurs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur whereOffreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Visiteur whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Visiteur extends Model
{
    use HasFactory;
    protected $table = 'visiteurs';

    protected $fillable = [
        'id','offre_id', 'nombre_visiteurs'
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }
}
