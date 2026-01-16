<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar venta</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuVentas_style.css">
</head>
<body>
    <?php 
        session_start();
        //Datos del empleado
        $documentoEmpleado=$_SESSION["documento"];
        
        include("conexion.php");
        include("funciones.php");

        date_default_timezone_set("America/Bogota");
        $fechaActual=date("Y-m-d");

        accesoModulos();//Función que permite el acceso a los otros módulos del sistema
        if(isset($_SESSION["clienteVenta"])){//Condición que evalúa si ya habia un cliente realizando una compra
            $clienteFacturado=$_SESSION["clienteVenta"];

            $nombreCliente=$clienteFacturado;

        }else{
            $_SESSION["clienteVenta"]=random_int(100,1000);//Crear un número aletorio que identifique al cliente durante su compra
            $clienteFacturado=$_SESSION["clienteVenta"];//Iniciar la sesión del cliente en el programa

            $nombreCliente=$clienteFacturado; //Determinar el nombre del cliente para mostrar en pantalla
        }
        if(isset($_POST["enviarCliente"])){//Condición que evalúa si se ingreso un número de documento almacenado en la base de datos
            $idCliente=$_POST["idCliente"];
            $_SESSION["clienteVenta"]=$idCliente;
            $clienteFacturado=$_SESSION["clienteVenta"];

            $resultadoConsultarCliente=consultarCliente($clienteFacturado, $conexion_db);

            if(mysqli_num_rows($resultadoConsultarCliente)){
                $datosCliente=vectorConsulta($resultadoConsultarCliente);

                $nombreCliente=$datosCliente["nombre"]. " ".$datosCliente["apellido"];//Nombre del cliente registrado
            }else{
                echo "El cliente no se encuentra registrado en el sistema";
            }
        }
        $efectivoCliente=0;    
        
        
    ?>
    <div class="contenedor">
        <!--Contenedor con la informacion de la venta-->
        <div class="contenedor_principal">
            <!--Contenedor con la informacion del cliente-->
            <div class="contenedor_secundario">
                <h1>Cliente <?php echo $nombreCliente?> </h1>
                <!--Formulario para reconocer un cliente registrado en el sistema-->
                <form action="realizarVenta.php" method="post">
                    <div class="contenedor_form">
                        <table>
                            <div class="contenedor-input">
                                <th><input type="text" name="idCliente" id="idCliente" placeholder="Número de documento"></th>
                            </div>
                            <th><button type="submit" name="enviarCliente" id="enviarCliente" class="boton">Consultar</button></th>
                        </table>
                    </div>
                </form>     
                
            </div>
            <div class="contenedor_terciario">
                <h1>Tienda...</h1>
                <form action="realizarVenta.php" method="post">
                    <div class="contenedor_form">
                         <table>
                            <div class="contenedor-input">
                                <th>
                                    <select name="codProducto" id="codProducto">
                                        <option value="0">Seleccionar producto</option>
                                        <?php 
                                            $resultadoConsultarTodosProductos=consultarTodosProductos($conexion_db);
                                            while($datosProducto=mysqli_fetch_array($resultadoConsultarTodosProductos)){
                                                ?>
                                                <option value="<?php echo $datosProducto["id_producto"]?>"><?php echo $datosProducto["nombre"]?></option>
                                                <?php
                                            }
                                        ?>
                                    </select>
                                </th>
                            </div>
                            <div class="contenedor-input">
                                <th><input type="text" name="cantidadProducto" id="cantidadProducto" placeholder="Cantidad"></th>
                            </div>
                            <th><button type="submit" name="enviarCodigo" id="enviarCodigo" class="boton">Enviar</button></th>
                        </table>
                    </div>
                </form>
                <?php
                $resultadoConsultarCarrito=consultarProductosCarritoEnEspera($clienteFacturado, $conexion_db);
                if (mysqli_num_rows($resultadoConsultarCarrito)){?>
                    <div class="contenedor_productos">
                        <table>
                            <thead>
                                <th class="encabezado_producto">Nombre producto</th>
                                <th class="encabezado_producto">Precio unitario</th>
                                <th class="encabezado_producto">Cantidad</th>
                                <th class="encabezado_producto">Valor compra</th>
                            </thead>
                            <tbody>
                                <?php 
                                $totalVenta=0;
                                $totalProductos=0;
                                while ($datosCarrito=mysqli_fetch_array($resultadoConsultarCarrito)){ 
                                    $idProducto=$datosCarrito["id_producto"];
                                            
                                    $resultadoConsultarProducto=consultarProducto($idProducto, $conexion_db);
                                    $datosProducto=vectorConsulta($resultadoConsultarProducto);

                                    ?>
                                    <tr>
                                        <td ><?php echo $datosProducto["nombre"] ?></td>
                                        <td><?php echo "$".$datosProducto["precio"] ?></td>
                                        <td>
                                            <?php echo $datosCarrito["cantidad"];
                                            $cantidadProducto=$datosCarrito["cantidad"];
                                            $totalProductos=$totalProductos+$cantidadProducto;?>
                                        </td>
                                        <td><?php 
                                            $valorProducto=$cantidadProducto*$datosProducto["precio"];
                                            echo "$".$valorProducto;

                                            $totalVenta=$totalVenta+$valorProducto;?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <td>IVA</td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <?php $iva=$totalVenta*0.19;
                                        $iva=intval($iva);
                                        echo "$".$iva; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><b>Total</b></td>
                                    <td class="total_venta">
                                        <?php $totalVenta=$totalVenta+$iva;
                                        echo "$".$totalVenta?>
                                    </td>
                                </tr>
                            </tbody> 
                            <tfooter>
                        </table>
                            <!--Formulario para enviar el efectivo correspondiente a la compra-->
                            <tr>
                                <td>
                                    <form action="realizarVenta.php" method="post">
                                        <div class="contenedor_form">
                                            <table>
                                                <div class="contenedor-input">
                                                    <th><input type="text" name="efectivoCliente" id="efectivoCliente" placeholder="Efectivo del cliente"></th>
                                                </div>
                                                <th><button type="submit" name="enviarEfectivo" id="enviarEfectivo" class="boton">Enviar</button></th>
                                            </table>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </tfooter>
                       
                    </div>
                <?php }else{?>
                    <div class="contenedor_productos">
                        <table>
                            <thead>
                                <th class="encabezado_producto">Nombre producto</th>
                                <th class="encabezado_producto">Precio unitario</th>
                                <th class="encabezado_producto">Cantidad</th>
                                <th class="encabezado_producto">Valor compra</th>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                <?php }

                if(isset($_POST["enviarCodigo"])){
                    $codProducto=$_POST["codProducto"];

                    if($codProducto==0){
                        echo "<script> 
                            alert('Selecciona un producto válido')
                            window.location='realizarVenta.php';
                        </script>";
                    }else{
                        $_SESSION["productoSeleccionado"]=$codProducto;
                        $cantidadProducto=$_POST["cantidadProducto"];

                        $estadoProducto='En espera';

                        $resultadoAgregarProducto=agregarProductoCarrito($fechaActual, $clienteFacturado, $codProducto,$cantidadProducto,$estadoProducto, $conexion_db);
                        if($resultadoAgregarProducto==True){?>
                            <meta http-equiv="refresh" content="0;url=realizarVenta.php"
                        <?php
                        }
                    }   
                }
                if(isset($_POST["enviarEfectivo"])){
                    $efectivoCliente=$_POST["efectivoCliente"];
                    $cambioCliente=$efectivoCliente-$totalVenta;
                    $estadoProducto="Pago exitoso"
                    ?>
                    <div class="contenedor_productos">
                        <table>
                            <thead>
                                <th>Efectivo:</th>
                                <th class="total_venta"><?php echo "$".$efectivoCliente ?></th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Cambio</td>
                                    <td class="total_venta"><?php echo "$".$cambioCliente?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                <?php  
                    $codigoFactura=random_int(100,1000);
                    $codigoFactura="CL".$codigoFactura;

                    $queryVerificarCodigoFactura="SELECT * FROM facturas WHERE id_factura='$codigoFactura'";
                    $resultadoVerificarCodigo=mysqli_query($conexion_db, $queryVerificarCodigoFactura);

                    if(mysqli_num_rows($resultadoVerificarCodigo)){
                        $codigoFactura=random_int(100,1000);
                        $codigoFactura="CL".$codigoFactura;
                    }


                    $resultadoPagarFactura=pagarFactura($codigoFactura, $fechaActual,$clienteFacturado, $totalProductos, $totalVenta,$documentoEmpleado,$conexion_db);

                    if($resultadoPagarFactura==True){
                        $estadoCarrito="UPDATE carrito SET estadoProducto='$estadoProducto', id_factura='$codigoFactura' WHERE num_documento_cliente='$clienteFacturado'";
                        $resultadoEstadoCarrito=mysqli_query($conexion_db, $estadoCarrito);

                        if($resultadoEstadoCarrito==True){
                            ?>
                            <tr>
                                <td><a href="generarFactura.php?codFactura=<?php echo $codigoFactura?>" class="textoComplemento">Generar factura<input type="submit" value="<?php echo $codigoFactura?>" name="codFactura" id="codFactura"></a></td>
                            </tr>
                            <?php
                            $_SESSION["clienteVenta"]=random_int(100,1000);
                        }
                    }   
                }
                ?>
            </div> 
        </div>
    </div>
</body>
</html>