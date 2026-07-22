<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'ESTADOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
        'IDTREGISTRO',
    ];

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'IDTREGISTRO', 'ID');
    }

    // Transiciones de estado (Relación N:M consigo misma a través de REL_ESTADOS)
    public function estadosSiguientes()
    {
        return $this->belongsToMany(
            Estado::class,
            'REL_ESTADOS',
            'ID_EST_INI',
            'ID_EST_FIN'
        );
    }

    public function estadosAnteriores()
    {
        return $this->belongsToMany(
            Estado::class,
            'REL_ESTADOS',
            'ID_EST_FIN',
            'ID_EST_INI'
        );
    }
}
