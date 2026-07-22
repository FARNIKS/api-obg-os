<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatoAdicional extends Model
{
    protected $table = 'DATOS_ADICIONALES';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_CAMPO',
        'ID_REGISTRO',
        'TEXTO',
        'NUMERO',
        'FECHA',
        'FMODIFICACION',
    ];

    public function campo()
    {
        return $this->belongsTo(CampoAdicional::class, 'ID_CAMPO', 'ID');
    }
}
