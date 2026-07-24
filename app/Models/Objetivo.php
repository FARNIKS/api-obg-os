<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objetivo extends Model
{
    protected $table = 'OBJETIVOS';
    protected $primaryKey = 'ID';
    public $incrementing = false;
    public $timestamps = false;

    // Asegura que Eloquent gestione estas columnas como instancias de Carbon / Datetime
    protected $casts = [
        'FCREACION' => 'datetime',
        'FMODIFICACION' => 'datetime',
    ];

    protected $fillable = [
        'ID',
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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // ID incremental
            if (!$model->ID) {
                $maxId = static::max('ID');
                $model->ID = $maxId ? $maxId + 1 : 1;
            }

            // Fecha de creación
            if (!$model->FCREACION) {
                $model->FCREACION = now();
            }

            // Estado por defecto (1) si no se especifica
            if (is_null($model->ESTADO)) {
                $model->ESTADO = 1;
            }
        });
    }

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'ID_AUTOR', 'ID');
    }
}
