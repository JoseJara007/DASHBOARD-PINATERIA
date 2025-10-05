<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenesCompra extends Model
{
    use HasFactory;

    protected $table = 'ordenes_compras';
    protected $primaryKey = 'id_com';
    public $timestamps = false; // Si no tienes created_at y updated_at

    protected $fillable = [
        'fecha_orden',
        'descripcion',
        'monto',
        'cantidad',
        'fecha_entrada',
        'cod_producto_fk',
        'id_prove_fk'
    ];
}
