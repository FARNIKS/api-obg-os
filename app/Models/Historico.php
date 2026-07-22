<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historico extends Model
{
    protected $table = 'HISTORICOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'ID_CAMPO',
        'ID_REGISTRO',
        'FCREACION',
        'ULTIMOVALOR',
        'NUEVO_VALOR',
        'ID_AUTOR',
    ];

    public function campo()
    {
        return $this->belongsTo(CampoAdicional::class, 'ID_CAMPO', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'ID_AUTOR', 'ID');
    }
}
