<?php
// planes_por_sucursal.php
return [
  'escalon' => [
    'title' => 'Escalón',
    'beneficios' => ["Pesas y Cardio", "Spinning, Baile", "Asesoría de instructor"],
    'tarifas' => [
      [ "titulo" => "Paquete Full",            "precio" => "$30 / mes",  "detalle" => "Acceso a Pesas y Cardio. Consulta condiciones en sede." ],
      [ "titulo" => "Cardio y Pesas",          "precio" => "$25 / mes",  "detalle" => "Acceso a zona de pesas y cardio." ],
      [ "titulo" => "2 meses Paquete Full",    "precio" => "$55",        "detalle" => "Pago de 2 meses por adelantado." ],
      [ "titulo" => "2 personas — 1 mes Full", "precio" => "$55",        "detalle" => "Precio por dos personas durante 1 mes." ],
    ],
  ],
  'merliot' => [
    'title' => 'Ciudad Merliot',
    'beneficios' => ["Pesas y Cardio", "Spinning, Baile", "Asesoría de instructor"],
    'tarifas' => [
      [ "titulo" => "Básico",   "precio" => "$17.99 + IVA / mes", "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. Acceso solo a Merliot. Cargo automático, permanencia mínima 12 meses." ],
      [ "titulo" => "Normal",   "precio" => "$25 (IVA incl.) / mes", "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. 2 visitas al mes a otra sucursal. Pago en efectivo, tarjeta o transferencia." ],
      [ "titulo" => "Tasa cero 6 meses", "precio" => "$120 + IVA (o $19.99 + IVA/mes con tarjeta Banco Agrícola)", "detalle" => "Incluye pesas, cardio, asesoría, spinning y baile. Acceso a demás sucursales. Pago con crédito BA, débito, efectivo o transferencia." ],
      [ "titulo" => "Day Pass", "precio" => "$3.00 / día", "detalle" => "Acceso por un día a la sede." ],
      [ "titulo" => "Promos",   "precio" => "Paquete Full: $30 • Cardio y Pesas: $25 • 2 meses Full: $55 • 2 personas 1 mes Full: $55", "detalle" => "" ],
    ],
  ],
  'la-cima' => [
    'title' => 'La Cima',
    'beneficios' => ["Pesas y Cardio", "Clases grupales: Baile, Spinning, Kickboxing", "Instructor personalizado"],
    'tarifas' => [
      [ "titulo" => "Plan Básico", "precio" => "$25 / mes", "detalle" => "Acceso a pesas y cardio. Consulta condiciones en sede." ],
      [ "titulo" => "2 meses",     "precio" => "$45",       "detalle" => "Pago de 2 meses por adelantado." ],
    ],
  ],
  'venecia' => [
    'title' => 'Paseo Venecia',
    'beneficios' => ["Acceso ilimitado", "Área de pesas y cardio", "Clases: Baile, Aeróbicos, Spinning, Step", "Asesoría de instructores"],
    'tarifas' => [
      [ "titulo" => "Matrícula", "precio" => "$10 (única vez)", "detalle" => "" ],
      [ "titulo" => "Mensual",   "precio" => "$25 / mes",       "detalle" => "Acceso a pesas, cardio y clases grupales." ],
    ],
  ],
  'san-gabriel' => [
    'title' => 'San Gabriel',
    'beneficios' => ["Pesas, Cardio y Funcionales", "Clases grupales", "Entrenador especializado"],
    'tarifas' => [
      [ "titulo" => "Mensual", "precio" => "$30 / mes + $5 matrícula", "detalle" => "" ],
      [ "titulo" => "2 meses", "precio" => "$55", "detalle" => "" ],
      [ "titulo" => "3 meses", "precio" => "$75", "detalle" => "" ],
      [ "titulo" => "6 meses", "precio" => "$120", "detalle" => "" ],
    ],
  ],
  'terrazas' => [
    'title' => 'Terrazas',
    'beneficios' => ["Pesas, Cardio y Funcionales", "Clases grupales", "Entrenador especializado"],
    'tarifas' => [
      [ "titulo" => "Mensual", "precio" => "$25 + $5 matrícula", "detalle" => "" ],
      [ "titulo" => "3 meses", "precio" => "$65", "detalle" => "" ],
      [ "titulo" => "6 meses", "precio" => "$120", "detalle" => "" ],
    ],
  ],
];
