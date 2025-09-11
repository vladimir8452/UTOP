<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cargo extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'cargos';
    protected $fillable = [
        'nombre_cargo',
        'descripcion'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function funcionarios(): BelongsToMany
    {
        return $this->belongsToMany(Funcionario::class, 'funcionario_cargos')
            ->withPivot('tipo_area')
            ->withTimestamps();
    }
}
