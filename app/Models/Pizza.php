<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pizza extends Model
{
    protected $table = 'pizza';

    protected $primaryKey = 'name';
    protected $keyType = 'string';

    public $incrementing = true;
}