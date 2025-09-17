<?php
// visor.php – Panolens con menú de navegación

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recorrido Virtual 360°</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    html, body {
      margin: 0;
      height: 100%;
      background: #000;
      font-family: sans-serif;
    }
    .menu360 {
      padding: 1rem;
      text-align: center;
      background: #111;
    }
    .menu360 button {
      margin: 0.25rem;
      padding: 0.5rem 1rem;
      background: #6b21a8;
      border: none;
      color: white;
      border-radius: 0.375rem;
      cursor: pointer;
      transition: background 0.3s;
    }
    .menu360 button:hover {
      background: #9333ea;
    }
    #panorama-container {
      width: 100%;
      height: calc(100% - 70px);
    }
  </style>
</head>
<body>

<!-- Menú de navegación -->
<div class="menu360">
  <button onclick="viewer.setPanorama(entrada)">Entrada</button>
  <button onclick="viewer.setPanorama(pesas)">Área de Pesas</button>
  <button onclick="viewer.setPanorama(cardio)">Área de Cardio</button>
  <button onclick="viewer.setPanorama(piernas)">Área de Piernas</button>
  <button onclick="viewer.setPanorama(pecho)">Área de Pecho</button>
  <button onclick="viewer.setPanorama(baile)">Área de Baile</button>
</div>

<!-- Contenedor del visor -->
<div id="panorama-container"></div>

<!-- Scripts necesarios -->
<script src="js/three.min.js"></script>
<script src="js/panolens.min.js"></script>
<script>
  // Crear panoramas (reemplaza las rutas con tus imágenes reales)
  const entrada = new PANOLENS.ImagePanorama('img/Entrada.jpg');
  const pesas = new PANOLENS.ImagePanorama('img/Pesas.jpg');
  const cardio = new PANOLENS.ImagePanorama('img/Cardio.jpg');
  const piernas = new PANOLENS.ImagePanorama('img/Piernas.jpg');
  const pecho = new PANOLENS.ImagePanorama('img/Pecho.jpg');
  const baile = new PANOLENS.ImagePanorama('img/Baile.jpg');

  const viewer = new PANOLENS.Viewer({
    container: document.getElementById('panorama-container'),
    autoRotate: true,
    autoRotateSpeed: 0.5,
    controlBar: true,
  });

  viewer.add(entrada, pesas, cardio, piernas, pecho, baile);
  viewer.setPanorama(entrada);
</script>

</body>
</html>
