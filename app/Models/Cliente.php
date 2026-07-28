<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'CLIENTES';
    protected $primaryKey = 'ID';

    public $incrementing = false;

    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'NOMBRE',
        'ID_PAIS',
        'CONTACTO',
        'PUESTO',
        'CELULAR',
        'TELOFICINA',
        'CORREO',
        'ID_SUP',
        'OBSERVACION',
        'ESTADO',
    ];
    protected $attributes = [
        'ESTADO' => 1,
    ];
    protected $casts = [
        'ESTADO' => 'boolean',
    ];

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
    public function pais()
    {
        return $this->belongsTo(Pais::class, 'ID_PAIS', 'ID');
    }

    public function supervisor()
    {
        return $this->belongsTo(Usuario::class, 'ID_SUP', 'ID');
    }

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'ID_CLIENTE', 'ID');
    }
}
