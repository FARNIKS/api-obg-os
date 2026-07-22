<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adjunto extends Model
{
    protected $table = 'ADJUNTOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'IDREGISTRO',
        'TREGISTRO',
        'ADDNAME',
        'ADDSIZE',
        'FCREACION',
        'IDAUTOR',
        'EXT',
        'ESPUBLICO',
        'RUTA',
        'RUTAURL',
        'IDGUID',
    ];

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'TREGISTRO', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'IDAUTOR', 'ID');
    }
}
