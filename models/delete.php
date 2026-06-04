<?php

include "producto.php";

$id = $_POST['id'];

$res = Producto::eliminar($id);

if($res){
    echo json_encode(array("success" => true));
}else{
    echo json_encode(array("success" => false, "errorMsg" => "Error al eliminar producto"));
}

?>