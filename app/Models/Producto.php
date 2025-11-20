<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'categoria_id',
        'marca_id',
        'proveedor_id' // Asegúrate de que este campo exista en tu tabla productos
    ];
    //relacion uno a muchos Producto-Categoria(inversa)
    public function categoria()
    {
        return $this->belongsTo('App\Models\Categoria');
    }

    //relacion uno a muchos Producto-Marca(inversa)
    public function marca()
    {
        return $this->belongsTo('App\Models\Marca');
    }


    public function carritos()
    {
        return $this->belongsToMany(Carrito::class, 'detalle_carritos')
                    ->withPivot(['cantidad'])
                    ->withTimestamps();
    }

  // App\Models\Producto.php
  public function detalles_producto()
  {
    return $this->hasMany(detalle_productos::class);
  }
  public function ingresos()
  {
    return $this->hasMany(Ingreso::class);
  }

  // 📌 Relación Producto-Egreso (uno a muchos)
  public function egresos()
  {
    return $this->hasMany(Egreso::class);
  }

  // Relación con Proveedor
  public function proveedor()
  {
    return $this->belongsTo(Proveedor::class, 'proveedor_id', 'id');
  }

}