<?php

require 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['slug'])) {
    die("Slug no enviado");
}

$slug = $_GET['slug'];

/* =============================
   CURSO
============================= */

$stmt = $pdo->prepare("SELECT * FROM dir_cursos_catalogo WHERE curso_slug=?");
$stmt->execute([$slug]);
$curso = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$curso) {
    die("Curso no encontrado: " . htmlspecialchars($slug));
}

$curso_id = $curso['id'];

/* =============================
   DATOS RELACIONADOS
============================= */

function getList($pdo, $sql, $id)
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

$perfil = getList($pdo, "SELECT descripcion FROM dir_cursos_perfil_egreso WHERE curso_id=? ORDER BY orden", $curso_id);

$requisitos = getList($pdo, "SELECT requisito FROM dir_cursos_requisitos_previos WHERE curso_id=? ORDER BY orden", $curso_id);

$continuidad = getList($pdo, "SELECT curso_relacionado FROM dir_cursos_continuidad WHERE curso_id=? ORDER BY orden", $curso_id);

/* =============================
   INSIGNIA
============================= */

$stmt = $pdo->prepare("SELECT * FROM dir_cursos_insignias WHERE curso_id=?");
$stmt->execute([$curso_id]);
$insignia = $stmt->fetch(PDO::FETCH_ASSOC);

/* =============================
   UNIDADES
============================= */

$stmt = $pdo->prepare("SELECT * FROM dir_cursos_unidades WHERE curso_id=? ORDER BY orden");
$stmt->execute([$curso_id]);
$unidades = $stmt->fetchAll();

