<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model

{
    use HasFactory;

    protected $table = 'proveedores';
    protected $primaryKey = 'id_prove';
    public $timestamps = false;

    protected $fillable = ['nombre_proveedor', 'telefono', 'direccion', 'correo', 'estado'];

    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_prove', 'id_prove');
    }
}
