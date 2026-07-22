<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NuevaClave extends Model
{
    protected $table = 'NUEVA_CLAVE';
    protected $primaryKey = 'IDUSR';
    public $incrementing = false; // La PK es provista por la relación
    public $timestamps = false;

    protected $fillable = [
        'IDUSR',
        'AUTORIZACION',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'IDUSR', 'ID');
    }
}
