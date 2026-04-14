<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usu.usuarios';
    protected $primaryKey = 'id';
    protected $rememberTokenName = null;

    protected $fillable = [
        'nombre', 'correo', 'contrasena', 'rol_id', 'tipo_cliente_id', 'activo', 'telefono'
    ];

    protected $hidden = [
        'contrasena',
    ];

    public function getAuthIdentifierName()
    {
        return 'correo';
    }

    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}