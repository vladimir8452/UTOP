<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FuncionarioCargo extends Pivot
{
    use HasFactory;
    
    protected $table = 'funcionario_cargos';

    protected $fillable = [
    'funcionario_id',
    'cargo_id',
    'tipo_area'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public $incrementing = true;
    public $timestamps = true;

    // Relaciones
    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function cargo(): BelongsTo
    {
        // Include soft-deleted cargos so the assignment still shows the cargo name
        return $this->belongsTo(Cargo::class)->withTrashed();
    }
}
