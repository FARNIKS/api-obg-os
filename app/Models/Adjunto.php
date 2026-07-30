<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adjunto extends Model
{
    protected $table = 'ADJUNTOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    public $incrementing = false;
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
    protected static function boot()
    {
        parent::boot();

        // Antes de insertar un nuevo registro, calcula el ID consecutivo
        static::creating(function ($model) {
            if (empty($model->ID)) {
                $maxId = static::max('ID') ?? 0;
                $model->ID = $maxId + 1;
            }
        });
    }
    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'TREGISTRO', 'ID');
    }

    public function autor()
    {
        return $this->belongsTo(Usuario::class, 'IDAUTOR', 'ID');
    }
}
