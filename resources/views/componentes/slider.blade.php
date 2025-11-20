<div class="mx-auto w-full max-w-full">
  <div class="relative overflow-hidden w-full">
    <div class="flex transition-transform duration-500 ease-in-out" id="slider">

      <!-- Slide 1 -->
      <div class="flex-none w-full relative">
        <img src="https://firebasestorage.googleapis.com/v0/b/e-commerce-qualitystore.appspot.com/o/Productos%2Fshoes-nike.png?alt=media&token=a8262d21-2261-40e3-bb87-bd294e66e732&_gl=1*153512q*_ga*OTE5NzYzNjA3LjE2OTQwMzUxMjI.*_ga_CW55HF8NVT*MTY5NzcyNDkwNy44LjEuMTY5NzcyNzgwOS4yOS4wLjA." alt="Gran oferta en zapatos Nike con descuentos hasta el 50%" class="w-full h-80 object-cover rounded-xl">
        <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-white p-6 space-y-4">
          <h2 class="text-3xl font-extrabold mb-2 text-orange-500">Gran Oferta</h2>
          <p class="text-2xl">Descuentos hasta el 50%</p>
          <span class="mt-4 px-6 py-3 bg-orange-500 text-white text-lg rounded-full font-semibold">¡No te lo pierdas!</span>
          <div class="flex items-center space-x-4">
            <span class="text-2xl font-semibold text-orange-500">$120</span>
            <span class="text-xl line-through text-gray-400">$200</span>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="flex-none w-full relative">
        <img src="https://firebasestorage.googleapis.com/v0/b/e-commerce-qualitystore.appspot.com/o/Productos%2Fadidas-yeezy.png?alt=media&token=6ddcd94b-2e26-4fd9-a380-127a54b5cae5&_gl=1*1f9ohc2*_ga*OTE5NzYzNjA3LjE2OTQwMzUxMjI.*_ga_CW55HF8NVT*MTY5NzcyNDkwNy44LjEuMTY5NzcyNzMxNy41Ny4wLjA." alt="Gran oferta en zapatos Nike con descuentos hasta el 50%" class="w-full h-80 object-cover rounded-xl">
        <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-white p-6 space-y-4">
          <h2 class="text-3xl font-extrabold mb-2">Nueva Temporada</h2>
          <p class="text-2xl">Encuentra lo último en moda</p>
          <span class="mt-4 px-6 py-3 bg-orange-500 text-white text-lg rounded-full font-semibold">Explora ahora</span>
          <div class="flex items-center space-x-4">
            <span class="text-2xl font-semibold text-orange-500">$150</span>
            <span class="text-xl line-through text-gray-400">$250</span>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="flex-none w-full relative">
        <img src="https://firebasestorage.googleapis.com/v0/b/e-commerce-qualitystore.appspot.com/o/Productos%2Fadidas-yeezy2.png?alt=media&token=665d08b0-aab7-4bfe-aea9-55b2741b10e2&_gl=1*1ic568b*_ga*OTE5NzYzNjA3LjE2OTQwMzUxMjI.*_ga_CW55HF8NVT*MTY5NzcyNDkwNy44LjEuMTY5NzcyNzY1Ny42MC4wLjA." alt="Gran oferta en zapatos Nike con descuentos hasta el 50%" class="w-full h-80 object-cover rounded-xl">
        <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-white p-6 space-y-4">
          <h2 class="text-3xl font-extrabold mb-2">Ofertas Especiales</h2>
          <p class="text-2xl">Solo por tiempo limitado</p>
          <span class="mt-4 px-6 py-3 bg-orange-500 text-white text-lg rounded-full font-semibold">Aprovecha ya</span>
          <div class="flex items-center space-x-4">
            <span class="text-2xl font-semibold text-orange-500">$99</span>
            <span class="text-xl line-through text-gray-400">$180</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Dots -->
    <div class="absolute bottom-4 left-0 right-0 flex justify-center space-x-2">
      <button class="w-4 h-4 bg-orange-500 rounded-full" onclick="moveSlider(0)" aria-label="Ir al slide 1"></button>
      <button class="w-4 h-4 bg-gray-300 rounded-full" onclick="moveSlider(1)" aria-label="Ir al slide 2"></button>
      <button class="w-4 h-4 bg-gray-300 rounded-full" onclick="moveSlider(2)" aria-label="Ir al slide 3"></button>
    </div>
  </div>
</div>

<script>
  let currentIndex = 0;

  function moveSlider(index) {
    const slider = document.getElementById('slider');
    currentIndex = index;
    slider.style.transform = `translateX(-${index * 100}%)`;

    const dots = document.querySelectorAll("button");
    dots.forEach((dot, i) => {
      dot.classList.toggle("bg-orange-500", i === index);
      dot.classList.toggle("bg-gray-300", i !== index);
    });
  }

</script>