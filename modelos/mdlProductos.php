<?php

require_once "conexion.php";


class ModeloProductos{


public static function guardarProducto($data){


$stm = conexion::conectar()->prepare(

"INSERT INTO productos
(nombre,codigo_barras,precio,stock,categoria,fecha_ingreso)

VALUES

(:crearNombre,
 :crearCBarras,
 :crearPrecio,
 :crearStock,
 :crearCategoria,
 :crearF_Ingreso)"

);



$stm->bindParam(":crearNombre",$data["crearNombre"],PDO::PARAM_STR);
$stm->bindParam(":crearCBarras",$data["crearCBarras"],PDO::PARAM_STR);
$stm->bindParam(":crearPrecio",$data["crearPrecio"],PDO::PARAM_STR);
$stm->bindParam(":crearStock",$data["crearStock"],PDO::PARAM_STR);
$stm->bindParam(":crearCategoria",$data["crearCategoria"],PDO::PARAM_STR);
$stm->bindParam(":crearF_Ingreso",$data["crearF_Ingreso"],PDO::PARAM_STR);



if($stm->execute()){

return "OK";

}else{

return "ERROR";

}


}




public static function traerDatos(){

$stm = conexion::conectar()->prepare(

"SELECT 
id_productos,
nombre,
codigo_barras,
precio,
stock,
categoria,
fecha_ingreso
FROM productos"

);

$stm->execute();

return $stm->fetchAll();

}
}