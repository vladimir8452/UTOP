<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Funcionario extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'funcionarios';
    protected $fillable = [
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'numero_carnet',
        'expedido',
        'sexo',
        'grado_jerarquico',
        'direccion',
        'numero_celular',
        'correo_electronico',
        'numero_escalafon',
        'numero_cuenta_bancaria',
        'estado_funcionario',
        'foto_perfil',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function cargos(): BelongsToMany
    {
        return $this->belongsToMany(Cargo::class, 'funcionario_cargos')
            ->withPivot('tipo_area')
            ->withTimestamps();
    }

    public function permisos(): HasMany
    {
        return $this->hasMany(Permiso::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    public function faltasDisciplinarias(): HasMany
    {
        return $this->hasMany(FaltaDisciplinaria::class);
    }

    public function comisiones(): HasMany
    {
        return $this->hasMany(Comision::class);
    }

    public function bajasMedicas(): HasMany
    {
        return $this->hasMany(BajaMedica::class);
    }

    public function sanciones(): HasMany
    {
        return $this->hasMany(Sancion::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function cambiosDestino(): HasMany
    {
        return $this->hasMany(CambioDestino::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->primer_nombre} {$this->segundo_nombre} {$this->primer_apellido} {$this->segundo_apellido}");
    }
}
