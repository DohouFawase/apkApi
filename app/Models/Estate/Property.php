<?php

namespace App\Models\Estate;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Property extends Model
{
    //
    use HasFactory,HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    
    protected $fillable = [
        'title',
        'description',
        'price',
        'for_sale',
        'for_rent',
        'rent_periodicity',
        'status',
        'owner_id',
        'full_address',
        'gps_coordinates',
    ]; 

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function parcelDetails()
    {
        return $this->hasOne(ParcelDetail::class);
    }

    public function housingDetails()
    {
        return $this->hasOne(HousingDetail::class);
    }

   
    public function photos()
    {
        return $this->hasMany(PropertyPhoto::class);
    }
}
