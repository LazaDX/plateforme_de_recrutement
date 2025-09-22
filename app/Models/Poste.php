<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Administrateur;

/**
 * App\Models\Poste
 *
 * @property int $id
 * @property string $nom_poste
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Administrateur> $administrateur
 * @property-read int|null $administrateur_count
 * @method static \Illuminate\Database\Eloquent\Builder|Poste newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Poste newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Poste query()
 * @method static \Illuminate\Database\Eloquent\Builder|Poste whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Poste whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Poste whereNomPoste($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Poste whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Poste extends Model
{
    use HasFactory;
    protected $table = 'postes';
    protected $fillable = [
        'id',
        'nom_poste'
    ];

    public function administrateur()
    {
        return $this->hasMany(Administrateur::class, 'poste_id');
    }
}
