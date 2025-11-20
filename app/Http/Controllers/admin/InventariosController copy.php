<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Ingreso;
use App\Models\Egreso;
use Illuminate\Support\Facades\Auth;
class InventariosController extends Controller
{
  public function index()
  {
    $productos = Producto::all();
    return view('admin.inventarios.index', compact('productos'));
  }

  public function storeIngreso(Request $request)
  {
    $request->validate([
      'producto_id' => 'required|exists:productos,id',
      'cantidad' => 'required|integer|min:1',
      'costo_unitario' => 'required|numeric|min:0',
      'proveedor_id' => 'required|exists:proveedores,id',
    ]);

    $producto = Producto::findOrFail($request->producto_id);
    $producto->increment('stock', $request->cantidad);

    Ingreso::create($request->all());

    return redirect()->route('admin.inventarios.index')->with('success', 'Ingreso registrado correctamente');
  }

  public function storeEgreso(Request $request)
  {
    $request->validate([
      'producto_id' => 'required|exists:productos,id',
      'cantidad' => 'required|integer|min:1',
      'precio_venta' => 'required|numeric|min:0',
    ]);

    $producto = Producto::findOrFail($request->producto_id);
    if ($producto->stock < $request->cantidad) {
      return redirect()->route('admin.inventarios.index')->with('error', 'Stock insuficiente');
    }

    $producto->decrement('stock', $request->cantidad);
    Egreso::create($request->all());

    return redirect()->route('admin.inventarios.index')->with('success', 'Egreso registrado correctamente');
  }
}