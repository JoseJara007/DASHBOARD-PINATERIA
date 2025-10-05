<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $table = 'movimientos';
    protected $primaryKey = 'id_mov';
    public $timestamps = false; // Si no tienes campos created_at y updated_at

    protected $fillable = [
        'tipo',
        'fecha',
        'cantidad',
        'descripcion',
        'estado',
        'cod_producto_fk'
    ];

    // Relación con Producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'cod_producto_fk', 'cod_producto');
    }
}
