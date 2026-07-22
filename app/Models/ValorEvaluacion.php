<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValorEvaluacion extends Model
{
    protected $table = 'VALORES_EVALUACION';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_EVALUACION',
        'VALOR',
        'ID_VAL_EVA',
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'ID_EVALUACION', 'ID');
    }
}
