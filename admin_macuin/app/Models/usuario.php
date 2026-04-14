<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';          // Nombre de la tabla en BD
    protected $primaryKey = 'id';

    // Los campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre', 'correo', 'contrasena', 'rol_id', 'tipo_cliente_id', 'activo', 'telefono'
    ];

    // Ocultar campos sensibles
    protected $hidden = [
        'contrasena', 'remember_token',
    ];

    // Nombre del campo de correo (para autenticación)
    public function getAuthIdentifierName()
    {
        return 'correo';   // ← IMPORTANTE: Usamos 'correo' en lugar de 'email'
    }

    // Nombre del campo de contraseña
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}