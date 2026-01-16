<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura pedido</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuGenerarFactura_style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <?php
        session_start();
        $codigoFactura=$_GET["codFactura"];
        $_SESSION["codigoFactura"]=$codigoFactura;
        $codigoFactura=$_SESSION["codigoFactura"];

        include("conexion.php");
        include("funciones.php");
        accesoModulos();//Función que permite el acceso a los otros módulos del sistema

       $resultadoDatosFactura=recuperarFactura($conexion_db, $codigoFactura);
       $datosFactura=vectorConsulta($resultadoDatosFactura);

       $documentoEmpleado=$datosFactura["num_documento_empleados"];
       $resultadoDatosEmpleado=consultarEmpleado($documentoEmpleado, $conexion_db);
       $datosEmpleado=vectorConsulta($resultadoDatosEmpleado);

       $clienteVenta=$datosFactura["clienteVenta"];

       $validacionProveedor="PR";
       $validacionCliente="CL";

        if (strstr($codigoFactura, $validacionProveedor)){
            $resultadoDatosProveedor=consultarProveedor($clienteVenta, $conexion_db);
            $datosClienteVenta=vectorConsulta($resultadoDatosProveedor);
            $nombreCliente=$datosClienteVenta["nombre"]; ?>
            <div class="contenedor_principal">
                <form method="get">
                    <table>
                        <thead>
                            <div class="tituloPagina">Factura Nº <?php echo $codigoFactura?></div>
                        </thead>
                        <tbody>
                            <th class="encabezados">Fecha:</th>
                            <th class=datos_factura><?php echo $datosFactura["fecha"] ?></th>
                            <tr>
                                <td class="encabezados">Proveedor:</td>
                                <td class=datos_factura><?php echo $nombreCliente ?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Cantidad:</td>
                                <td class=datos_factura><?php echo $datosFactura["cantidad"] ." unidades" ?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Monto:</td>
                                <td class=datos_factura><?php echo "$".$datosFactura["monto_factura"] ?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Empleado:</td>
                                <td class=datos_factura><?php echo $datosEmpleado["nombre"] . " ".$datosEmpleado["apellido"]?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Nº Identificación:</td>
                                <td class=datos_factura><?php echo $datosFactura["num_documento_empleados"] ?></td>
                            </tr>
                            <tr>
                                <td><a href="menu.php" class="redireccion"> Regresar al menú principal</a></td>
                                <td>
                                    <div class="text-right mb-2">
                                        <a href="../fpdf/PruebaV.php?codFactura=<?php echo $codigoFactura?>" target="_blank" class="redireccion"><i class="bi bi-filetype-pdf"></i>Imprimir factura<input type="submit" value="<?php echo $codigoFactura?>" name="codFactura" id="codFactura"></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                </form>
            </div>
            <?php
        }else if(strstr($codigoFactura, $validacionCliente)){
            $resultadoDatosCliente=consultarCliente($clienteVenta, $conexion_db);
            if(mysqli_num_rows($resultadoDatosCliente)){
                $datosClienteVenta=vectorConsulta($resultadoDatosCliente);
                $nombreCliente=$datosClienteVenta["nombre"];
            }else{
                $nombreCliente="Desconocido";
            } ?>
            <div class="contenedor_principal">
                <form method="post" action="generarFactura.php">
                    <table>
                        <thead>
                            <div class="tituloPagina">Factura Nº <?php echo $codigoFactura?></div>
                        </thead>
                        <tbody>
                            <th class="encabezados">Fecha:</th>
                            <th class=datos_factura><?php echo $datosFactura["fecha"] ?></th>
                            <tr>
                                <td class="encabezados">Cliente:</td>
                                <td class=datos_factura><?php echo $nombreCliente ?></td>
                            </tr>
                            <tr>
                                <td class="tituloProductos">Productos</td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <table>
                                        <th class="encabezados">Nombre</th>
                                        <th class="encabezados">Precio unitario</th>
                                        <?php
                                            $subtotal=0;
                                            $resultadoProductosCliente=obtenerProductosCliente($codigoFactura, $conexion_db);
                                            while($productos=mysqli_fetch_array($resultadoProductosCliente)){ 
                                                $idProducto=$productos["id_producto"];
                                                $datosProducto=vectorConsulta(consultarProducto($idProducto, $conexion_db)); 
                                                ?>
                                                <tr>
                                                    <td style=" width: 300px;"><?php echo $datosProducto["nombre"]?></td>
                                                    <td style=" width: 200px;"><?php echo "$".$datosProducto["precio"]?></td>
                                                </tr>
                                            <?php 
                                                $valorFinal=$datosProducto["precio"]*$productos["cantidad"];
                                                $subtotal=$subtotal+$valorFinal;
                                            }
                                        ?>
                                        <tr>
                                            <td>IVA</td>
                                            <td>
                                                <?php
                                                    $IVA=$datosFactura["monto_factura"]-$subtotal;
                                                    echo "$".$IVA;
                                                ?>       
                                            </td>
                                            <td></td>
                                        </tr>
                                    </table>
                                </td>
                                <td>
                                    <table>
                                        <th class="encabezados">Cantidad</th>
                                        <th class="encabezados">Valor final</th>
                                         <?php
                                            $resultadoProductosCliente=obtenerProductosCliente($codigoFactura, $conexion_db);
                                            while($productos=mysqli_fetch_array($resultadoProductosCliente)){ 
                                                $idProducto=$productos["id_producto"];
                                                $datosProducto=vectorConsulta(consultarProducto($idProducto, $conexion_db)); 
                                                ?>
                                                <tr>
                                                    <td style=" width: 200px; text-align:center"><?php echo $productos["cantidad"]?></td>
                                                    <td style=" width: 200px; text-align:center">
                                                        <?php $valorFinal=$datosProducto["precio"]*$productos["cantidad"];
                                                            echo "$".$valorFinal ?>
                                                    </td>
                                                </tr>
                                            <?php 
                                            }
                                        ?>
                                        

                                    </table>
                                </td>
                            </tr>

                            <tr>
                                <td class="encabezados">Cantidad:</td>
                                <td class=datos_factura><?php echo $datosFactura["cantidad"] ." unidades" ?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Valor compra:</td>
                                <td class=datos_factura><?php echo "$".$datosFactura["monto_factura"] ?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Empleado:</td>
                                <td class=datos_factura><?php echo $datosEmpleado["nombre"] . " ".$datosEmpleado["apellido"]?></td>
                            </tr>
                            <tr>
                                <td class="encabezados">Nº Identificación:</td>
                                <td class=datos_factura><?php echo $datosFactura["num_documento_empleados"] ?></td>
                            </tr>
                            <?php 
                            
                            ?>
                            <tr>
                                <td><a href="menu.php" class="redireccion"> Regresar al menú principal</a></td>
                                <td>
                                    <div class="text-right mb-2">
                                        <a href="factura.php" target="_blank" class="redireccion" name="imprimir" id="imprimir"><i class="bi bi-filetype-pdf"></i>Imprimir factura</a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                </form>
            </div>
            <?php
        }
    ?>
</body>
</html>
