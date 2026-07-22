<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objetivo extends Model
{
    protected $table = 'OBJETIVOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_EVALUACION',
        'DESCRIPCION',
        'FCREACION',
        'FMODIFICACION',
        'ID_AUTOR',
        'ESTADO',
        'METASESP',
        'ESTRATEGIAOBJ',
        'MEDIDAOBJ',
        'STATUSRMA',
        'IDOBJEVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'ID_AUTOR', 'ID');
    }
}
