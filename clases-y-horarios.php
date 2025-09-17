<?php
// clases-y-horarios.php — v5 (fix header móvil + sin enlaces internos)
/* ======================================
   Config PHP / errores (quitar en prod)
====================================== */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   1) DATA (edita aquí)
========================= */
$sedes = [
  'escalon' => [
    'nombre' => 'Escalón',
    'telefono' => '2262 2077',
    'general' => ['lv'=>['05:00','22:00'], 'sab'=>['06:00','18:00'], 'dom'=>null, 'nota'=>'Todos los sábados, Spinning 6:30 am.'],
    'slots'  => ['05:30','16:30','17:30','18:20','19:00'],
    'clases' => [
      'Mon' => ['Spinning','','Spinning','Baile','Baile'],
      'Tue' => ['Spinning','','Spinning','Baile','Baile'],
      'Wed' => ['Spinning','Insanity','Spinning','Baile','Baile'],
      'Thu' => ['Spinning','','Spinning','Baile','Baile'],
      'Fri' => ['Spinning','','Spinning','Baile','Baile'],
      'Sat' => ['','','','',''],
      'Sun' => ['','','','',''],
    ],
  ],

  'merliot' => [
    'nombre' => 'Merliot',
    'telefono' => '2229-1481',
    'general' => ['lv'=>['04:30','22:00'], 'sab'=>['06:00','17:00'], 'dom'=>null, 'nota'=>''],
    'slots'  => ['06:30','07:15','17:00','17:45','18:30'],
    'clases' => [
      'Mon' => ['Spinning','Baile','Spinning','Baile','Spinning'],
      'Tue' => ['Spinning','Baile','Spinning','Baile','Baile'],
      'Wed' => ['Spinning','Funcional','Spinning','Baile','Spinning'],
      'Thu' => ['Spinning','Baile','Spinning','Baile','Spinning'],
      'Fri' => ['Spinning','Funcional','Spinning','Baile','Spinning'],
      'Sat' => ['','','','',''],
      'Sun' => ['','','','',''],
    ],
  ],

  'paseo-venecia' => [
    'nombre' => 'Paseo Venecia',
    'telefono' => '2519-4881',
    'whatsapp'=> '6026-0941',
    'general' => ['lv'=>['04:30','23:00'], 'sab'=>['06:00','18:00'], 'dom'=>['08:00','14:30'], 'nota'=>''],
    'slots'  => ['07:00','17:00','17:50','18:40','19:30'],
    'clases' => [
      'Mon' => ['Aeróbicos','Spinning','Baile','Spinning','Baile'],
      'Tue' => ['','Spinning','Baile','Spinning','Baile'],
      'Wed' => ['','Spinning','Baile','Spinning','Baile'],
      'Thu' => ['','Spinning','Baile','Spinning','Baile'],
      'Fri' => ['Aeróbicos','Spinning','Baile','Spinning','Baile'],
      'Sat' => ['','','','',''],
      'Sun' => ['','','','',''],
    ],
  ],

  'la-cima' => [
    'nombre'   => 'La Cima',
    'telefono' => '7797 8194',
    'general'  => ['lv'=>['05:00','22:00'], 'sab'=>['06:00','18:00'], 'dom'=>null, 'nota'=>''],
    'slots'    => ['18:00','18:30','19:00','19:20'],
    'clases'   => [
      'Mon' => ['Baile',     '',        '',        'Spinning'],
      'Tue' => ['Spinning',  '',        'Baile',   ''],
      'Wed' => ['Aeróbicos', '',        '',        ''],
      'Thu' => ['Baile',     '',        '',        ''],
      'Fri' => ['',          '',        '',        ''],
      'Sat' => ['',          '',        '',        ''],
      'Sun' => ['',          '',        '',        ''],
    ],
  ],
];


