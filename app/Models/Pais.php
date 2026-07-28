<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    protected $table = 'PAISES';
    protected $primaryKey = 'ID';

    // Cambiar a false para que Laravel no asuma que SQL Server genera el ID automáticamente
    public $incrementing = false;

    protected $keyType = 'int';
    public $timestamps = false;

    // Asegúrate de incluir 'ID' en los campos permitidos
    protected $fillable = [
        'ID',
        'NOMBRE',
        'ESTADO',
    ];
    protected $attributes = [
        'ESTADO' => 1,
    ];
    protected $casts = [
        'ESTADO' => 'boolean',
    ];

    // Opcional: Puedes hacer que antes de crear un registro busque el ID máximo y le sume 1 automáticamente
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->ID)) {
                $model->ID = self::max('ID') + 1;
            }
        });
    }
}
