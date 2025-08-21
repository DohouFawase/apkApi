<?php

namespace App\Models\Estate;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PropertyPhoto extends Model
{
    //
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'property_id',
        'url',
        'is_primary',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

}
