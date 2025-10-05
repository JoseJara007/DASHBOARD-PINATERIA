<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallesVenta extends Model
{
    protected $table = 'detalles_ventas';
    protected $primaryKey = 'id_detalle_venta';
    public $timestamps = false;

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'id_vent_fk', 'id_vent');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'cod_producto_fk', 'cod_producto');
    }
}
