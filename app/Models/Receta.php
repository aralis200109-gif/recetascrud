<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    /**
     * 🗄️ Tabla asociada (opcional si tu tabla es "recetas")
     */
    protected $table = 'recetas';

    /**
     * ✏️ Campos que se pueden llenar masivamente
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_id'
    ];

    /**
     * 🔗 RELACIÓN: una receta pertenece a un tipo
     */
    public function tipo()
    {
        return $this->belongsTo(TipoReceta::class, 'tipo_id');
    }
}
