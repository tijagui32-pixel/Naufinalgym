<?php
// contacto.php — Formulario con modal (sin OAuth)

declare(strict_types=1);

// Sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
  ini_set('session.use_strict_mode', '1');
  session_start();
}

// CSRF
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pageTitle = "Contacto | Nautiluss Gym El Salvador";
$pageDescription = "Contáctanos para más información sobre membresías, horarios y servicios. Estamos para ayudarte a cumplir tus metas fitness.";
include('header.php');
?>

<!-- ✅ SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ContactPage",
  "name": "Página de contacto - Nautiluss Gym",
  "url": "http://127.0.0.1:8080/contacto.php",
  "description": "Formulario de contacto para consultas sobre membresías, horarios, servicios o sucursales.",
  "mainEntity": {
    "@type": "Organization",
    "name": "Nautiluss Gym",
    "url": "http://127.0.0.1:8080",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+50360260941",
      "contactType": "Customer Service",
      "areaServed": "SV",
      "availableLanguage": ["Spanish"]
    }
  }
}
</script>

<!-- ✅ HERO -->
<section class="pt-24 pb-12 text-center">
  <h1 class="section-title text-4xl font-extrabold mb-4 text-purple-500">Contáctanos</h1>
  <p class="max-w-xl mx-auto text-gray-300">¿Tienes preguntas o deseas unirte? Completa el formulario y te responderemos lo antes posible.</p>
</section>

<!-- ✅ FORMULARIO -->
<section class="max-w-3xl mx-auto px-4 pb-20">
  <form action="enviar-formulario.php" method="POST" class="space-y-6 bg-gray-900 p-6 rounded-xl shadow-lg" id="contact-form" novalidate>
    <!-- CSRF -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Honeypot anti-spam -->
    <input type="text" name="website" id="website" style="position:absolute;left:-9999px;opacity:0;" tabindex="-1" autocomplete="off" aria-hidden="true">

    <!-- Nombre -->
    <div>
      <label for="name" class="block mb-2 text-sm font-semibold">Nombre completo</label>
      <input type="text" id="name" name="name" placeholder="Tu nombre completo" required maxlength="100" autocomplete="name"
             class="w-full p-3 rounded bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
    </div>

    <!-- Correo -->
    <div>
      <label for="email" class="block mb-2 text-sm font-semibold">Correo electrónico</label>
      <input type="email" id="email" name="email" placeholder="tucorreo@example.com" required maxlength="120" autocomplete="email"
             class="w-full p-3 rounded bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
    </div>

    <!-- Teléfono -->
    <div>
      <label for="phone" class="block mb-2 text-sm font-semibold">Número de teléfono</label>
      <input type="tel" id="phone" name="phone" placeholder="+503 7123-4567" required maxlength="20" autocomplete="tel"
             class="w-full p-3 rounded bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">
    </div>

    <!-- Mensaje -->
    <div>
      <label for="message" class="block mb-2 text-sm font-semibold">Mensaje</label>
      <textarea id="message" name="message" rows="5" placeholder="Escribe tu mensaje aquí..." required maxlength="2000"
                class="w-full p-3 rounded bg-gray-800 text-white focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
    </div>

    <!-- Botón -->
    <div class="text-center">
      <button type="submit" class="nav-button inline-block"><span>Enviar Mensaje</span></button>
    </div>
  </form>
</section>

<!-- ✅ MODAL DE ÉXITO -->
<div id="success-modal" class="fixed inset-0 z-50 hidden items-center justify-center">
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative bg-gray-900 text-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-6 text-center">
    <h2 class="text-2xl font-bold mb-2 text-purple-400">¡Mensaje enviado!</h2>
    <p class="text-gray-200 mb-6">Nos pondremos en contacto contigo a la brevedad posible.</p>
    <button id="close-modal" class="nav-button inline-block"><span>Entendido</span></button>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form  = document.getElementById('contact-form');
  const modal = document.getElementById('success-modal');
  const closeBtn = document.getElementById('close-modal');

  function openModal() {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }
  function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
    form.reset();
  }

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(form);
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' }
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        openModal();
      } else {
        alert(data?.error || 'No se pudo enviar el formulario. Inténtalo de nuevo.');
      }
    } catch (err) {
      alert('Error de red. Inténtalo más tarde.');
    }
  });
});
</script>

<?php include('footer.php'); ?>
