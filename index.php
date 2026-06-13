<?php
//llamar a todos los controladores
require_once "controladores/ctrlPrincipal.php";
require_once "controladores/ctrlProductos.php";



//llamar a todos los modelos
require_once "modelos/mdlProductos.php";

 
$objPrincipal = new Principal();
$objPrincipal->ctrlPrincipal();