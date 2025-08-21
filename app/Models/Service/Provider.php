<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Provider extends Model
{
    //
    use HasFactory,HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    public function serviceTypes()
    {
        return $this->belongsToMany(ServiceType::class, 'provider_services');
    }
}
