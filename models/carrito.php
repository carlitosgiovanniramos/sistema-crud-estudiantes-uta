<?php

session_start();

if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = array();
}

if(isset($_POST['agregar'])){

    $id = $_POST['id_producto'];
    $nombre = $_POST['nombre_producto'];
    $precio = $_POST['precio_producto'];
    $cantidad = $_POST['cantidad'];

    $existe = false;

    foreach($_SESSION['carrito'] as $indice => $producto){

        if($producto['id'] == $id){

            $_SESSION['carrito'][$indice]['cantidad'] += $cantidad;
            $existe = true;
            break;
        }
    }

    if(!$existe){

        $_SESSION['carrito'][] = array(
            "id" => $id,
            "nombre" => $nombre,
            "precio" => $precio,
            "cantidad" => $cantidad
        );
    }
}

if(isset($_POST['quitar'])){

    $idQuitar = $_POST['id_quitar'];

    foreach($_SESSION['carrito'] as $indice => $producto){

        if($producto['id'] == $idQuitar){

            unset($_SESSION['carrito'][$indice]);
            $_SESSION['carrito'] = array_values($_SESSION['carrito']);
            break;
        }
    }
}
if(isset($_POST['nueva_cantidad'])){
    $idActualizar = $_POST['id_actualizar'];
    $nuevaCantidad = $_POST['nueva_cantidad'];

    foreach($_SESSION['carrito'] as $indice => $producto){
        if($producto['id'] == $idActualizar){
            $_SESSION['carrito'][$indice]['cantidad'] = $nuevaCantidad;
            break;
        }
    }
}
header("Location: ../index.php?opcion=servicios");
exit();

?>