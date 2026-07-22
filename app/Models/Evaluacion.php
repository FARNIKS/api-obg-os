<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    protected $table = 'EVALUACIONES';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'FCREACION',
        'FMODIFICACION',
        'ID_USUARIO',
        'FINICIO',
        'FFIN',
        'ID_AUTOR',
        'ESTADO',
        'ID_LIDER',
    ];

    // Relaciones
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'ID_USUARIO', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'ID_AUTOR', 'ID');
    }

    public function lider()
    {
        return $this->belongsTo(Usuario::class, 'ID_LIDER', 'ID');
    }

    public function objetivos()
    {
        return $this->hasMany(Objetivo::class, 'ID_EVALUACION', 'ID');
    }

    public function valores()
    {
        return $this->hasMany(ValorEvaluacion::class, 'ID_EVALUACION', 'ID');
    }

    public function demq()
    {
        return $this->hasMany(DemqEvaluacion::class, 'ID_EVALUACION', 'ID');
    }

    public function mejen()
    {
        return $this->hasMany(MejenEvaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
