<?php

namespace App\Models\Estate;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ParcelDetail extends Model
{
    //
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    protected $fillable = [
        'property_id',
        'area_sqm',
        'land_title_number',
        'land_title_date',
        'approved_lot_plan',
        'boundary_markers_exist',
    ];


  
}
