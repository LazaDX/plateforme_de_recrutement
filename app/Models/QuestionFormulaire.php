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

class QuestionFormulaire extends Model
{
    use HasFactory;
    protected $table = 'questions_formulaires';
    protected $fillable = [
<<<<<<< HEAD
        'id','offre_id', 
        'label', 'type', 'obligation',  
        'options', 'conditional_options',
=======
        'id','offre_id', 'label', 'type', 'obligation',  'options', 'conditional_options', 'sub_fields',
>>>>>>> 81b609f7cca9351fb4de70540eabef5a479117f6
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
