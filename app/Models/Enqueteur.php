<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Models\PostuleOffre;

/**
 * App\Models\Enqueteur
 *
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $password
 * @property string|null $date_de_naissance
 * @property string|null $photo
 * @property string|null $diplomes
 * @property string|null $experiences
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PostuleOffre> $postuleOffre
 * @property-read int|null $postule_offre_count
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur query()
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereDateDeNaissance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereDiplomes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereExperiences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereNom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur wherePrenom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Enqueteur whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Enqueteur extends Authenticatable
{
    use HasFactory;
    protected $table = 'enqueteurs';

    protected $fillable = [
        'id','nom', 'prenom', 
        'email', 'password', 
        'date_de_naissance', 
        'photo', 
        'diplomes', 
        'experiences'
    ];

    public function postuleOffre()
    {
        return $this->hasMany(PostuleOffre::class, 'enqueteur_id');
    }
}
