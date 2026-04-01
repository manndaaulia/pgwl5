<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pointsModel extends Model
{
    protected $table = 'points';
    protected $fillable = ['name', 'description', 'geom', 'image'];
}
