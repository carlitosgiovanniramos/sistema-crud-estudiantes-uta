<?php

session_start();

include "conexion.php";

$totalVenta = 0;

if(isset($_SESSION['carrito'])){

    foreach($_SESSION['carrito'] as $producto){

        $subtotal = $producto['precio'] * $producto['cantidad'];
        $totalVenta += $subtotal;
    }
}

if($totalVenta > 0){

    $sqlVenta = "INSERT INTO ventas(fecha, total)
                 VALUES(NOW(), '$totalVenta')";

    $conn->query($sqlVenta);

    $venta_id = $conn->insert_id;
    $_SESSION['ultima_venta'] = $venta_id;
    
    foreach($_SESSION['carrito'] as $producto){

        $id_producto = $producto['id'];
        $cantidad = $producto['cantidad'];
        $subtotal = $producto['precio'] * $producto['cantidad'];

        $sqlDetalle = "INSERT INTO detalle_venta
                       (venta_id, producto_id, cantidad, subtotal)
                       VALUES
                       ('$venta_id', '$id_producto', '$cantidad', '$subtotal')";

        $conn->query($sqlDetalle);
    }

    $_SESSION['carrito'] = array();
}

header("Location: ../index.php?opcion=servicios");
exit();

?>