<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'ESTADOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
        'IDTREGISTRO',
    ];

    public function evaluaciones()
    {
        return $this->hasMany(Evaluacion::class, 'ESTADO', 'ID');
    }
}
