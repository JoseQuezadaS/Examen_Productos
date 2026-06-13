<?php

class ControladorProductos{


    public function ctrlGuardarProducto(){


        if(
            isset($_POST["crearNombre"]) &&
            isset($_POST["crearCBarras"]) &&
            isset($_POST["crearPrecio"]) &&
            isset($_POST["crearStock"]) &&
            isset($_POST["crearCategoria"]) &&
            isset($_POST["crearF_Ingreso"])
        ){


            $data = array(

                "crearNombre"=>$_POST["crearNombre"],
                "crearCBarras"=>$_POST["crearCBarras"],
                "crearPrecio"=>$_POST["crearPrecio"],
                "crearStock"=>$_POST["crearStock"],
                "crearCategoria"=>$_POST["crearCategoria"],
                "crearF_Ingreso"=>$_POST["crearF_Ingreso"]

            );


            $res = ModeloProductos::guardarProducto($data);


            if($res=="OK"){

                echo '<script>

                Swal.fire({
                    icon:"success",
                    title:"Producto guardado correctamente",
                    showConfirmButton:true,
                    confirmButtonText:"Cerrar"

                }).then(function(result){

                    if(result.value){
                        window.location="productos";
                    }

                })

                </script>';

            }


        }


    }



    public function ctrlCargarDatos(){

        return ModeloProductos::traerDatos();

    }


}