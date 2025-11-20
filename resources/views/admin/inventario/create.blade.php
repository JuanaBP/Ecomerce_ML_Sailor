<form action="{{ route('admin.inventario.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label for="nombreProducto" class="form-label">Nombre del Producto</label>
    <input type="text" class="form-control" id="nombreProducto" name="nombre" required>
  </div>
  <div class="mb-3">
    <label for="stockProducto" class="form-label">Stock</label>
    <input type="number" class="form-control" id="stockProducto" name="stock" min="0" required>
  </div>
  <div class="mb-3">
    <label for="precioProducto" class="form-label">Precio</label>
    <input type="number" step="0.01" class="form-control" id="precioProducto" name="precio" min="0" required>
  </div>
  <button type="submit" class="btn btn-success">Guardar</button>
</form>

