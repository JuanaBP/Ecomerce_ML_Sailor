<div class="container mt-4">
  @if (session('info'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  @if (session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Enviar un Mensaje</h5>
          <!-- Formulario para enviar el mensaje -->
          <form action="{{ route('admin.supervision.sendMessage') }}" method="POST">
            @csrf

            <!-- Campo de mensaje -->
            <div class="form-group">
              <label for="message">Mensaje</label>
              <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
            </div>

            <!-- Campo de correo del destinatario -->
            <div class="form-group">
              <label for="email">Correo del destinatario</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <!-- Botón para enviar el mensaje -->
            <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

