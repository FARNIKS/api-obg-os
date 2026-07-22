<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampoAdicional extends Model
{
    protected $table = 'CAMPOS_ADICIONALES';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
        'DESCRIPCION',
        'ID_TREGISTRO',
        'HTMLNAMEID',
        'ESTADO',
        'TDATO',
        'OBLIGATORIO',
        'HTMLICON',
    ];

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'ID_TREGISTRO', 'ID');
    }

    public function datos()
    {
        return $this->hasMany(DatoAdicional::class, 'ID_CAMPO', 'ID');
    }

    public function historicos()
    {
        return $this->hasMany(Historico::class, 'ID_CAMPO', 'ID');
    }
}
