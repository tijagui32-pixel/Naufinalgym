<footer class="bg-black text-white py-12 text-center" role="contentinfo">
  <div class="max-w-7xl mx-auto px-4">

    <!-- Redes Sociales -->
    <div class="flex justify-center flex-wrap gap-6 mb-8" aria-label="Redes sociales">
      <!-- Facebook -->
      <a href="https://www.facebook.com/nautilussgymescalon?locale=es_LA"
         target="_blank" rel="noopener noreferrer"
         aria-label="Facebook" class="hover:text-purple-500 transition">
        <span class="sr-only">Facebook</span>
        <svg class="w-6 h-6" aria-hidden="true" focusable="false" fill="currentColor" viewBox="0 0 24 24">
          <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12a10 10 0 0 0 7 9.54V15H6v-3h3v-2.5c0-3.07 1.79-4.5 4.5-4.5 1.3 0 2.68.24 2.68.24v3h-1.51c-1.49 0-1.95.93-1.95 1.88V12h3.32l-.53 3h-2.79v6.54A10 10 0 0 0 22 12z"/>
        </svg>
      </a>

      <!-- Instagram -->
      <a href="https://www.instagram.com/nautilussgymsv/"
         target="_blank" rel="noopener noreferrer"
         aria-label="Instagram" class="hover:text-purple-500 transition">
        <span class="sr-only">Instagram</span>
        <svg class="w-6 h-6" aria-hidden="true" focusable="false" fill="currentColor" viewBox="0 0 24 24">
          <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3h10zm-5 3a5 5 0 1 0 .001 10.001A5 5 0 0 0 12 7zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm4.5-2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/>
        </svg>
      </a>

      <!-- TikTok -->
      <a href="https://www.tiktok.com/@nautilussgymsv_"
         target="_blank" rel="noopener noreferrer"
         aria-label="TikTok" class="hover:text-purple-500 transition">
        <span class="sr-only">TikTok</span>
        <svg class="w-6 h-6" aria-hidden="true" focusable="false" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2h4.2a5.8 5.8 0 0 0 5.8 5.8v3.2a9 9 0 0 1-6-2.2V14a6 6 0 1 1-6-6h2v3h-2a3 3 0 1 0 3 3V2z"/>
        </svg>
      </a>

      <!-- WhatsApp -->
      <a href="https://wa.me/50360260941"
         target="_blank" rel="noopener noreferrer"
         aria-label="WhatsApp" class="hover:text-purple-500 transition">
        <span class="sr-only">WhatsApp</span>
        <svg class="w-6 h-6" aria-hidden="true" focusable="false" fill="currentColor" viewBox="0 0 24 24">
          <path d="M20.52 3.48A11.91 11.91 0 0 0 12.03 0C5.39 0 .03 5.36.03 12c0 2.11.55 4.18 1.59 6L0 24l6.31-1.65A11.89 11.89 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.19-1.25-6.19-3.48-8.52zM12.03 21.5a9.87 9.87 0 0 1-5.02-1.35l-.36-.22-3.75.98 1-3.66-.23-.37a9.88 9.88 0 0 1-1.5-5.18c0-5.44 4.42-9.86 9.86-9.86a9.8 9.8 0 0 1 7 2.9 9.87 9.87 0 0 1 2.9 7c0 5.44-4.42 9.86-9.86 9.86z"/>
        </svg>
      </a>
    </div>

    <!-- Información de contacto -->
    <p class="text-gray-400 text-sm mb-6">
      Contáctanos por WhatsApp al
      <a href="tel:+50360260941" class="underline hover:text-purple-500">+503 6026-0941</a>
    </p>

<!-- Newsletter -->
<div class="max-w-md mx-auto">
  <p class="text-gray-300 mb-4">Suscríbete para recibir promociones y consejos fitness:</p>

  <form id="newsletter-form" class="flex flex-col sm:flex-row items-center gap-2"
        method="POST" action="guardar_newsletter.php" novalidate>
    
    <!-- honeypot anti-spam -->
    <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
      <label for="hp_field" style="display:none;">No llenar</label>
      <input type="text" id="hp_field" name="hp_field" tabindex="-1" autocomplete="new-password" style="display:none;">
    </div>

    <!-- origen para analytics -->
    <input type="hidden" name="origen" id="nl-origen" value="">

    <input type="email" name="email" required
           placeholder="Tu correo"
           autocomplete="email"
           maxlength="120"
           class="px-4 py-2 w-full sm:w-auto flex-1 text-black rounded-md focus:outline-none focus:ring focus:ring-purple-500">

    <button type="submit"
            class="bg-purple-600 hover:bg-purple-700 transition text-white px-6 py-2 rounded-md">
      Enviar
    </button>
  </form>
</div>

<!-- Modal de éxito -->
<div id="nl-modal" class="fixed inset-0 hidden items-center justify-center z-[9999]" aria-hidden="true">
  <div class="absolute inset-0 bg-black/70"></div>
  <div class="relative bg-white text-gray-800 w-[90%] max-w-sm mx-auto rounded-xl p-6 shadow-xl">
    <h3 class="text-xl font-extrabold mb-2 text-purple-700">¡Gracias por suscribirte! 🎉</h3>
    <p class="text-sm text-gray-600 mb-4">
      Te estaremos enviando promociones y consejos de entrenamiento.
    </p>
    <button id="nl-close"
            class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg">
      Cerrar
    </button>
  </div>
</div>

<script>
  const form   = document.getElementById('newsletter-form');
  const modal  = document.getElementById('nl-modal');
  const close  = document.getElementById('nl-close');
  const origen = document.getElementById('nl-origen');

  // Forzar action correcto
  form.action = 'guardar_newsletter.php';

  // Guardar URL origen
  origen.value = window.location.href;

  function showModal(){ modal.classList.remove('hidden'); modal.classList.add('flex'); }
  function hideModal(){ modal.classList.add('hidden'); modal.classList.remove('flex'); }

  close.addEventListener('click', hideModal);
  modal.addEventListener('click', (e)=>{ if(e.target === modal) hideModal(); });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const fd = new FormData(form);
    const email = (fd.get('email') || '').trim();
    if (!email) { alert('Por favor ingresa tu correo.'); return; }

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'fetch' }
      });

      let data = null;
      const text = await res.text();
      try { data = JSON.parse(text); } catch(_) { data = null; }

      if (data && data.ok) {
        showModal();
        form.reset();
      } else if (data && !data.ok) {
        alert(data.message || 'No pudimos procesar tu suscripción.');
      } else {
        showModal();
        form.reset();
      }
    } catch (err) {
      alert('Error de conexión. Inténtalo de nuevo.');
    }
  });
</script>



      <!-- Tip: en newsletter.php valida email con filter_var, aplica CSRF si usas sesiones y no devuelvas errores verbosos -->
    </div>

    <!-- Derechos -->
    <div class="border-t border-gray-700 mt-10 pt-6 text-sm text-gray-500">
      <p>&copy; <?= date("Y") ?> Nautiluss Gym. Todos los derechos reservados.</p>
      <div class="mt-4 flex justify-center gap-6">
        <a href="/terminos" class="hover:text-white">Términos y condiciones</a>
        <a href="/privacidad" class="hover:text-white">Política de privacidad</a>
      </div>
    </div>

  </div>
</footer>
