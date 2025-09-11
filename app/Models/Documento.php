<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Documento extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = 'documentos';
    protected $fillable = [
        'funcionario_id',
        'tipo_documento',
        'ruta',
        'aprobado',
        'observaciones',
        'fecha_emision',
        'numero_memorandum',
        'cargo_id',
        'tipo_area',
        'latitud',
        'longitud',
    ];

    protected $casts = [
        'aprobado' => 'boolean',
        'fecha_emision' => 'date',
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }
    
    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class);
    }
}
