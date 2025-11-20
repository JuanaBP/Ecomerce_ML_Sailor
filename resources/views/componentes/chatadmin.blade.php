<div class="fixed top-20 right-6 z-50">
  <!-- Botón flotante para abrir/cerrar chat -->
  <button id="chatButton" class="bg-blue-500 text-white p-4 rounded-full shadow-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all">
  </button>
</div>

<!-- Contenedor del chat -->
<div id="chatOverlay" class="hidden fixed inset-0 bg-black/40 z-50 flex justify-end">
  <div id="chatContainer" class="fixed bottom-5 right-5 w-80 bg-white dark:bg-gray-900 shadow-lg border border-gray-300 dark:border-gray-700 rounded-2xl p-4 animate-slide-up">
    <!-- Encabezado -->
    <div class="flex justify-between items-center mb-2">
      <h5 class="text-base font-semibold text-gray-800 dark:text-white">Asistente Virtual</h5>
      <button id="closeChat" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-xl">&times;</button>
    </div>
    <!-- Formulario -->
    <form action="{{ route('admin.supervision.sendMessage') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <!-- Campo de mensaje -->
      <div class="mb-2">
        <textarea class="w-full p-2 border rounded-lg text-sm bg-gray-100 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500" id="message" name="message" rows="2" required placeholder="Escribe tu mensaje..."></textarea>
      </div>
      <!-- Correo destinatario -->
      <div class="mb-2">
        <input type="text" class="w-full p-2 border rounded-lg text-sm bg-gray-100 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500" id="emails" name="emails" required placeholder="Correo del destinatario">
      </div>
      <!-- Selección de usuarios -->
      <div class="mb-2">
        <select multiple class="w-full p-2 border rounded-lg text-sm bg-gray-100 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500" id="users" name="users[]">
          @foreach (\App\Models\User::all() as $user)
          <option value="{{ $user->id }}">{{ $user->name }}</option>
          @endforeach
        </select>
      </div>
      <!-- Adjuntar archivo -->
      <div class="mb-2">
        <input type="file" class="w-full p-2 border rounded-lg text-sm bg-gray-100 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500" id="file" name="file">
      </div>
      <!-- Botón enviar -->
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-500 text-white text-sm font-semibold py-2 px-4 rounded-lg hover:bg-blue-600 focus:ring-2 focus:ring-blue-500">Enviar</button>
      </div>
    </form>
  </div>
</div>

<style>
  @keyframes slide-up {
    from {
      transform: translateY(20px);
      opacity: 0;
    }

    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  .animate-slide-up {
    animation: slide-up 0.3s ease-out;
  }
</style>

<script>
  document.getElementById('chatButton').addEventListener('click', function() {
    document.getElementById('chatOverlay').classList.remove('hidden');
  });

  document.getElementById('closeChat').addEventListener('click', function() {
    document.getElementById('chatOverlay').classList.add('hidden');
  });
</script>

