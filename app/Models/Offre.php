<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\QuestionFormulaire;
use App\Models\Administrateur;
use App\Models\PostuleOffre;
use App\Models\AccesOffre;
use App\Models\Visiteur;

/**
 * App\Models\Offre
 *
 * @property int $id
 * @property string $nom_enquete
 * @property string $details_enquete
 * @property string|null $date_debut
 * @property string|null $date_limite
 * @property int $administrateur_id
 * @property string $status_offre
 * @property string $priorite
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, AccesOffre> $accesOffre
 * @property-read int|null $acces_offre_count
 * @property-read Administrateur $administrateur
 * @property-read \Illuminate\Database\Eloquent\Collection<int, PostuleOffre> $postuleOffre
 * @property-read int|null $postule_offre_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, QuestionFormulaire> $questionFormulaire
 * @property-read int|null $question_formulaire_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Visiteur> $visiteur
 * @property-read int|null $visiteur_count
 * @method static \Illuminate\Database\Eloquent\Builder|Offre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Offre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Offre query()
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereAdministrateurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereDateDebut($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereDateLimite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereDetailsEnquete($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereNomEnquete($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre wherePriorite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereStatusOffre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Offre whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Offre extends Model
{
    use HasFactory;
     protected $table = 'offres';

    protected $fillable = [
        'id','nom_enquete', 'details_enquete', 
        'date_debut', 'date_limite', 
        'administrateur_id', 'status_offre', 'priorite'
    ];

    public function administrateur()
    {
        return $this->belongsTo(Administrateur::class);
    }

    public function questionFormulaire()
    {
        return $this->hasMany(QuestionFormulaire::class, 'offre_id');
    }

    public function postuleOffre()
    {
        return $this->hasMany(PostuleOffre::class, 'offre_id');
    }

    public function accesOffre()
    {
        return $this->hasMany(AccesOffre::class, 'offre_id');
    }

    public function visiteur()
    {
        return $this->hasMany(Visiteur::class, 'offre_id');
    }
}
