<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemqEvaluacion extends Model
{
    protected $table = 'DEMQ_EVALUACION';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_EVALUACION',
        'DEMQ',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
