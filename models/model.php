<?php
class ModeloEnlacesPaginas {
    public static function EnlacesPaginasModelo($enlaceModelo) {
        if($enlaceModelo == "inicio"
        || $enlaceModelo == "nosotros"
        || $enlaceModelo == "servicios"
        || $enlaceModelo == "contactanos") {
            $module = "views/". $enlaceModelo . ".php";
        } else {
            $module = "views/inicio.php";
        }
        return $module;
    }
}
?>