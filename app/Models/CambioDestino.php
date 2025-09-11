<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class CambioDestino extends Model
{
    use HasFactory;
    protected $table = 'cambio_destino';
    protected $fillable = [
        'funcionario_id',
        'unidad_destino',
        'fecha_destino',
        'destino_anterior',
        'activo'
    ];

    protected $casts = [
        'fecha_destino' => 'date',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }
}
