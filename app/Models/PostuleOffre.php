<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Offre;
use App\Models\Enqueteur;
use App\Models\ReponsesFormulaire;


/**
 * App\Models\PostuleOffre
 *
 * @property int $id
 * @property int $offre_id
 * @property int $enqueteur_id
 * @property string $date_postule
 * @property string $type_enqueteur
 * @property string $status_postule
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Enqueteur $enqueteur
 * @property-read Offre $offre
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ReponseFormulaire> $reponseFormulaire
 * @property-read int|null $reponse_formulaire_count
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre query()
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereDatePostule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereEnqueteurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereOffreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereStatusPostule($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereTypeEnqueteur($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PostuleOffre whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PostuleOffre extends Model
{
    use HasFactory;
    protected $table = 'postules_offres';

    protected $fillable = [
        'id','offre_id', 'enqueteur_id', 
        'date_postule', 'type_enqueteur', 
        'status_postule'
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function enqueteur()
    {
        return $this->belongsTo(Enqueteur::class);
    }

    public function reponseFormulaire()
    {
        return $this->hasMany(ReponseFormulaire::class, 'postule_offre_id');
    }
}
