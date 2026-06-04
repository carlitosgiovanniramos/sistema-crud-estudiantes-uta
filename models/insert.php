<?php

include "producto.php";

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$imagen = $_POST['imagen'];

$resultado = Producto::insertar(
    $nombre,
    $descripcion,
    $precio,
    $imagen
);


if($resultado){
    echo json_encode(array(
        "success" => true
    ));
}else{
    echo json_encode(array(
        "errorMsg" => $conn->error
    ));
}

?>