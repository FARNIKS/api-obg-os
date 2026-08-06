<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MejenEvaluacion extends Model
{
    protected $table = 'MEJEN_EVALUACION';
    protected $primaryKey = 'ID';

    // ⚠️ Desactiva el autoincremento automático de Eloquent
    public $incrementing = false;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($mejen) {
            // Genera el ID global a mano si no viene establecido
            if (!$mejen->ID) {
                $mejen->ID = (static::max('ID') ?? 0) + 1;
            }

            // Calcula el consecutivo de ID_VAL_EVA para esta evaluación
            if (!$mejen->ID_VAL_EVA) {
                $maxVal = static::where('ID_EVALUACION', $mejen->ID_EVALUACION)->max('ID_VAL_EVA');
                $mejen->ID_VAL_EVA = ($maxVal ?? 0) + 1;
            }
        });
    }

    protected $fillable = [
        'ID',
        'ID_EVALUACION',
        'MEJEN',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
