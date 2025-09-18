<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Offre;
use App\Models\ReponseFormulaire;
use App\Models\Region;
use App\Models\District;
use App\Models\Commune;
use App\Models\Province;

/**
 * App\Models\QuestionFormulaire
 *
 * @property int $id
 * @property int $offre_id
 * @property string $label
 * @property string $type
 * @property bool $obligation
 * @property string|null $options
 * @property bool $all_regions
 * @property bool $all_districts
 * @property bool $all_communes
 * @property int|null $region_id
 * @property int|null $district_id
 * @property int|null $commune_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Commune|null $commune
 * @property-read District|null $district
 * @property-read mixed $options_array
 * @property-read Offre $offre
 * @property-read Region|null $region
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ReponseFormulaire> $reponseFormulaire
 * @property-read int|null $reponse_formulaire_count
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereAllCommunes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereAllDistricts($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereAllRegions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereCommuneId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereObligation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereOffreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereOptions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereRegionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionFormulaire whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class QuestionFormulaire extends Model
{
    use HasFactory;
    protected $table = 'questions_formulaires';
    protected $fillable = [
        'id','offre_id', 'label', 'type', 'obligation',  'options', 'conditional_options', 'sub_fields',
        'all_regions',
        'region_id',
        'all_districts',
        'district_id',
        'all_communes',
        'commune_id',
    ];

    protected $casts = [
        'obligation'    => 'boolean',
        'all_regions'   => 'boolean',
        'all_districts' => 'boolean',
        'all_communes'  => 'boolean',
        'conditional_options' => 'array',
        'sub_fields' => 'array',
    ];

    public function getConditionalOptionsArrayAttribute()
    {
        return $this->conditional_options ?
            (is_string($this->conditional_options) ?
                json_decode($this->conditional_options, true) :
                $this->conditional_options
            ) : [];
    }

    public function getOptionsArrayAttribute()
    {
        return $this->options ? explode('|', $this->options) : [];
    }

    public function offre()
    {
        return $this->belongsTo(Offre::class);
    }

    public function reponseFormulaire()
    {
        return $this->hasMany(ReponseFormulaire::class, 'question_id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

}
