<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Ingreso;
use App\Models\Egreso;
use App\Models\Bitacora;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class InventariosController extends Controller
{
  public function index()
  {
    $productos = Producto::with('proveedor')
      ->select('productos.*')
      ->selectSub(function ($query) {
        $query->selectRaw('COALESCE(SUM(cantidad), 0)')
          ->from('ingresos')
          ->whereColumn('ingresos.producto_id', 'productos.id');
      }, 'ingresos')
      ->selectSub(function ($query) {
        $query->selectRaw('COALESCE(SUM(cantidad), 0)')
          ->from('egresos')
          ->whereColumn('egresos.producto_id', 'productos.id');
      }, 'egresos')
      ->addSelect(DB::raw('productos.stock as cantidad_inicial'))
      ->addSelect(DB::raw('(productos.stock + COALESCE((SELECT SUM(cantidad) FROM ingresos WHERE ingresos.producto_id = productos.id), 0) - 
                                      COALESCE((SELECT SUM(cantidad) FROM egresos WHERE egresos.producto_id = productos.id), 0)) AS stock_final'))
      ->get();

    $proveedores = Proveedor::all();

    return view('admin.inventarios.index', compact('productos', 'proveedores'));
  }

  public function storeIngreso(Request $request)
  {
    $request->validate([
      'producto_id' => 'required|exists:productos,id',
      'cantidad' => 'required|integer|min:1',
      'costo_unitario' => 'required|numeric|min:0',
      'proveedor_id' => 'required|exists:proveedores,id',
    ]);

    DB::transaction(function () use ($request) {
      $producto = Producto::findOrFail($request->producto_id);
      $producto->increment('stock', $request->cantidad);

      Ingreso::create($request->all());
      Bitacora::create([
        'usuario' => Auth::user()->name,
        'accion' => "Ingreso de {$request->cantidad} unidades al producto {$producto->nombre}",
      ]);
    });

    return redirect()->route('admin.inventarios.index')->with('success', 'Ingreso registrado correctamente.');
  }

  public function storeEgreso(Request $request)
  {
    $request->validate([
      'producto_id' => 'required|exists:productos,id',
      'cantidad' => 'required|integer|min:1',
      'precio_venta' => 'required|numeric|min:0',
    ]);

    return DB::transaction(function () use ($request) {
      $producto = Producto::findOrFail($request->producto_id);

      if ($producto->stock < $request->cantidad) {
        return redirect()->back()->with('error', 'Stock insuficiente.');
      }

      $producto->decrement('stock', $request->cantidad);
      Egreso::create($request->all());
      Bitacora::create([
        'usuario' => Auth::user()->name,
        'accion' => "Egreso de {$request->cantidad} unidades del producto {$producto->nombre}",
      ]);

      return redirect()->route('admin.inventarios.index')->with('success', 'Egreso registrado correctamente.');
    });
  }
}