foreach ($unidades as &$u) {
    $stmt = $pdo->prepare("SELECT contenido FROM dir_cursos_unidades_contenidos WHERE unidad_id=? ORDER BY orden");
    $stmt->execute([$u['id']]);
    $u['contenidos'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/* =============================
   JSON (OPCIONAL)
============================= */

$data = [
    "curso" => [
    "id" => $curso['id'] ?? null,
    "nombre" => $curso['curso_nombre'] ?? '',
    "slug" => $curso['curso_slug'] ?? '',

    "descripcion_corta" => $curso['curso_descripcion_corta'] ?? '',
    "descripcion_larga" => $curso['curso_descripcion_larga'] ?? '',

    "contexto" => $curso['curso_contexto'] ?? '',
    "objetivo_general" => $curso['curso_objetivo_general'] ?? '',

    "modalidad" => $curso['curso_modalidad'] ?? '',
    "area" => $curso['curso_area'] ?? '',
    "area_conocimiento" => $curso['curso_area_conocimiento'] ?? '',

    "precio" => $curso['curso_precio'] ?? '',
    "horas" => $curso['horas_cronologicas'] ?? '',

    "director" => $curso['curso_director'] ?? '',
    "docente" => $curso['curso_docente'] ?? '',
    "ayudante" => $curso['curso_ayudante'] ?? '',

    "codigo_sence" => $curso['curso_codigo_sence'] ?? '',
    "estado" => $curso['curso_estado'] ?? 0,

    "fecha_creacion" => $curso['created_at'] ?? ''
],
    "perfil" => $perfil,
    "requisitos" => $requisitos,
    "continuidad" => $continuidad,
    "unidades" => $unidades
];

$json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$courseData = json_decode($json, true);

?>
<?php
$year = date('Y');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Capacitación USACH</title>
  <meta name="description" content="Curso sincrónico sobre uso de herramientas de inteligencia artificial en educación.">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css" />
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="hero" id="inicio">
    
  <!--<div class="hero-background" style="background-image: url('img/<?= trim($slug); ?>.jpg');"></div>-->
  <div class="hero-background" style="background-image: url('https://www.umayor.cl/um/bundles/educaciononline/images/carrera/ingenieria-ciberseguridad.webp');"></div>
    <!--<video class="hero-video" autoplay muted loop playsinline preload="metadata">
      <source src="mp4/video-header.mp4" type="video/mp4">
    </video>-->

    <?php include 'layout/nav.php'; ?>

    <div class="container hero-content" id="inicio">
      <div class="row align-items-center">
        <div class="col-lg-6 px-5">
          <p class="tag wow fadeInRight" data-wow-duration="1.2s" data-wow-delay="0.2s">Sincrónico | 12 horas</p>
          <h1 class="wow fadeIn" data-wow-duration="1.2s" data-wow-delay="0.6s"><?php echo $courseData['curso']["nombre"]; ?></h1>
          <p class="lead wow fadeIn" data-wow-duration="1.2s" data-wow-delay="1.0s"><?php echo $courseData['curso']["descripcion_corta"]; ?></p>
          <div class="wow fadeInUp mb-4" data-wow-duration="1.2s" data-wow-delay="1.2s">
            <h5 class="mb-3">Requisitos</h5>
            <?php
            if($courseData['requisitos']) {
              echo '<ul class="pl-3">';
              foreach($courseData['requisitos'] as $profile) {
                echo '<li>' . $profile . '</li>';
              }
              echo '</ul>';
            } else {
              echo $courseData['requisitos'];
            }
            ?>
          </div>
          <a href="#temario" class="btn btn-outline-light btn-lg wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="2.2s">Ver temario</a>
        </div>
        <div class="col-lg-6 mt-4 mt-lg-0 px-5">
            <form class="hero-card wow fadeInRight mb-4" data-wow-duration="1.2s" data-wow-delay="1.2s">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" placeholder="Nombre">
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" class="form-control" id="apellido" placeholder="Apellido">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="Email">
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" placeholder="Teléfono">
                </div>
                <button type="submit" class="btn btn-accent btn-lg wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="2.2s">Reservar cupo</button>
            </form>
        </div>
      </div>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row justify-content-center align-items-center mb-5">
        <div class="col-lg-6">
          <pre style="max-height: 500px; overflow-y: scroll"><?php print_r($curso); ?></pre>
        </div>
        <div class="col-lg-6">
          <pre style="max-height: 500px; overflow-y: scroll"><?php print_r($json); ?></pre>
        </div>
      </div>
    </div>
  </section>

  <?php if (!empty($courseData['curso']['contexto'])): ?>
<section class="section" id="contexto">
  <div class="container">
    <div class="row justify-content-center align-items-center mb-5">
      <div class="col-lg-3">
        <img src="img/img-acerca.svg" class="img-fluid rounded reveal">
      </div>
      <div class="col-lg-7 text-justify">
        <h2>Contexto</h2>
        <p><?= htmlspecialchars($courseData['curso']['contexto']) ?></p>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

  <?php if (!empty($courseData['curso']['objetivo_general'])): ?>
<section class="section section-soft" id="objetivo">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-3">
        <img src="img/img-acerca.svg" class="img-fluid rounded reveal">
      </div>
      <div class="col-lg-7 text-justify mb-4 mb-lg-0">
        <h2>Objetivo General</h2>
        <p class="mb-0"><?= htmlspecialchars($courseData['curso']['objetivo_general']) ?></p>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

  <section class="section" id="perfil">
    <div class="container">
      <div class="row justify-content-center align-items-center">
        <div class="col-lg-3">
          <img src="img/img-destinatario.svg" alt="Destinatarios del curso" class="img-fluid rounded">
        </div>
        <div class="col-lg-7 text-justify align-middle">
          <h2>Perfil de Egreso</h2>
          <p>El estudiante al finalizar el curso será capaz de:</p>
          <?php
          if($courseData['perfil']) {
            echo '<ul class="pl-3">';
            foreach($courseData['perfil'] as $profile) {
              echo '<li>' . $profile . '</li>';
            }
            echo '</ul>';
          } else {
            echo $courseData['perfil'];
          }
          ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-dark" id="temario">
    <div class="container">
        <h2 class="text-center">Temario</h2>
        <table class="table table-striped table-bordered table-dark">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Unidad</th>
                    <th>Objetivo de la Unidad</th>
                    <th>Contenidos</th>
                    <th>Horas Teóricas</th>
                    <th>Horas Prácticas</th>
                    <th>Modalidad del Curso</th>
                </tr>
            </thead>
            <tbody>
            <?php
            foreach($courseData['unidades'] as $unidad) {
                echo '<tr>';
                echo '<td>' . $unidad['numero_unidad'] . '</td>';
                echo '<td>' . $unidad['titulo_unidad'] . '</td>';
                echo '<td>' . $unidad['objetivo_unidad'] . '</td>';
                
                echo '<td>';
                if (!empty($unidad['contenidos']) && is_array($unidad['contenidos'])) {
                    echo '<ul class="pl-3 mb-0">';
                    foreach ($unidad['contenidos'] as $contenido) {
                        echo '<li>' . $contenido . '</li>';
                    }
                    echo '</ul>';
                }
                echo '</td>';

                echo '<td>' . $unidad['horas_teoricas'] . '</td>';
                echo '<td>' . $unidad['horas_practicas'] . '</td>';
                echo '<td>' . $unidad['modalidad'] . '</td>';
                echo '</tr>';
            }
            ?>
            </tbody>
        </table>
    </div>
  </section>

  <section class="section" id="modalidad">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <h2>Modalidad sincrónica</h2>
          <p>Sesiones en vivo con actividades guiadas, interacción directa y resolución de casos reales en tiempo real.</p>
        </div>
        <div class="col-lg-5">
          <div class="info-card">
            <p><i class="fa fa-calendar"></i> Inicio: Próximamente</p>
            <p><i class="fa fa-clock-o"></i> Duración total: 12 horas</p>
            <p><i class="fa fa-id-card-o"></i> Código SENCE: Pendiente</p>
            <p><i class="fa fa-video-camera"></i> Formato: Clases en vivo + recursos por sesión</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-cta" id="inscripcion">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
          <h3>Contáctate con nosotros</h3>
          <p class="mb-0">Déjanos tus datos y te contactamos con fechas, horarios y valores.</p>
        </div>
        <div class="col-lg-5">
          <form id="leadForm" class="lead-form">
            <input type="text" class="form-control mb-2" name="nombre" placeholder="Nombre completo" required>
            <input type="email" class="form-control mb-2" name="email" placeholder="Correo electrónico" required>
            <input type="text" class="form-control mb-2" name="institucion" placeholder="Institución">
            <button type="submit" class="btn btn-accent btn-block">Quiero información</button>
            <small id="formMsg" class="d-block mt-2"></small>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="py-4 text-center">
    <div class="container">
      <small>&copy; <?php echo $year; ?> CAP USACH. Todos los derechos reservados.</small>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/wow.min.js"></script>
  <script src="assets/js/smooth-scroll.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
