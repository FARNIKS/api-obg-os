<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $table = 'GRUPOS';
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

    //  AQUÍ ESTÁ LA DIFERENCIA: Agregamos el boot() automagico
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
        return $this->hasMany(Usuario::class, 'ID_GRUPO', 'ID');
    }
}
