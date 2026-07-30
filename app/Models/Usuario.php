<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'USUARIOS';
    protected $primaryKey = 'ID';

    // SQL Server no maneja autonumérico en esta tabla
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    // Casteo directo de tipos para Carbon y Booleano
    protected $casts = [
        'FINGRESO'    => 'date',
        'FNACIMIENTO' => 'date',
        'ESTADO'      => 'boolean',
    ];

    protected $fillable = [
        'ID',
        'NOMBRE',
        'APELLIDO1',
        'APELLIDO2',
        'CORREO',
        'CEDULA',
        'ID_PUESTO',
        'ID_PAIS',
        'ID_LIDER',
        'ESTADO',
        'CONTRASENA',
        'ALIAS',
        'TACCESO',
        'ID_CLIENTE',
        'CORREOPER',
        'SEXO',
        'ESTATUS',
        'ID_GRUPO',
        'CELULAR',
        'TELOFICINA',
        'HORARIO',
        'DIROFICINA',
        'TELCASA',
        'TELEMERG',
        'DIRCASA',
        'FINGRESO',
        'FNACIMIENTO',
        'PADRES',
        'PERVISITA',
        'USRSDK',
        'PERSONLIDHP',
        'PERSONEMAILHP',
        'PLACAVEHICULO'
    ];

    protected $hidden = [
        'CONTRASENA',
    ];

    protected $attributes = [
        'ESTADO' => 1,
    ];

    /**
     * Auto-incrementar ID al crear si no viene definido
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->ID)) {
                $model->ID = self::max('ID') + 1;
            }
        });
    }

    public function esAdmin(): bool
    {
        return (int)$this->ID_PUESTO === 1;
    }

    public function tieneRol(array ...$roles): bool
    {
        $rolActual = $this->esAdmin() ? 'admin' : 'usuario';

        if (in_array('evaluador', $roles) && $this->subordinados()->exists()) {
            return true;
        }

        return in_array($rolActual, $roles);
    }

    public function getAuthPassword()
    {
        return $this->CONTRASENA;
    }

    // --- Relaciones Pertenece A ---
    public function puesto()
    {
        return $this->belongsTo(Puesto::class, 'ID_PUESTO', 'ID');
    }

    public function pais()
    {
        return $this->belongsTo(Pais::class, 'ID_PAIS', 'ID');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'ID_GRUPO', 'ID');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'ID_CLIENTE', 'ID');
    }

    public function lider()
    {
        return $this->belongsTo(Usuario::class, 'ID_LIDER', 'ID');
    }

    // --- Relaciones Tiene Muchos ---
    public function subordinados()
    {
        return $this->hasMany(Usuario::class, 'ID_LIDER', 'ID');
    }

    public function clientesSupervisados()
    {
        return $this->hasMany(Cliente::class, 'ID_SUP', 'ID');
    }

    public function nuevaClave()
    {
        return $this->hasOne(NuevaClave::class, 'IDUSR', 'ID');
    }

    public function evaluaciones()
    {
        return $this->hasMany(Evaluacion::class, 'ID_USUARIO', 'ID');
    }

    public function evaluacionesCreadas()
    {
        return $this->hasMany(Evaluacion::class, 'ID_AUTOR', 'ID');
    }

    public function adjuntosSubidos()
    {
        return $this->hasMany(Adjunto::class, 'IDAUTOR', 'ID');
    }

    public function observacionesCreadas()
    {
        return $this->hasMany(Observacion::class, 'ID_AUTOR', 'ID');
    }

    public function historicos()
    {
        return $this->hasMany(Historico::class, 'ID_AUTOR', 'ID');
    }
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }
    public function adjuntos()
    {
        return $this->hasMany(Adjunto::class, 'IDAUTOR', 'ID');
    }
}
