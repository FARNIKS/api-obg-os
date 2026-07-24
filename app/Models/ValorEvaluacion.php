<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValorEvaluacion extends Model
{
    protected $table = 'VALORES_EVALUACION';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($valor) {
            if (!$valor->ID) {
                $valor->ID = (static::max('ID') ?? 0) + 1;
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