/* ============================================================
   2) GENERADOR ICS (solo para celdas con clase)
============================================================ */
if (isset($_GET['ics'])) {
  $sedeKey = $_GET['sede'] ?? '';
  $day     = $_GET['day'] ?? '';
  $slot    = $_GET['slot'] ?? '';
  $titulo  = $_GET['titulo'] ?? 'Clase';

  $sed = $sedes[$sedeKey] ?? null;
  if (!$sed || !$day || !$slot) { http_response_code(400); echo 'Parámetros inválidos'; exit; }

  $daysMap = ['Sun'=>0,'Mon'=>1,'Tue'=>2,'Wed'=>3,'Thu'=>4,'Fri'=>5,'Sat'=>6];
  $tz = new DateTimeZone('America/El_Salvador');
  $now = new DateTime('now', $tz);
  $target = $daysMap[$day] ?? 1;
  $delta = ($target - (int)$now->format('w') + 7) % 7;
  if ($delta === 0 && $now->format('H:i') > $slot) $delta = 7;
  $date = (clone $now)->modify("+$delta day")->format('Ymd');

  [$h,$m] = explode(':', $slot);
  $start = new DateTime("$date $h:$m", $tz);
  $end   = (clone $start)->modify('+60 minutes');
  $uid   = uniqid('nautiluss-', true);

  $ics = implode("\r\n", [
    'BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//Nautiluss Gyms//Clases//ES',
    'BEGIN:VEVENT',
    'UID:' . $uid,
    'DTSTAMP:' . gmdate('Ymd\THis\Z'),
    'DTSTART;TZID=America/El_Salvador:' . $start->format('Ymd\THis'),
    'DTEND;TZID=America/El_Salvador:' . $end->format('Ymd\THis'),
    'RRULE:FREQ=WEEKLY;BYDAY=' . strtoupper(substr($day,0,2)),
    'SUMMARY:' . $titulo . ' - ' . $sed['nombre'],
    'DESCRIPTION:Clase grupal en Nautiluss ' . $sed['nombre'],
    'LOCATION:Nautiluss ' . $sed['nombre'],
    'END:VEVENT','END:VCALENDAR',
  ]);
  header('Content-Type: text/calendar; charset=utf-8');
  header('Content-Disposition: attachment; filename="clase-' . $sedeKey . '-' . strtolower(preg_replace('~\s+~','-',$titulo)) . '.ics"');
  echo $ics; exit;
}

/* =========================
   3) JSON-LD (Event) SEO
========================= */
function jsonld_events(array $sedes): string {
  $out = [];
  $dowUrl = ['Mon'=>'https://schema.org/Monday','Tue'=>'https://schema.org/Tuesday','Wed'=>'https://schema.org/Wednesday','Thu'=>'https://schema.org/Thursday','Fri'=>'https://schema.org/Friday','Sat'=>'https://schema.org/Saturday','Sun'=>'https://schema.org/Sunday'];
  $today = (new DateTime('now', new DateTimeZone('America/El_Salvador')))->format('Y-m-d');
  $end   = (new DateTime('+6 months'))->format('Y-m-d');
  foreach ($sedes as $s) {
    foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dw) {
      foreach ($s['slots'] as $i => $t) {
        $title = trim($s['clases'][$dw][$i] ?? '');
        if ($title === '') continue;
        $out[] = [
          '@context'=>'https://schema.org','@type'=>'Event',
          'name'=>"Clase de {$title} ({$s['nombre']})",
          'eventAttendanceMode'=>'https://schema.org/OfflineEventAttendanceMode',
          'eventStatus'=>'https://schema.org/EventScheduled',
          'location'=>['@type'=>'Place','name'=>"Nautiluss Gym {$s['nombre']}"],
          'organizer'=>['@type'=>'Organization','name'=>'Nautiluss Gyms'],
          'eventSchedule'=>[
            '@type'=>'Schedule','startDate'=>$today,'endDate'=>$end,'repeatFrequency'=>'P1W',
            'byDay'=>[$dowUrl[$dw]], 'startTime'=>$t.':00',
            'endTime'=>date('H:i:s', strtotime($t)+3600),
            'scheduleTimezone'=>'America/El_Salvador'
          ]
        ];
      }
    }
  }
  return json_encode($out, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
}

