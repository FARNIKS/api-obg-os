<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    protected $table = 'PUESTOS';
    protected $primaryKey = 'ID';

    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'NOMBRE',
        'ESTADO',
        'IDAX',
    ];
    protected $attributes = [
        'ESTADO' => 1,
    ];
    protected $casts = [
        'ESTADO' => 'boolean',
    ];

    // Asignación automática del ID consecutivo antes de insertar
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->ID)) {
                $model->ID = self::max('ID') + 1;
            }
        });
    }

    // Relaciones
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'ID_PUESTO', 'ID');
    }
}
