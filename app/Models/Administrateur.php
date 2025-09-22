<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Models\Role;
use App\Models\Poste;
use App\Models\Direction;
use App\Models\AccesOffre;
use App\Models\Offre;
use App\Models\Visiteur;

/**
 * App\Models\Administrateur
 *
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $password
 * @property int $role_id
 * @property int $poste_id
 * @property int $direction_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Direction $direction
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Offre> $offre
 * @property-read int|null $offre_count
 * @property-read Poste $poste
 * @property-read Role $role
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur query()
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereDirectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereNom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur wherePosteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur wherePrenom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Administrateur whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Administrateur extends Authenticatable
{
    use HasFactory;


    protected $table = 'administrateurs';
    protected $fillable = [
        'id',
        'nom',
        'prenom',
        'email',
        'password',
        'role_id',
        'poste_id',
        'direction_id',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

     public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function poste()
    {
        return $this->belongsTo(Poste::class, 'poste_id');
    }

    public function direction()
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    public function offre()
    {
        return $this->hasMany(Offre::class, 'administrateur_id');
    }

    public function accessOffre()
    {
        return $this->hasMany(AccesOffre::class, 'administrateur_id');
    }
}
