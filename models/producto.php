<?php
include "conexion.php";

class Producto{

    public static function listar(){
        global $conn;
        return $conn->query("SELECT * FROM productos");
    }

    public static function insertar($nombre,$descripcion,$precio,$imagen){
        global $conn;
        return $conn->query("INSERT INTO productos(nombre,descripcion,precio,imagen) VALUES('$nombre','$descripcion','$precio','$imagen')");
    }

    public static function actualizar($id,$nombre,$descripcion,$precio,$imagen){
        global $conn;
        return $conn->query("UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio', imagen='$imagen' WHERE id='$id'");
    }

    public static function eliminar($id){
        global $conn;
        return $conn->query("DELETE FROM productos WHERE id='$id'");
    }
}
?>