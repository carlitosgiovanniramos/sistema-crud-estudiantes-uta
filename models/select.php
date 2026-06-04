<?php

include "producto.php";

$respuesta = Producto::listar();
$rows = array();

while($fila = $respuesta->fetch_assoc()){
    $rows[] = $fila;
}

echo json_encode(array(
    "total" => count($rows),
    "rows" => $rows
));

?>