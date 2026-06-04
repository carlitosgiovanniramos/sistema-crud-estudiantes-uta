<?php

include "producto.php";

$id = $_GET['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$imagen = $_POST['imagen'];

$res = Producto::actualizar($id, $nombre, $descripcion, $precio, $imagen);

if($res){
    echo json_encode(array("success" => true));
}else{
    echo json_encode(array("success" => false, "errorMsg" => "Error al actualizar producto"));
}

?>