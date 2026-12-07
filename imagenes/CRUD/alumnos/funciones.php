<?php
function limpiar($texto){
    $texto = trim($texto);
    $texto = htmlspecialchars($texto);
    return $texto;
}
function ir($pagina){
    header("location:" . $pagina);
    exit;

}
?>