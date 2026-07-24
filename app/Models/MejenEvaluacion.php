<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MejenEvaluacion extends Model
{
    protected $table = 'MEJEN_EVALUACION';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function ($mejen) {
            if (!$mejen->ID) {
                $mejen->ID = (static::max('ID') ?? 0) + 1;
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
