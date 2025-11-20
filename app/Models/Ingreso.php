<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
  use HasFactory;

  protected $fillable = ['producto_id', 'cantidad', 'costo_unitario', 'costo_total', 'proveedor_id', 'fecha_ingreso'];

  public function producto()
  {
    return $this->belongsTo(Producto::class);
  }

  public function proveedor()
  {
    return $this->belongsTo(Proveedor::class);
  }
}