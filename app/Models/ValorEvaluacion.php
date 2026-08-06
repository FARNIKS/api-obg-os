<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValorEvaluacion extends Model
{
    protected $table = 'VALORES_EVALUACION';
    protected $primaryKey = 'ID';

    // Desactiva el autoincremento automático de Eloquent
    public $incrementing = false;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($valor) {
            // Genera el ID global a mano si no viene establecido
            if (!$valor->ID) {
                $valor->ID = (static::max('ID') ?? 0) + 1;
            }

            // Calcula el consecutivo de ID_VAL_EVA para esta evaluación si no se envía
            if (!$valor->ID_VAL_EVA) {
                $maxVal = static::where('ID_EVALUACION', $valor->ID_EVALUACION)->max('ID_VAL_EVA');
                $valor->ID_VAL_EVA = ($maxVal ?? 0) + 1;
            }
        });
    }

    protected $fillable = [
        'ID',
        'ID_EVALUACION',
        'VALOR',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
