<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\District;

/**
 * App\Models\Commune
 *
 * @property int $id
 * @property string $code_commune
 * @property string $commune
 * @property int $district_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read District|null $district
 * @method static \Illuminate\Database\Eloquent\Builder|Commune newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commune newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commune query()
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereCodeCommune($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereCommune($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereDistrictId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commune whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Commune extends Model
{
    use HasFactory;

    protected $table = 'communes';

    protected $fillable = ['id', 
    'code_commune', 'commune', 
    'district_id'];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }
}
