<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FaltaDisciplinaria extends Model
{
    use HasFactory;
    protected $table = 'faltas_disciplinarias';
    protected $fillable = [
        'descripcion',
        'fecha',
        'funcionario_id',
        'tipo_gravedad'
    ];

    protected $casts = [
        'fecha' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function funcionario(): BelongsTo
    {
        return $this->belongsTo(Funcionario::class);
    }
}
