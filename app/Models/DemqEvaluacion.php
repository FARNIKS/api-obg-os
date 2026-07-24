<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemqEvaluacion extends Model
{
    protected $table = 'DEMQ_EVALUACION';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($demq) {
            if (!$demq->ID) {
                $demq->ID = (static::max('ID') ?? 0) + 1;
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
