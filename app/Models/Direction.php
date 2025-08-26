<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Administrateur;

/**
 * App\Models\Direction
 *
 * @property int $id
 * @property string $nom_direction
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Administrateur> $administrateur
 * @property-read int|null $administrateur_count
 * @method static \Illuminate\Database\Eloquent\Builder|Direction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Direction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Direction query()
 * @method static \Illuminate\Database\Eloquent\Builder|Direction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Direction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Direction whereNomDirection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Direction whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Direction extends Model
{
    use HasFactory;
    protected $table = 'directions';
    protected $fillable = [
        'id',
        'nom_direction'
    ];

    public function administrateur()
    {
        return $this->hasMany(Administrateur::class, 'direction_id');
    }
}
