<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'USUARIOS';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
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

    // Indicar a Laravel Auth la columna exacta de la contraseña
    public function getAuthPassword()
    {
        return $this->CONTRASENA;
    }

    // --- Relaciones Pertenece A (FKs en USUARIOS) ---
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

    // --- Relaciones Tiene Muchos (Registros creados/asociados) ---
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
}
