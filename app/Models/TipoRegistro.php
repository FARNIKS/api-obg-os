<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoRegistro extends Model
{
    protected $table = 'TIPOS_REGISTROS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
    ];

    public function estados()
    {
        return $this->hasMany(Estado::class, 'IDTREGISTRO', 'ID');
    }

    public function camposAdicionales()
    {
        return $this->hasMany(CampoAdicional::class, 'ID_TREGISTRO', 'ID');
    }
}
