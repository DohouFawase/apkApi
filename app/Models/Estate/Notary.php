<?php

namespace App\Models\Estate;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Notary extends Model
{
    //
    protected $keyType = 'string';
    public $incrementing = false;
    protected $table = 'notaries';
}
