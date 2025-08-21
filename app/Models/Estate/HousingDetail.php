<?php

namespace App\Models\Estate;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class HousingDetail extends Model
{
    //
    use HasUuids;
    
    protected $keyType = 'string';
    public $incrementing = false;


    protected $fillable = [
        'property_id',
        'bedrooms',
        'bathrooms',
        'furnished',
        'amenities',
        'security_deposit',
        'agency_fees',
        'utilities_included',
        'min_lease_months',
    ];


    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
