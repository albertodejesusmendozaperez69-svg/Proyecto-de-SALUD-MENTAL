<?php
/**
 * Página única que sirve para mostrar cualquier tema o recurso.
 *
 * Lee de la dirección la clave del tema (por ejemplo tema.php?t=ansiedad),
 * busca su información en contenido.php y arma la página con título,
 * introducción, imagen, secciones, consejos, segunda imagen y aviso de
 * ayuda. Si la clave no existe, responde con un error 404.
 *
 * También decide si el tema es un recurso, para marcar el menú correcto y
 * el enlace de regreso. Necesita header.php, footer.php y contenido.php.
 *
 * @package    SaludMental
 * @subpackage Paginas
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
$contenido = require __DIR__ . "/contenido.php";
$t = $_GET["t"] ?? "";

if (!isset($contenido[$t])) {
    http_response_code(404);
    $pagina = ""; $titulo = "No encontrado";
    include "header.php";
    echo '<h1>Página no encontrada</h1><a class="boton" href="aprender.php">Volver a Aprende</a>';
    include "footer.php";
    exit;
}

$c = $contenido[$t];
$esRecurso = in_array($t, ["respiracion-guiada", "relajacion", "videos", "recomendaciones"]);
$pagina = $esRecurso ? "recursos" : "aprende";
$titulo = $c["titulo"];
include "header.php";
?>
<section class="hero">
    <div>
        <h1><?= htmlspecialchars($c["titulo"]) ?></h1>
        <p><?= htmlspecialchars($c["intro"]) ?></p>
    </div>
    <?= imagen($c["img1"] ?? "") ?>
</section>

<section class="articulo">
    <?php foreach ($c["secciones"] as $sec): ?>
        <h2><?= htmlspecialchars($sec[0]) ?></h2>
        <?php if (is_array($sec[1])): ?>
            <ul><?php foreach ($sec[1] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
        <?php else: ?>
            <p><?= htmlspecialchars($sec[1]) ?></p>
        <?php endif; ?>
    <?php endforeach; ?>
</section>

<section class="dos articulo">
    <div>
        <h2><?= htmlspecialchars($c["tituloConsejos"] ?? "Qué puedes hacer") ?></h2>
        <ul><?php foreach ($c["consejos"] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
    </div>
    <?= imagen($c["img2"] ?? "") ?>
</section>

<div class="aviso">
    <b>¿Necesitas hablar con alguien?</b><br>
    Línea de la Vida: <b>800 911 2000</b> (24 horas, todos los días). También puedes acercarte a un docente, orientador o adulto de confianza.
</div>
<a class="volver" href="<?= $esRecurso ? 'recursos.php' : 'aprender.php' ?>">← Volver a <?= $esRecurso ? 'Recursos' : 'Aprende' ?></a>
<?php include "footer.php"; ?>
