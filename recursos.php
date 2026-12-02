<?php
/**
 * Sección con herramientas para el día a día.
 *
 * Recorre la tabla recursos y muestra cada elemento con su miniatura, su
 * nombre, una descripción corta y el botón Ver más, que lleva a la página
 * del recurso. Las miniaturas se eligen con miniatura() (imagenes.php).
 *
 * La imagen del encabezado se cambia en la llamada a imagen().
 *
 * @package    SaludMental
 * @subpackage Paginas
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
?>
<?php $pagina = "recursos"; $titulo = "Recursos"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Recursos</h1>
        <p>Herramientas y materiales que pueden ayudarte en tu día a día.</p>
    </div>
    <?= imagen("recursos.jpe") ?>
</section>
<section>
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, imagen FROM recursos ORDER BY id");
    while ($x = $r->fetch_assoc()) {
        echo '<div class="recurso">' . imagen(miniatura($x["titulo"])) . '<div><h3>' . htmlspecialchars($x["titulo"]) .
             '</h3><p>' . htmlspecialchars($x["descripcion"]) . '</p><a class="boton" href="tema.php?t=' . slug($x["titulo"]) . '">Ver más</a></div></div>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
