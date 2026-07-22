<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sysdiagram extends Model
{
    protected $table = 'sysdiagrams';
    protected $primaryKey = 'diagram_id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'principal_id',
        'version',
        'definition',
    ];
}
