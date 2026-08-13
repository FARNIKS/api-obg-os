<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Evaluacion extends Model
{
    protected $table = 'EVALUACIONES';
    protected $primaryKey = 'ID';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'ID_USUARIO',
        'ID_LIDER',
        'ID_AUTOR',
        'FINICIO',
        'FFIN',
        'FCREACION',
        'FMODIFICACION',
        'ESTADO',
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array
     */
    protected $casts = [
        'ESTADO' => 'integer', // O 'string' dependiendo de tu BD, ajusta si es booleano o entero.
        'FINICIO' => 'datetime:Y-m-d H:i:s',
        'FFIN' => 'datetime:Y-m-d H:i:s',
        'FCREACION' => 'datetime:Y-m-d H:i:s',
        'FMODIFICACION' => 'datetime:Y-m-d H:i:s',
    ];

    protected static function booted(): void
    {
        static::creating(function ($evaluacion) {
            $lastId = DB::table('EVALUACIONES')->max('ID') ?? 0;
            $evaluacion->ID = $lastId + 1;

            $evaluacion->FCREACION = now()->format('Y-m-d H:i:s');
            $evaluacion->FMODIFICACION = now()->format('Y-m-d H:i:s');
        });

        static::updating(function ($evaluacion) {
            $evaluacion->FMODIFICACION = now()->format('Y-m-d H:i:s');
        });
    }

    // Relaciones

    public function estadoModel()
    {
        return $this->belongsTo(Estado::class, 'ESTADO', 'ID');
    }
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
    public function valoresEvaluacion()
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
