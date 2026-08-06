<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemqEvaluacion extends Model
{
    protected $table = 'DEMQ_EVALUACION';
    protected $primaryKey = 'ID';

    // ⚠️ Desactiva el autoincremento automático de Eloquent
    public $incrementing = false;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($demq) {
            // Genera el ID global a mano si no viene establecido
            if (!$demq->ID) {
                $demq->ID = (static::max('ID') ?? 0) + 1;
            }

            // Calcula el consecutivo de ID_VAL_EVA para esta evaluación
            if (!$demq->ID_VAL_EVA) {
                $maxVal = static::where('ID_EVALUACION', $demq->ID_EVALUACION)->max('ID_VAL_EVA');
                $demq->ID_VAL_EVA = ($maxVal ?? 0) + 1;
            }
        });
    }

    protected $fillable = [
        'ID',
        'ID_EVALUACION',
        'DEMQ',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
