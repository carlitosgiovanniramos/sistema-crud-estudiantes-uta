<?php
class ControllerEnlacesPaginas {

public function Plantilla() {
    include "views/template.php";
}
    public function EnlacesPaginasModelo() {
        if(isset($_GET["opcion"])) {
            $enlace = $_GET["opcion"];
        } else {
            $enlace = "inicio";
        }
        $respuesta = ModeloEnlacesPaginas::EnlacesPaginasModelo($enlace);
        include $respuesta;
    }
}
?>