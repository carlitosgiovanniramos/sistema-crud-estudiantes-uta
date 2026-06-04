<?php

class ModeloEnlacesPagina {

    public static function EnlacesPaginasModel($enlaceModel) {

        if (
            $enlaceModel == "inicio" ||
            $enlaceModel == "servicios" ||
            $enlaceModel == "contactanos" ||
            $enlaceModel == "nosotros"
        ) {

            $pagina = "views/" . $enlaceModel . ".php";

        } else {

            $pagina = "views/inicio.php";
        }

        return $pagina;
    }
}

?>