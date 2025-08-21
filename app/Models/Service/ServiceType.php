<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ServiceType extends Model
{
    //
    use HasFactory,HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;


    public function providers()
    {
        return $this->belongsToMany(Provider::class, 'provider_services');
    }
}
