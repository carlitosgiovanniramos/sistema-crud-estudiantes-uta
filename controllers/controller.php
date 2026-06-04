<?php
class ControllerEnlacesPagina{

    public function plantilla(){
        include "views/template.php";
    }

    public function EnlacesPaginasModel(){
        if(isset($_GET["opcion"])){
            $enlacesController=$_GET["opcion"];
        }else{
            $enlacesController="inicio";
        }
        
        $respuesta = ModeloEnlacesPagina::EnlacesPaginasModel($enlacesController);
        include $respuesta;
    }
    
}
?>