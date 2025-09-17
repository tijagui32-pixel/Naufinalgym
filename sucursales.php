<?php
return [

// ---- MERLIOT ----
'merliot' => [
  'meta' => [
    'title' => 'Nautiluss Gym Merliot | Fuerza y Comunidad',
    'description' => 'Explora Nautiluss Gym Merliot: horarios, ubicación, tour 360°, servicios completos y entrenadores certificados.'
  ],
  'slug' => 'merliot',
  'nombre' => 'Nautiluss Gym Merliot',
  'direccion_corta' => 'Av. 17 Norte, Polígono F1, Santa Tecla',
  'direccion_detalle' => 'Av. 17 Norte, Polígono F1, Santa Tecla, calle a Iglesia El Camino',
  'telefono' => '+50360260941',
  'precio' => '$$',
  'geo' => ['lat' => 13.681432951848342,  'lng' => -89.27653666190908],
  'postalCode' => '1501',
  'region' => 'La Libertad',
  'locality' => 'Santa Tecla',
  'country' => 'SV',
  'horarios' => [
    'Mon'=>['05:00','21:00'],'Tue'=>['05:00','21:00'],'Wed'=>['05:00','21:00'],
    'Thu'=>['05:00','21:00'],'Fri'=>['05:00','21:00'],'Sat'=>['06:00','18:00'],'Sun'=>null,
  ],

  'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14760.106361112863!2d-89.27522585!3d13.6699535!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f632e52cadda93b%3A0xa73f6b1e2b4dbd14!2sGym%20Nautiluss%20Merliot!5e1!3m2!1sen!2ssv!4v1751217624975!5m2!1sen!2ssv',

 // que arranque en la 3
'hero' => 'panolens/img/nauti.jpg',

  // TOUR con círculos de texto (usa el helper createTextIconDataURL del JS)
  'tour' => [
    // p3 (inicio) ya quedo
    'p3'  => ['src'=>'panolens/img/merliot/3.jpeg','links'=>[
      ['to'=>'p1',  'yaw'=>150,'pitch'=>-10,'textIcon'=>'Parqueo 1','label'=>'Ir al 1','size'=>800],
      ['to'=>'p2',  'yaw'=>-150,'pitch'=>0,'textIcon'=>'Parqueo 2','label'=>'Ir al 2','size'=>800],
      ['to'=>'p16', 'yaw'=>-150,'pitch'=>15,'textIcon'=>'Cardio','label'=>'Ir al 16','size'=>800],
      ['to'=>'p13', 'yaw'=>-130,'pitch'=>15,'textIcon'=>'Spining','label'=>'Ir al 13','size'=>800],
      ['to'=>'p4',  'yaw'=> 90,'pitch'=>-20,'textIcon'=>'Caminadoras','label'=>'Ir al 4','size'=>800],
      ['to'=>'p7',  'yaw'=>   0,'pitch'=>0,'textIcon'=>'Pasillo','label'=>'Ir al 7','size'=>800],
      ['to'=>'p6',  'yaw'=>  -100,'pitch'=>0,'textIcon'=>'Piernas 1','label'=>'Ir al 6','size'=>800],
      ['to'=>'p5',  'yaw'=>  -30,'pitch'=>7,'textIcon'=>'Piernas 2','label'=>'Ir al 5','size'=>800],
    ]],
// 
    // p1 arqueo 1 ya quedo
    'p1'  => ['src'=>'panolens/img/merliot/1.jpeg','links'=>[
      ['to'=>'p2','yaw'=>  60,'pitch'=>0,'textIcon'=>'Parqueo 2','label'=>'Ir al 2','size'=>800],
      ['to'=>'p3','yaw'=>92,'pitch'=>-13,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
    ]],

    // p2 Parqueo 2 ya quedo
    'p2'  => ['src'=>'panolens/img/merliot/2.jpeg','links'=>[
      ['to'=>'p1','yaw'=>-157,'pitch'=>6,'textIcon'=>'Parqueo 1','label'=>'Ir al 1','size'=>800],
      ['to'=>'p3','yaw'=>-179,'pitch'=>-1,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
    ]],

    // p16 Cardio ya quedo
    'p16' => ['src'=>'panolens/img/merliot/16.jpeg','links'=>[
      ['to'=>'p3','yaw'=> -120,'pitch'=>0,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
      ['to'=>'p2','yaw'=>30,'pitch'=>0,'textIcon'=>'Parqueo 2','label'=>'Ir al 2','size'=>800],
      ['to'=>'p1','yaw'=>-32,'pitch'=>-4,'textIcon'=>'Parqueo 1','label'=>'Ir al 1','size'=>800],
    ]],

    // p5 Piernas 2 ya quedo
    'p5'  => ['src'=>'panolens/img/merliot/5.jpeg','links'=>[
      ['to'=>'p6','yaw'=> 95,'pitch'=>-25,'textIcon'=>'Piernas 1','label'=>'Ir al 6','size'=>800],
      ['to'=>'p3','yaw'=>36,'pitch'=>0,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
    ]],

    // p6 Piernas 1 ya quedo
    'p6'  => ['src'=>'panolens/img/merliot/6.jpeg','links'=>[
      ['to'=>'p7','yaw'=> 37,'pitch'=>2,'textIcon'=>'Pasillo','label'=>'Ir al 7','size'=>800],
      ['to'=>'p5','yaw'=>-96,'pitch'=>9,'textIcon'=>'Piernas 2','label'=>'Ir al 5','size'=>800],
    ]],

    // p4 Caminadoras ya quedo
    'p4'  => ['src'=>'panolens/img/merliot/4.jpeg','links'=>[
      ['to'=>'p3','yaw'=>-18,'pitch'=>-14,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
      ['to'=>'p7','yaw'=>102,'pitch'=>-20,'textIcon'=>'Pasillo','label'=>'Ir al 7','size'=>800],
    ]],

    // p7 Pasillo ya quedo
    'p7'  => ['src'=>'panolens/img/merliot/7.jpeg','links'=>[
      ['to'=>'p4','yaw'=>60,'pitch'=>0,'textIcon'=>'Caminadoras','label'=>'Ir al 4','size'=>800],
      ['to'=>'p3','yaw'=> 180,'pitch'=>0,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
      ['to'=>'p6','yaw'=> -40,'pitch'=>-7,'textIcon'=>'Piernas 1','label'=>'Ir al 6','size'=>800],
      ['to'=>'p8','yaw'=>  15,'pitch'=>0,'textIcon'=>'Pecho','label'=>'Ir al 8','size'=>800],
    ]],

    // p8  Pecho ya quedo
    'p8'  => ['src'=>'panolens/img/merliot/8.jpeg','links'=>[
      ['to'=>'p7','yaw'=> -53,'pitch'=> -4,'textIcon'=>'Pasillo','label'=>'Ir al 7','size'=>800],
      ['to'=>'p10','yaw'=> 112,'pitch'=>  4,'textIcon'=>'Espalda','label'=>'Ir al 10','size'=>800],
      ['to'=>'p9','yaw'=>-161,'pitch'=>  5,'textIcon'=>'Pecho 2','label'=>'Ir al 9','size'=>800],
    ]],

    // p9 Pecho 2   ya quedo
    'p9'  => ['src'=>'panolens/img/merliot/9.jpeg','links'=>[
      ['to'=>'p10','yaw'=> 40,'pitch'=>  0,'textIcon'=>'Espalda','label'=>'Ir al 10','size'=>800],
      ['to'=>'p11','yaw'=> 26,'pitch'=> -5,'textIcon'=>'Multiusos','label'=>'Ir al 11','size'=>800],
      ['to'=>'p12','yaw'=>  90,'pitch'=>  3,'textIcon'=>'Poleas','label'=>'Ir al 12','size'=>800],
      ['to'=>'p8', 'yaw'=> -13,'pitch'=> 12,'textIcon'=>'Pecho','label'=>'Volver al 8','size'=>800],
    ]],


    // p11 Multiusos ya quedo
    'p11' => ['src'=>'panolens/img/merliot/11.jpeg','links'=>[
      ['to'=>'p10','yaw'=>134,'pitch'=>1,'textIcon'=>'Espalda','label'=>'Ir al 10','size'=>800],
      ['to'=>'p9', 'yaw'=> 180,'pitch'=>-20,'textIcon'=>'Pecho 2','label'=>'Ir al 9','size'=>800],
      ['to'=>'p12','yaw'=> 123,'pitch'=>-20,'textIcon'=>'Poleas','label'=>'Ir al 12','size'=>800],
    ]],

    // p10 Espalda ya quedo
    'p10' => ['src'=>'panolens/img/merliot/10.jpeg','links'=>[
      ['to'=>'p11','yaw'=>30,'pitch'=>0,'textIcon'=>'Multiusos','label'=>'Ir al 11','size'=>800],
      ['to'=>'p12','yaw'=> -162,'pitch'=>11,'textIcon'=>'Poleas','label'=>'Ir al 12','size'=>800],
      ['to'=>'p9', 'yaw'=> -64,'pitch'=>-1,'textIcon'=>'Pecho 2','label'=>'Ir al 9','size'=>800],
    ]],

    // p12 Poleas
    'p12' => ['src'=>'panolens/img/merliot/12.jpeg','links'=>[
      ['to'=>'p11','yaw'=>-169,'pitch'=>2,'textIcon'=>'Multiusos','label'=>'Ir al 11','size'=>800],
      ['to'=>'p9', 'yaw'=> 119,'pitch'=>-26,'textIcon'=>'Pecho 2','label'=>'Ir al 9','size'=>800],
    ]],

    // p13 Spining ya quedo
    'p13' => ['src'=>'panolens/img/merliot/13.jpeg','links'=>[
      ['to'=>'p3','yaw'=>-32,'pitch'=>-4,'textIcon'=>'Entrada','label'=>'Ir al 3','size'=>800],
    ]],

  ],

  // (si usas la sección de equipo)
  'equipo' => [
    ['src'=>'instructor1.jpg','alt'=>'Juan Pérez','nombre'=>'Juan Pérez','rol'=>'Entrenador de fuerza','exp'=>'5 años','horario'=>'L-V 6-12pm'],
    ['src'=>'instructor2.jpg','alt'=>'María Gómez','nombre'=>'María Gómez','rol'=>'Cardio y Zumba','exp'=>'8 años','horario'=>'L-S 7-2pm'],
    ['src'=>'instructor3.jpg','alt'=>'Carlos López','nombre'=>'Carlos López','rol'=>'CrossFit y funcional','exp'=>'6 años','horario'=>'L-V 4-9pm'],
  ],
],

  // ---- ESCALÓN ----
  'escalon' => [
    'meta' => [
      'title' => 'Nautiluss Gym Escalón | Fuerza y Comunidad',
      'description' => 'Entrena en nuestra sede de Escalón: pesas, cardio y clases con entrenadores certificados.'
    ],
    'slug' => 'escalon',
    'nombre' => 'Nautiluss Gym Escalón',
    'direccion_corta' => 'Sobre la 75 Avenida Norte',
    'direccion_detalle' => 'Distrito 2, Av. Napoleón Viera Altamirano s/n, San Salvador',
    'telefono' => '+50322622077',
    'precio' => '$$',
    'geo' => ['lat' => 13.7120179133765, 'lng' => -89.23164285592564],
    'postalCode' => '1101',
    'region' => 'San Salvador',
    'locality' => 'San Salvador',
    'country' => 'SV',
    'horarios' => [
      'Mon' => ['05:00','22:00'],
      'Tue' => ['05:00','22:00'],
      'Wed' => ['05:00','22:00'],
      'Thu' => ['05:00','22:00'],
      'Fri' => ['05:00','22:00'],
      'Sat' => ['06:00','18:00'],
      'Sun' => null,
    ],
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d307.7948967318007!2d-89.23183333974544!3d13.711799805882395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f633013c281cc75%3A0x8d072cd4b3f05af!2sNautiluss%20Gym%20Escalon!5e1!3m2!1sen!2ssv!4v1755113318487!5m2!1sen!2ssv',
    'hero' => 'ruta/a/imagen_hero_escalon.jpg',
    'panos' => [
      'entrada' => 'panolens/img/entrada_1.jpg',
      'pesas'   => 'panolens/img/pesas_1.jpg',
      'cardio'  => 'panolens/img/cardio.jpg',
      'piernas' => 'panolens/img/piernas.jpg',
      'pecho'   => 'panolens/img/pecho.jpg',
      'baile'   => 'panolens/img/baile.jpg',
    ],
    'equipo' => [
      ['src'=>'instructor4.jpg','alt'=>'Ana Rodríguez','nombre'=>'Ana Rodríguez','rol'=>'Entrenamiento funcional','exp'=>'4 años','horario'=>'L-V 6-12pm'],
      ['src'=>'instructor5.jpg','alt'=>'Luis Martínez','nombre'=>'Luis Martínez','rol'=>'Fuerza e hipertrofia','exp'=>'7 años','horario'=>'L-V 2-9pm'],
      ['src'=>'instructor6.jpg','alt'=>'Karla López','nombre'=>'Karla López','rol'=>'Cardio y Baile','exp'=>'5 años','horario'=>'L-S 7-1pm'],
    ],
  ],

  // ---- TERRAZAS ----
  'terrazas' => [
    'meta' => [
      'title' => 'Nautiluss Gym Terrazas | Fuerza y Comunidad',
      'description' => 'Sede Terrazas: máquinas modernas, clases y asesoría personalizada.'
    ],
    'slug' => 'terrazas',
    'nombre' => 'Nautiluss Gym Terrazas',
    'direccion_corta' => 'Centro Comercial Las Terrazas',
    'direccion_detalle' => 'Centro Comercial Las Terrazas, 29 Calle Oriente y 12a Avenida Norte, San Salvador',
    'telefono' => '+503XXXXXXXX',
    'precio' => '$$',
    'geo' => ['lat' => 13.712694409063406, 'lng' => -89.18448966844707],
    'postalCode' => '1101',
    'region' => 'San Salvador',
    'locality' => 'San Salvador',
    'country' => 'SV',
    'horarios' => [
      'Mon' => ['06:00','20:30'],
      'Tue' => ['06:00','20:30'],
      'Wed' => ['06:00','20:30'],
      'Thu' => ['06:00','20:30'],
      'Fri' => ['06:00','20:30'],
      'Sat' => ['06:00','17:00'],
      'Sun' => null,
    ],
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3689.3582804361295!2d-89.18738108964169!3d13.712553698146046!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f6330bb87a71dc1%3A0xe498be4f3af79dee!2sNautilus%20Gym%20%7C%20Terrazas!5e1!3m2!1sen!2ssv!4v1755113505830!5m2!1sen!2ssv',
    'hero' => 'ruta/a/imagen_hero_terrazas.jpg',
    'panos' => [
      'entrada' => 'panolens/img/entrada_1.jpg',
      'pesas'   => 'panolens/img/pesas_1.jpg',
      'cardio'  => 'panolens/img/cardio.jpg',
      'piernas' => 'panolens/img/piernas.jpg',
      'pecho'   => 'panolens/img/pecho.jpg',
      'baile'   => 'panolens/img/baile.jpg',
    ],
    'equipo' => [
      ['src'=>'instructor7.jpg','alt'=>'Daniela Pérez','nombre'=>'Daniela Pérez','rol'=>'HIIT y Funcional','exp'=>'3 años','horario'=>'L-V 6-12pm'],
      ['src'=>'instructor8.jpg','alt'=>'Jorge Castillo','nombre'=>'Jorge Castillo','rol'=>'Fuerza y Potencia','exp'=>'6 años','horario'=>'L-V 1-8pm'],
      ['src'=>'instructor9.jpg','alt'=>'Sofía Hernández','nombre'=>'Sofía Hernández','rol'=>'Zumba y Aeróbicos','exp'=>'5 años','horario'=>'L-S 7-2pm'],
    ],
  ],

  // ---- PASEO VENECIA ----
  'paseo-venecia' => [
    'meta' => [
      'title' => 'Nautiluss Gym Paseo Venecia | Fuerza y Comunidad',
      'description' => 'Horarios extendidos y clases en la sede Paseo Venecia.'
    ],
    'slug' => 'paseo-venecia',
    'nombre' => 'Nautiluss Gym Paseo Venecia',
    'direccion_corta' => 'Centro Comercial Paseo Venecia',
    'direccion_detalle' => 'PV84+F4X, Autop. Este Oeste, San Salvador',
    'telefono' => '+5036026-0941',
    'precio' => '$$',
    'geo' => ['lat' => 13.716258999208707, 'lng' => -89.14455422793975],
    'postalCode' => '1101',
    'region' => 'San Salvador',
    'locality' => 'San Salvador',
    'country' => 'SV',
    'horarios' => [
      'Mon' => ['04:30','23:00'],
      'Tue' => ['04:30','23:00'],
      'Wed' => ['04:30','23:00'],
      'Thu' => ['04:30','23:00'],
      'Fri' => ['04:30','23:00'],
      'Sat' => ['06:00','18:00'],
      'Sun' => ['08:00','12:00'],
    ],
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d690.9643881835718!2d-89.14475215249871!3d13.715814900021277!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f633774184536bd%3A0xd2d9ba8601f88729!2sNautiluss%20Gym%20%E2%80%A2%20Paseo%20Venecia!5e1!3m2!1sen!2ssv!4v1755113641788!5m2!1sen!2ssv',
    'hero' => 'ruta/a/imagen_hero_paseo_venecia.jpg',
    'panos' => [
      'entrada' => 'panolens/img/entrada_1.jpg',
      'pesas'   => 'panolens/img/pesas_1.jpg',
      'cardio'  => 'panolens/img/cardio.jpg',
      'piernas' => 'panolens/img/piernas.jpg',
      'pecho'   => 'panolens/img/pecho.jpg',
      'baile'   => 'panolens/img/baile.jpg',
    ],
    'equipo' => [
      ['src'=>'instructor10.jpg','alt'=>'Pedro Ruiz','nombre'=>'Pedro Ruiz','rol'=>'Levantamiento Olímpico','exp'=>'8 años','horario'=>'L-V 5-11am'],
      ['src'=>'instructor11.jpg','alt'=>'Valeria Campos','nombre'=>'Valeria Campos','rol'=>'Pilates y Core','exp'=>'4 años','horario'=>'L-V 12-6pm'],
      ['src'=>'instructor12.jpg','alt'=>'Andrés Gómez','nombre'=>'Andrés Gómez','rol'=>'Cardio & Endurance','exp'=>'6 años','horario'=>'L-S 7-1pm'],
    ],
  ],

  // ---- SAN GABRIEL (Apopa) ----
  'san-gabriel' => [
    'meta' => [
      'title' => 'Nautiluss Gym San Gabriel | Fuerza y Comunidad',
      'description' => 'Sede San Gabriel en Apopa: fuerza, cardio y clases grupales.'
    ],
    'slug' => 'san-gabriel',
    'nombre' => 'Nautiluss Gym San Gabriel',
    'direccion_corta' => 'Centro Comercial San Gabriel',
    'direccion_detalle' => 'CP 1126, Blvd. Constitución km 19, Apopa',
    'telefono' => '+503XXXXXXXX',
    'precio' => '$$',
    'geo' => ['lat' => 13.795320812573427,  'lng' => -89.22564135222379],
    'postalCode' => '1126',
    'region' => 'San Salvador',
    'locality' => 'Apopa',
    'country' => 'SV',
    'horarios' => [
      'Mon' => ['04:30','22:00'],
      'Tue' => ['04:30','22:00'],
      'Wed' => ['04:30','22:00'],
      'Thu' => ['04:30','22:00'],
      'Fri' => ['04:30','22:00'],
      'Sat' => ['06:00','18:00'],
      'Sun' => ['08:00','12:00'],
    ],
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3688.053700437438!2d-89.2282383896405!3d13.795339996228693!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f633b586f0d8f61%3A0x4cc9c33b021b6565!2sNautiluss%20GYM%20%E2%80%A2%20Mall%20San%20Gabriel!5e1!3m2!1sen!2ssv!4v1755113761368!5m2!1sen!2ssv',
    'hero' => 'ruta/a/imagen_hero_san_gabriel.jpg',
    'panos' => [
      'entrada' => 'panolens/img/entrada_1.jpg',
      'pesas'   => 'panolens/img/pesas_1.jpg',
      'cardio'  => 'panolens/img/cardio.jpg',
      'piernas' => 'panolens/img/piernas.jpg',
      'pecho'   => 'panolens/img/pecho.jpg',
      'baile'   => 'panolens/img/baile.jpg',
    ],
    'equipo' => [
      ['src'=>'instructor13.jpg','alt'=>'Diego Hernández','nombre'=>'Diego Hernández','rol'=>'Powerlifting','exp'=>'9 años','horario'=>'L-V 6-12pm'],
      ['src'=>'instructor14.jpg','alt'=>'Alejandra Vega','nombre'=>'Alejandra Vega','rol'=>'Funcional y Movilidad','exp'=>'5 años','horario'=>'L-V 1-8pm'],
      ['src'=>'instructor15.jpg','alt'=>'Ricardo Flores','nombre'=>'Ricardo Flores','rol'=>'Cross Training','exp'=>'6 años','horario'=>'L-S 7-2pm'],
    ],
  ],

  // ---- CENTRO COMERCIAL ESPÍRITU SANTO (Soyapango) ----
  'centro-comercial-espiritu-santo' => [
    'meta' => [
      'title' => 'Nautiluss Gym Centro Comercial Espíritu Santo | Fuerza y Comunidad',
      'description' => 'Entrena en nuestra sede de Centro Comercial Espíritu Santo: pesas, cardio y clases con entrenadores certificados.'
    ],

    // Flags UX
    'proximamente'     => true,
    'badge_text'       => 'Próximamente',
    'deshabilitar_cta' => true,

    // Identidad
    'slug' => 'centro-comercial-espiritu-santo',
    'nombre' => 'Nautiluss Gym Centro Comercial Espíritu Santo',
    'direccion_corta' => 'Centro Comercial Espíritu Santo',
    'direccion_detalle' => 'Km 20 Carretera de Oro, Soyapango',
    'telefono' => '+503XXXXXXXX',
    'precio' => '$$',

    // Ubicación
    'geo' => ['lat' => 13.713189027973323, 'lng' => -89.15541415310943],
    'postalCode' => '1101',
    'region' => 'San Salvador',
    'locality' => 'Soyapango',
    'country' => 'SV',

    'horarios' => [
      'Mon' => ['05:00','22:00'],
      'Tue' => ['05:00','22:00'],
      'Wed' => ['05:00','22:00'],
      'Thu' => ['05:00','22:00'],
      'Fri' => ['05:00','22:00'],
      'Sat' => ['06:00','18:00'],
      'Sun' => null,
    ],

    // Puedes usar la URL del embed (consistente con las demás)
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4515.972462400197!2d-89.15693097639549!3d13.712531973721417!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f633700524f1319%3A0xe26cbb976dab8754!2sCentro%20Comercial%20Esp%C3%ADritu%20Santo!5e1!3m2!1sen!2ssv!4v1755201020180!5m2!1sen!2ssv',

    'hero' => 'ruta/a/imagen_hero_escalon.jpg',

    'panos' => [
      'entrada' => 'panolens/img/entrada_1.jpg',
      'pesas'   => 'panolens/img/pesas_1.jpg',
      'cardio'  => 'panolens/img/cardio.jpg',
      'piernas' => 'panolens/img/piernas.jpg',
      'pecho'   => 'panolens/img/pecho.jpg',
      'baile'   => 'panolens/img/baile.jpg',
    ],

    'equipo' => [
      ['src'=>'instructor4.jpg','alt'=>'Ana Rodríguez','nombre'=>'Ana Rodríguez','rol'=>'Entrenamiento funcional','exp'=>'4 años','horario'=>'L-V 6-12pm'],
      ['src'=>'instructor5.jpg','alt'=>'Luis Martínez','nombre'=>'Luis Martínez','rol'=>'Fuerza e hipertrofia','exp'=>'7 años','horario'=>'L-V 2-9pm'],
      ['src'=>'instructor6.jpg','alt'=>'Karla López','nombre'=>'Karla López','rol'=>'Cardio y Baile','exp'=>'5 años','horario'=>'L-S 7-1pm'],
    ],
  ],

];
