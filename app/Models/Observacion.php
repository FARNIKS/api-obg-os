<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Observacion extends Model
{
    protected $table = 'OBSERVACIONES';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'DESCRIPCION',
        'FCREACION',
        'ID_AUTOR',
        'ID_REGISTRO',
        'ID_TREGISTRO',
    ];

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'ID_AUTOR', 'ID');
    }

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'ID_TREGISTRO', 'ID');
    }
}
