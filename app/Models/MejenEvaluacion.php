<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MejenEvaluacion extends Model
{
    protected $table = 'MEJEN_EVALUACION';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_EVALUACION',
        'MEJEN',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
