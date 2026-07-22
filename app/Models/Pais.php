<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    protected $table = 'PAISES';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
        'ESTADO',
    ];

    // Relaciones
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'ID_PAIS', 'ID');
    }

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'ID_PAIS', 'ID');
    }
}
