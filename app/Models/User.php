<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes, HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'nombre_usuario',
        'password',
        'funcionario_id',
        'role_id',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $dates = ['deleted_at'];

    // Relaciones
    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Helpers
    public function isSuperadministrador()
    {
        return $this->role->nombre_rol === 'Superadministrador';
    }

    public function isAdministrador()
    {
        return $this->role->nombre_rol === 'Administrador';
    }

    public function isUsuario()
    {
        return $this->role->nombre_rol === 'Usuario';
    }

    public function getEmailForPasswordReset()
    {
        return $this->funcionario->correo_electronico ?? $this->nombre_usuario . '@utop.com';
    }
}
