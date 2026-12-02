<?php
/**
 * Parte superior que comparten todas las páginas.
 *
 * Carga la conexión a la base de datos, abre el documento HTML, enlaza la
 * hoja de estilos y dibuja la barra de ayuda, el logo y el menú, resaltando
 * la opción de la página actual. Cada página debe definir antes $pagina y
 * $titulo. Deja abierta la etiqueta <main>, que cierra footer.php.
 *
 * @package    SaludMental
 * @subpackage Plantillas
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
?>
<?php require_once __DIR__ . "/conexion.php"; $pagina = $pagina ?? ""; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Bienestar - <?= htmlspecialchars($titulo ?? "Salud mental") ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">Línea de la Vida 800 911 2000 · Necesito ayuda ahora</div>
<header class="cabecera">
    <div class="marca">
        <img src="img/logocecy.webp" alt="Logo Tu Bienestar" class="logo">
        <div><strong>Tu Bienestar</strong><br>La salud mental también importa</div>
    </div>
    <nav>
        <?php
        $menu = ["inicio" => ["index.php", "Inicio"], "aprende" => ["aprender.php", "Aprende"],
                 "recursos" => ["recursos.php", "Recursos"], "ayuda" => ["ayuda.php", "Ayuda"]];
        foreach ($menu as $clave => $m) {
            $activo = ($pagina === $clave) ? ' class="activo"' : '';
            echo "<a href=\"{$m[0]}\"$activo>{$m[1]}</a>";
        }
        ?>
    </nav>
</header>
<main>
