<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos'; // Nombre real de la tabla
    protected $primaryKey = 'cod_producto'; // Tu PK personalizada

    public $timestamps = false; // No usas created_at / updated_at

    protected $fillable = [
        'nombre',
        'descripcion',
        'cantidad',
        'precio',
        'stock',
        'estado',
        'costo_unitario',
        'id_categoria',
        'id_marca',
        'id_prove',
    ];

    // 🔗 Relaciones

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca', 'id_marca');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_prove', 'id_prove');
    }
}
