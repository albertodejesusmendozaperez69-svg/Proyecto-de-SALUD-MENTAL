<?php
/**
 * Conexión con la base de datos y herramientas de apoyo.
 *
 * Al incluirse, abre la conexión con MySQL (localhost, usuario root sin
 * contraseña, base salud_mental, puerto 3306) y detiene la página con un
 * mensaje si no se logra. Deja lista la variable $conexion y tres funciones
 * que usan varias páginas: imagen(), slug() y miniatura().
 *
 * @package    SaludMental
 * @subpackage Nucleo
 * @author     [Nombre del integrante C]
 * @version    1.0
 */
$conexion = new mysqli("localhost", "root", "", "salud_mental", 3306);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

/**
 * Prepara la imagen que se mostrará en una sección.
 *
 * Si el archivo existe en la carpeta img/, devuelve la etiqueta <img>; si
 * no, devuelve un recuadro gris para que el diseño no se rompa.
 *
 * @param  string $archivo Nombre del archivo, con extensión.
 * @return string Código HTML listo para imprimir con echo.
 *
 * @example echo imagen("inicio1.jpe");
 */
function imagen($archivo) {
    if ($archivo && file_exists(__DIR__ . "/img/" . $archivo)) {
        return '<img src="img/' . htmlspecialchars($archivo) . '" alt="">';
    }
    return '<div class="ph"></div>';
}

/**
 * Transforma un título en una clave sencilla para direcciones web.
 *
 * Pasa el texto a minúsculas, cambia las letras con acento y la ñ por su
 * versión simple y sustituye los espacios y símbolos por guiones.
 *
 * @param  string $t Título que se quiere convertir.
 * @return string Clave lista para usar en el enlace.
 *
 * @example slug("Estrés escolar"); // "estres-escolar"
 */
function slug($t) {
    $t = mb_strtolower($t, 'UTF-8');
    $t = strtr($t, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}

/**
 * Entrega el archivo de imagen asignado a un tema o recurso.
 *
 * Convierte el título en clave con slug() y la busca en imagenes.php, que
 * se lee una sola vez y se conserva en memoria.
 *
 * @param  string $titulo Título del tema o recurso.
 * @return string Nombre del archivo, o texto vacío si no tiene miniatura.
 *
 * @example echo imagen(miniatura("Ansiedad"));
 */
function miniatura($titulo) {
    static $mapa = null;
    if ($mapa === null) { $mapa = require __DIR__ . "/imagenes.php"; }
    return $mapa[slug($titulo)] ?? "";
}
