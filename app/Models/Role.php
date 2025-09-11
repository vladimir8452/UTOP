<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'nombre_rol',
        'descripcion'
    ];

    protected $dates = ['deleted_at'];

    public function usuarios()
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
