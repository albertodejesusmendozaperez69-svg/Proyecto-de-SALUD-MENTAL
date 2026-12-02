<?php
/**
 * Página de bienvenida del sitio.
 *
 * Es lo primero que ve la persona al entrar. Presenta el mensaje principal
 * ("Tu salud mental importa"), cuatro accesos rápidos hacia las secciones
 * del sitio y los temas que se consideran destacados.
 *
 * Para los destacados consulta la base de datos y pide a miniatura() la
 * imagen de cada uno. Necesita header.php y footer.php.
 *
 * @package    SaludMental
 * @subpackage Paginas
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
?>
<?php $pagina = "inicio"; $titulo = "Inicio"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Tu salud mental importa</h1>
        <p>Aquí encontrarás información, recursos y herramientas para tu bienestar.</p>
        <a class="boton" href="aprender.php">Explorar</a>
    </div>
    <?= imagen("inicio1.jpe") ?>
</section>

<h2 class="centro">Accesos rápidos</h2>
<section class="grid4">
    <a class="tarjeta" href="aprender.php"><span class="icono">📖</span><b>Aprende</b>Conoce más sobre tu salud mental</a>
    <a class="tarjeta" href="recursos.php"><span class="icono">🧰</span><b>Recursos</b>Herramientas y recomendaciones</a>
    <a class="tarjeta" href="salud-fisica.php"><span class="icono">💚</span><b>Salud Física</b>Cuida tu cuerpo también</a>
    <a class="tarjeta" href="ayuda.php"><span class="icono">📞</span><b>Ayuda</b>Líneas de emergencia y contacto</a>
</section>

<h2 class="centro">Temas destacados</h2>
<section class="grid4">
    <?php
    $r = $conexion->query("SELECT titulo, imagen FROM temas WHERE destacado = 1 ORDER BY id LIMIT 4");
    while ($t = $r->fetch_assoc()) {
        echo '<div class="tema">' . imagen(miniatura($t["titulo"])) . '<b>' . htmlspecialchars($t["titulo"]) .
             '</b><a class="mas" href="tema.php?t=' . slug($t["titulo"]) . '">Más información →</a></div>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