/* ======================================
   4) Helpers: ocultar días sin clases
====================================== */
function dias_activos(array $sede): array {
  // Siempre abreviados: Lun, Mar, Mié, Jue, Vie, Sáb, Dom
  $labels = [
    'Mon'=>['Lun','Mon'], 'Tue'=>['Mar','Tue'], 'Wed'=>['Mié','Wed'],
    'Thu'=>['Jue','Thu'], 'Fri'=>['Vie','Fri'], 'Sat'=>['Sáb','Sat'], 'Sun'=>['Dom','Sun']
  ];
  $activos = [];
  foreach ($labels as $k => $pair) {
    $tiene = false;
    foreach ($sede['slots'] as $i => $_) {
      if (!empty(trim($sede['clases'][$k][$i] ?? ''))) { $tiene = true; break; }
    }
    if ($tiene) { $activos[$k] = $pair; } // [abreviado, ISO]
  }
  return $activos;
}

/* =========================
   5) Render
========================= */
$__CANONICAL__ = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off'?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost').($_SERVER['REQUEST_URI']??'/clases-y-horarios.php');
include('header.php');
?>
<script type="application/ld+json"><?= jsonld_events($sedes) ?></script>

<style>
  :root{
    --bg:#000; --ink:#e5e7eb; --muted:#bdb7d9; --head:#bca8ff;
    --card:#0f1221; --card2:#2a1858; --brand:#7c3aed; --brand-2:#8b5cf6;
    --radius:22px;
    --nav-h: 64px; /* altura estimada del header fijo en móvil */
  }

  *{box-sizing:border-box}
  html, body { scroll-padding-top: var(--nav-h); }  /* evita que anclas/quiebre queden bajo el header */

  body{
    background:var(--bg); color:var(--ink);
    font-family:Inter,system-ui,Segoe UI,Roboto,Arial,sans-serif
  }

  /* Asegura que el primer bloque no quede oculto bajo el header fijo */
  section.wrap:first-of-type{
    padding-top: calc(var(--nav-h) + 16px) !important;
  }

  .wrap{max-width:1200px;margin:0 auto;padding:0 16px}

  h1{
    font-size: clamp(22px, 6.2vw, 44px);
    line-height: 1.15;
    color:var(--head);
    text-align:center;
    margin:24px 0 8px;
    font-weight:900;
    word-break: keep-all;
    overflow-wrap: normal;
    hyphens: none;
  }
  p.lead{
    text-align:center;color:var(--muted);
    margin:0 auto 20px;max-width:46rem;
    font-size:clamp(14px,3.6vw,18px);
    line-height:1.55;
  }

  /* GRID: 1 col mobile, 2 col desktop, sin solaparse */
  .grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(330px,1fr))}
  @media (min-width: 992px){ .grid{grid-template-columns:repeat(2,1fr)} }

  .card{
    background:radial-gradient(1000px 500px at -10% -10%, rgba(124,58,237,.16), transparent), var(--card);
    border:1px solid #2b2a49; border-radius:var(--radius); box-shadow:0 20px 60px rgba(0,0,0,.4);
    display:flex; flex-direction:column; overflow:hidden;
  }
  .card header{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:16px}
  .badge{background:#1f1b3a;color:#a78bfa;border:1px solid #3c2f74;padding:.35rem .6rem;border-radius:.6rem;font-size:clamp(11px,1.6vw,13px);font-weight:800}

  .table-wrap{padding:0 14px 16px}
  table{width:100%;border-collapse:separate;border-spacing:0 8px;table-layout:fixed}
  caption{caption-side:top;text-align:left;color:#c9c2ff;font-weight:800;margin:0 0 8px 4px;font-size:clamp(13px,1.6vw,15px)}

  /* NO cortar palabras, centrado y responsive */
  th,td{
    padding:10px 8px;
    text-align:center; vertical-align:middle;
    font-size:clamp(12px,1.7vw,16px);
    white-space:normal;
    word-break:keep-all;
    overflow-wrap:normal;
    hyphens:none;
    -webkit-hyphens:none;
  }
  thead th{background:#1b1731;color:#bba7ff;font-weight:900}
  tbody td{background:var(--card2);color:#f4f3ff}
  thead th:first-child, tbody td:first-child{border-top-left-radius:10px;border-bottom-left-radius:10px}
  thead th:last-child,  tbody td:last-child {border-top-right-radius:10px;border-bottom-right-radius:10px}
  .time{font-weight:900;color:#fff;white-space:nowrap}
  .muted{opacity:.65}

  .btn{display:inline-block;background:var(--brand);color:#fff;padding:.5rem .8rem;border-radius:.9rem;font-weight:900;text-decoration:none}
  .btn:hover{background:var(--brand-2)}

  @media (max-width:420px){
    th[scope="col"]:first-child{width:70px;}
    .btn{padding:.45rem .65rem;font-size:12px}
  }

  /* Mini secciones informativas (puedes borrarlas si no las necesitas) */
  .class-sections{max-width:1100px;margin:40px auto 80px;padding:0 16px}
  .class-card{
    display:grid;grid-template-columns:1fr;gap:16px;
    background:var(--card);border:1px solid #2b2a49;border-radius:16px;padding:16px;margin-bottom:16px
  }
  .class-card h3{margin:0 0 6px 0;color:#d8d1ff;font-size:clamp(18px,3.2vw,24px)}
  .class-card p{margin:0;color:#d1cbe9}
  .class-card img{width:100%;height:auto;border-radius:12px;object-fit:cover}
  @media(min-width:830px){ .class-card{grid-template-columns:320px 1fr} }

  /* Si haces scroll a IDs, que no queden bajo el header */
  [id]{ scroll-margin-top: calc(var(--nav-h) + 12px); }
</style>

<section class="wrap" style="padding-top:16px">
  <h1>Clases y horarios en Nautiluss Gym</h1>
  <p class="lead">
    Descubre los <strong>horarios actualizados de nuestras clases grupales</strong> en todas las sedes de Nautiluss Gym en San Salvador: 
    <em>Spinning, Baile, Funcional, Insanity y más</em>. 
    Encuentra tu sucursal más cercana, entrena en el horario que mejor te convenga 
    y mejora tu condición física con nuestras rutinas dirigidas por instructores certificados.
  </p>
</section>


  <div class="grid" role="list">
    <?php foreach ($sedes as $slug => $sede): ?>
      <?php
        $slots     = $sede['slots'];
        $dayLabels = dias_activos($sede); // solo días con clases (abreviados)
      ?>
      <article class="card" role="listitem">
        <header>
          <h2 style="margin:0;font-size:clamp(18px,2.4vw,24px);color:#eae9ff;font-weight:900">
            Sucursal <?= htmlspecialchars($sede['nombre']) ?>
          </h2>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <span class="badge">Tel. <?= htmlspecialchars($sede['telefono']) ?></span>
            <?php if (!empty($sede['whatsapp'])): ?>
              <span class="badge">WhatsApp <?= htmlspecialchars($sede['whatsapp']) ?></span>
            <?php endif; ?>
          </div>
        </header>

        <div class="table-wrap">
          <table aria-describedby="desc-<?= $slug ?>">
            <caption id="desc-<?= $slug ?>">Clases grupales y horarios en <?= htmlspecialchars($sede['nombre']) ?></caption>
            <thead>
              <tr>
                <th scope="col" style="width:90px">Hora</th>
                <?php foreach ($dayLabels as $k=>$pair): ?>
                  <th scope="col"><?= $pair[0] /* Lun/Mar/Mié/Jue/Vie/Sáb/Dom */ ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($slots as $i => $hhmm): ?>
              <tr>
                <th scope="row" class="time"><?= date('g:i a', strtotime($hhmm)) ?></th>
                <?php foreach ($dayLabels as $dw => $_pair):
                  $titulo = trim($sede['clases'][$dw][$i] ?? '');
                  $has    = $titulo !== '';
                  $href   = $has ? ('?ics=1&sede='.$slug.'&day='.$dw.'&slot='.$hhmm.'&titulo='.rawurlencode($titulo)) : '#';
                ?>
                  <td>
                    <?php if ($has): ?>
                      <div style="display:flex;flex-direction:column;gap:.35rem;align-items:center;justify-content:center">
                        <strong><?= htmlspecialchars($titulo) ?></strong>
                        <a class="btn" href="<?= $href ?>">.</a>
                      </div>
                    <?php else: ?>
                      <span class="muted">—</span>
                    <?php endif; ?>
                  </td>
                <?php endforeach; ?>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="chips" aria-label="Horarios generales" style="display:flex;flex-wrap:wrap;gap:8px;padding:0 16px 16px">
          <?php
            $lv  = $sede['general']['lv']  ?? null;
            $sab = $sede['general']['sab'] ?? null;
            $dom = $sede['general']['dom'] ?? null;
            $nota= $sede['general']['nota']?? '';
          ?>
          <?php if ($lv):  ?><span class="badge">L-V <?= $lv[0] ?>–<?= $lv[1] ?></span><?php endif; ?>
          <?php if ($sab): ?><span class="badge">Sáb <?= $sab[0] ?>–<?= $sab[1] ?></span><?php endif; ?>
          <?php if ($dom): ?><span class="badge">Dom <?= $dom[0] ?>–<?= $dom[1] ?></span><?php else: ?><span class="badge">Domingo cerrado</span><?php endif; ?>
          <?php if ($nota): ?><span class="badge"><?= htmlspecialchars($nota) ?></span><?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===============================
     Secciones informativas (opcionales)
================================== -->
<section class="class-sections" id="clases-info">
  <article class="class-card" id="spinning">
    <img src="/assets/img/clases/spinning.jpg" alt="Clase de Spinning en Nautiluss Gym">
    <div>
      <h3>Spinning</h3>
      <p><strong>Beneficios:</strong> mejora tu capacidad cardiovascular, quema calorías y fortalece piernas y glúteos con bajo impacto.</p>
      <p><strong>¿Para quién?</strong> Todos los niveles. Ajusta la resistencia según tu condición.</p>
      <p><strong>Qué llevar:</strong> toalla, agua y calzado cómodo.</p>
    </div>
  </article>

  <article class="class-card" id="baile">
    <img src="/assets/img/clases/baile.jpg" alt="Clase de Baile fitness en Nautiluss Gym">
    <div>
      <h3>Baile</h3>
      <p>Clases dinámicas para mejorar coordinación y resistencia mientras te diviertes.</p>
      <p><strong>Beneficios:</strong> cardio, coordinación, alto gasto calórico.</p>
      <p><strong>Qué llevar:</strong> ropa cómoda y agua.</p>
    </div>
  </article>

  <article class="class-card" id="funcional">
    <img src="/assets/img/clases/funcional.jpg" alt="Entrenamiento funcional en Nautiluss Gym">
    <div>
      <h3>Funcional</h3>
      <p>Entrenamiento por circuitos que combina fuerza, core y movilidad.</p>
      <p><strong>Beneficios:</strong> fuerza general, estabilidad y prevención de lesiones.</p>
      <p><strong>Qué llevar:</strong> toalla y agua.</p>
    </div>
  </article>

  <article class="class-card" id="insanity">
    <img src="/assets/img/clases/insanity.jpg" alt="Clase de Insanity de alta intensidad">
    <div>
      <h3>Insanity</h3>
      <p>HIIT exigente con intervalos cortos y descansos mínimos.</p>
      <p><strong>Beneficios:</strong> mejora VO₂ máx, acelera metabolismo y definición.</p>
      <p><strong>Recomendado:</strong> personas activas sin contraindicaciones médicas.</p>
    </div>
  </article>

  <article class="class-card" id="aerobicos">
    <img src="/assets/img/clases/aerobicos.jpg" alt="Clase de Aeróbicos para todos los niveles">
    <div>
      <h3>Aeróbicos</h3>
      <p>Rutinas coreografiadas de bajo a medio impacto para activar todo el cuerpo.</p>
      <p><strong>Beneficios:</strong> resistencia cardiovascular, movilidad y buen ánimo.</p>
      <p><strong>Qué llevar:</strong> ropa ligera y agua.</p>
    </div>
  </article>
</section>

<?php include('footer.php'); ?>
