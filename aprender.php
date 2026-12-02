<?php
/**
 * Sección donde se explican los temas de salud mental.
 *
 * Presenta una tarjeta por cada tema guardado en la base de datos, con su
 * icono, nombre y una invitación a leer más. Al hacer clic, la persona pasa
 * a la página de ese tema (tema.php), cuya dirección se arma con slug().
 *
 * La imagen del encabezado se puede cambiar en la llamada a imagen().
 * Necesita header.php y footer.php.
 *
 * @package    SaludMental
 * @subpackage Paginas
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
?>
<?php $pagina = "aprende"; $titulo = "Aprende"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Aprende</h1>
        <p>Infórmate y aprende sobre temas importantes para tu bienestar mental.</p>
    </div>
    <?= imagen("aprende.jpe") ?>
</section>
<section class="grid3">
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, icono FROM temas ORDER BY id");
    while ($t = $r->fetch_assoc()) {
        echo '<a class="tarjeta" href="tema.php?t=' . slug($t["titulo"]) . '"><span class="icono">' . $t["icono"] .
             '</span><b>' . htmlspecialchars($t["titulo"]) . '</b>' . htmlspecialchars($t["descripcion"]) . ' →</a>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
