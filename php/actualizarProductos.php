<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar productos del establecimiento</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuActualizarProductos_style.css">
</head>
<body>
    <?php 
        session_start();
        include("conexion.php");
        include("funciones.php");
        accesoModulos();//Función que permite el acceso a los otros módulos del sistema
    ?>
    <div class="contenedor_principal">
        <form method="post" action="actualizarProductos.php">
            <div class="contenedor_form">
                <table>
                    <thead>
                        <th class="tituloPagina">Actualizar información del producto</th>
                    </thead>
                    <tbody>
                        <tr>
                            <div class="container-input">
                                <td><select name="codigoProducto" id="codigoProducto">
                                    <option value="0">Seleccionar producto</option>
                                        <?php 
                                            $resultadoConsultarTodosProductos=consultarTodosProductos($conexion_db);
                                            while($datosProducto=mysqli_fetch_array($resultadoConsultarTodosProductos)){
                                                ?>
                                                <option value="<?php echo $datosProducto["id_producto"]?>"><?php echo $datosProducto["nombre"]?></option>
                                                <?php
                                            }
                                        ?>
                                </select></td>
                            </div>
                            <td><button type="submit" name="enviarCodigo" id="enviarCodigo" class="boton">Mostrar información</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <?php 
        if (isset($_POST["enviarCodigo"])){
            $codigoProductoUsuario=$_POST["codigoProducto"];//Recuperar el código del producto que se desea consultar
            if($codigoProductoUsuario==0){?>
                <div class="contenedor_resultado">
                    <h1>Seleccione un producto válido</h1>
                </div>
                <?php 
            }else{
                $resultadoConsultaProducto=consultarProducto($codigoProductoUsuario, $conexion_db);//Query que recupera la información de la base de datos

                if(mysqli_num_rows($resultadoConsultaProducto)){
                    $_SESSION["codigoProducto"]=$codigoProductoUsuario;//Crear una sesión con el codigo del producto seleccionado

                    $datosProducto=vectorConsulta($resultadoConsultaProducto);//Vector que contiene la información del producto 

                    $proveedorProducto=$datosProducto["id_proveedor"];

                    $resultadoConsultaProveedor=consultarProveedor($proveedorProducto, $conexion_db);//Query que recupera la información de la base de datos
                    $datosProveedor=vectorConsulta($resultadoConsultaProveedor);//Vector que contiene la información del proveedor

                    $proveedorProducto=$datosProveedor["nombre"];
                    ?>
                    <div class="contenedor_resultado">
                        <form action="actualizarProductos.php" method="post">
                            <div class="contenedor_form">
                                <table>
                                    <thead>
                                        <th>Nombre</th>
                                        <div class="contenedor-input">
                                            <th><input type="text" id="nuevoNombre" name="nuevoNombre" placeholder=<?php echo $datosProducto["nombre"]?>></th>
                                        </div>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Precio</td>
                                            <div class="contenedor-input">
                                                <td><input type="text" id="nuevoPrecio" name="nuevoPrecio"  placeholder=<?php echo "$". $datosProducto["precio"]?>></td>
                                            </div>
                                                                            
                                        </tr>
                                        <tr>
                                            <td>Cantidad</td>
                                            <div class="contenedor-input">
                                                <td><input type="text" id="nuevaCantidad" name="nuevaCantidad" placeholder=<?php echo $datosProducto["cantidad"]?>></td>
                                            </div>                                   
                                        </tr>
                                        <tr>
                                            <td>Proveedor</td>
                                            <div class="contenedor-input">
                                                <td><input type="text" id="nuevoProveedor" name="nuevoProveedor"  placeholder=<?php echo $proveedorProducto?>></td>
                                            </div>
                                        </tr>
                                        <tr>
                                            <td><button type="submit" class="boton" id="actualizarInfo" name="actualizarInfo">Actualizar información</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>        
                        </form>
                    </div>
                    <?php   
                }else{
                    ?>
                    <div class="contenedor_resultado">
                        <h1>Producto no encontrado</h1>
                    </div>
                    <?php 
                } 
            }       
        }
        if(isset($_POST["actualizarInfo"])){
            $codigoProducto=$_SESSION["codigoProducto"];
           
            $nuevoNombre=$_POST["nuevoNombre"];
            $nuevoPrecio=$_POST["nuevoPrecio"];
            $nuevaCantidad=$_POST["nuevaCantidad"];
            $nuevoProveedor=$_POST["nuevoProveedor"];

            $resultadoConsultaProducto=consultarProducto($codigoProducto, $conexion_db);//Query que recupera la información de la base de datos
            if(mysqli_num_rows($resultadoConsultaProducto)){
                

                $datosProducto=vectorConsulta($resultadoConsultaProducto);//Vector que contiene la información del producto 

                $nombreProducto=$datosProducto["nombre"];
                $precioProducto=$datosProducto["precio"];
                $cantidadProducto=$datosProducto["cantidad"];
                $proveedorProducto=$datosProducto["id_proveedor"];

                $resultadoConsultaProveedor=consultarProveedor($proveedorProducto, $conexion_db);//Query que recupera la información de la base de datos
                $datosProveedor=vectorConsulta($resultadoConsultaProveedor);//Vector que contiene la información del proveedor

                $proveedorProducto=$datosProveedor["nombre"];

                //Actualizar nombre del producto
                if ($nuevoNombre!=""){
                    $nuevoNombre=$nuevoNombre;
                }else{
                    $nuevoNombre=$nombreProducto;
                }
                //Actualizar precio del producto
                if ($nuevoPrecio!=""){
                    $nuevoPrecio=$nuevoPrecio;
                }else{
                    $nuevoPrecio=$precioProducto;
                }
                //Actualizar cantidad del producto
                if ($nuevaCantidad!=""){
                    $nuevaCantidad=$nuevaCantidad;
                }else{
                    $nuevaCantidad=$cantidadProducto;
                }
                //Actualizar proveedor del producto
                if ($nuevoProveedor!=""){
                    $nuevoProveedor=$nuevoProveedor;
                    
                    $queryVerificarProveedor="SELECT * FROM proveedores WHERE nombre='$nuevoProveedor'";//Query que verifica si el nuevo proveedor se encuentra en la base de datos
                    $resultadoVerificarProveedor=mysqli_query($conexion_db, $queryVerificarProveedor);

                    if(mysqli_num_rows($resultadoVerificarProveedor)){//Si el nuevo proveedor ya se encuentra en el sistema
                        $datosNuevoProveedor=vectorConsulta($resultadoVerificarProveedor);
                        $nuevoProveedor=$datosNuevoProveedor["id_proveedor"];

                        //Query para actualizar la información del proveedor que ya se encuentra en el sistema
                        $resultadoActualizaProducto=actualizarProducto($codigoProducto, $nuevoNombre,$nuevoPrecio, $nuevaCantidad, $nuevoProveedor,$conexion_db);

                        if($resultadoActualizaProducto==True){
                            ?>
                                <div class="contenedor_resultado">
                                    <h1>La información ha sido actualizada</h1>
                                    <meta http-equiv="refresh" content="2">
                                </div>
                            <?php 
                        }else{
                            ?>
                                <div class="contenedor_resultado">
                                    <h1>Error a la  hora de actualizar el producto</h1>
                                </div>
                            <?php 
                        }

                    }else{//Si el nombre del proveedor no se encuentra en la base de datos 
                            ?>
                            <div class="contenedor_resultado">
                                <h1>El proveedor <?php echo $nuevoProveedor ?>, no se encuentra registrado en el sistema</h1>
                            </div>
                            <div class="contenedor_resultado">
                                <form action="actualizarProductos.php" method="post"><!--Formulario para añadir al nuevo proveedor al sistema -->
                                    <div class="contenedor_form">
                                        <table>
                                            <thead>
                                                <th><b>Agregar nuevo proveedor al sistema</b></th>
                                            </thead>
                                            <tbody>
                                                <div class="contenedor-input">
                                                    <tr>
                                                        <td><input type="text" name="idProveedor" id="idProveedor" placeholder="Identificación del Proveedor"></td>
                                                    </tr>   
                                                </div>
                                                
                                                <div class="contenedor-input">
                                                    <tr>
                                                        <td><input type="text" name="nombreProveedor" id="nombreProveedor" placeholder="Nombre"></td>
                                                    </tr>
                                                </div>
                                                <div class="contenedor-input">
                                                    <tr>
                                                        <td><input type="text" name="direccionProveedor" id="direccionProveedor" placeholder="Dirección"></td>
                                                    </tr>
                                                </div>
                                                <div class="contenedor-input">
                                                    <tr>
                                                        <td><input type="text" name="telefonoProveedor" id="telefonoProveedor" placeholder="Teléfono"></td>
                                                    </tr>
                                                </div>
                                                <tr>
                                                    <td><button type="submit" id="agregarProveedor" name="agregarProveedor" class="boton">Agregar</button></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>      
                                </form>
                            </div>
                        <?php 
                    }
                }else{
                    $nuevoProveedor=$proveedorProducto;//Recuperar información del nuevo proveedor
                    $nuevoProveedor=$datosProducto["id_proveedor"];

                    $resultadoActualizaProducto=actualizarProducto($codigoProducto, $nuevoNombre,$nuevoPrecio, $nuevaCantidad, $nuevoProveedor,$conexion_db);//Query para actualizar la nueva información del sistema
                    
                    if($resultadoActualizaProducto==True){
                        ?>
                            <div class="contenedor_resultado">
                                <h1>La información ha sido actualizada</h1>
                                <meta http-equiv="refresh" content="2">
                            </div>
                        <?php 
                    }else{
                        ?>
                            <div class="contenedor_resultado">
                                <h1>Error a la  hora de actualizar el producto</h1>
                            </div>
                        <?php 
                    }
                }  
            }
            ?>
        <?php
        }
        if(isset($_POST["agregarProveedor"])){//Si el usuario desea agregar un nuevo proveedor al sistema
            //Recuperar información del nuevo proveedor
            $nuevoIdProveedor=$_POST["idProveedor"];
            $nuevoNombreProveedor=$_POST["nombreProveedor"];
            $nuevaDireccionProveedor=$_POST["direccionProveedor"];
            $nuevoTelefonoProveedor=$_POST["telefonoProveedor"];
         
            $resultadoVerificarProveedor=consultarProveedor($nuevoIdProveedor,$conexion_db);//Query para verificar si el id del proveedor ya se encuentra en la base de datos
         
            if(mysqli_num_rows($resultadoVerificarProveedor)){
                ?>
                <div class="contenedor_resultado">
                    <table>
                        <tr><td>La identificación ingresada es inválida</td></tr>
                        <tr><td>Le solicitamos ingresar un identificación diferente</td></tr>
                    </table>
                </div>
                <?php 
            }else{
                $resultadoAgregarProveedor=agregarProveedor($nuevoIdProveedor, $nuevoNombreProveedor, //Query para agregar al nuevo proveedor en la base de datos
                $nuevaDireccionProveedor, $nuevoTelefonoProveedor, $conexion_db);
         
                if($resultadoAgregarProveedor==True){
                    ?>
                    <div class="contenedor_resultado">
                        <table>
                            <th>El nuevo proveedor se encuentra registrado en nuestro sistema</th>
                            <tr><td>Le solicitamos volver a ingresar la información del producto para su correcta actualización</td></tr>
                            <meta http-equiv="refresh" content="2">
                        </table>
                    </div>
                    <?php 
                }else{
                    ?>
                    <div class="contenedor_resultado">
                        <h1>Error al agregar al nuevo proveedor en nuestro sistema</h1>
                    </div>
                    <?php 
                }   
            }
        }
    ?>         
</body>
</html>