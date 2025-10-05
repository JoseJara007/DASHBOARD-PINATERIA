<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormasPago extends Model
{
    protected $table = 'formas_pago';
    protected $primaryKey = 'id_pago';
    public $timestamps = false;

    protected $fillable = ['nombre_pago'];
}
