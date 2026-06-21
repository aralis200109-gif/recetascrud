<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoReceta extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    // 🔥 un tipo tiene muchas recetas
    public function recetas()
    {
        return $this->hasMany(Receta::class, 'tipo_id');
    }
}
