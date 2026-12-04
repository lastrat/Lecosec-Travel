<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteOverride extends Model
{
    protected $fillable = ['type', 'key', 'locale', 'value'];
}
