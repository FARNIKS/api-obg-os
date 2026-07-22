<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Correo extends Model
{
    protected $table = 'CORREOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ESTADO',
        'ASUNTO',
        'CUERPO',
        'DE',
        'PARA',
        'CC',
        'BCC',
        'FENVIO',
    ];

    public function tiposRegistro()
    {
        return $this->belongsToMany(
            TipoRegistro::class,
            'REL_CORREOS_TREG',
            'ID_CORREO',
            'TREGISTRO'
        )->withPivot('IDREGISTRO');
    }
}
