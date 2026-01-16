<?php
    ob_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura pedido</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuGenerarFactura_style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
        @import url("https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css");
        *{
            margin: 8px 2px;
            padding: 0;
            box-sizing: border-box;
            font-family: "Montserrat", sans-serif;

        }
        .contenedor_principal{
            align-items: center;
            border-radius: 10px;
            margin: 30px auto; 
            width: 100%;
            height: auto;
            padding: 10px;
        }
        .contenedor_resultado h1{
            font-weight: lighter;
        }
        .contenedor_principal .tituloPagina{
            font-weight: bolder;
            font-size: 40px;
            display: flex;
            justify-content: center;
            margin: 0px auto;
            margin-bottom: 30px;
            text-decoration: underline;
            color:rgb(32, 181, 112);
        }
        .contenedor_principal .tituloProductos{
            font-weight: bold;
            font-size: 30px;
            margin-bottom: 30px;
            text-decoration: underline;
            color:rgb(32, 181, 112);
        }
        .contenedor_principal thead th, .contenedor_principal tbody th{
            font-weight: lighter;
            text-align: left;
            font-size: 30px;
        }
        .contenedor_principal tr td{
            font-size: 30px;
        }
        .contenedor_principal .encabezados{
            font-weight: bold;
        }
        .contenedor_principal .datos_factura{
            font-weight: 400;
        }
        .contenedor_principal .redireccion{
            text-decoration: none;
            color:white;
            background-color:rgb(32, 181, 112);
            border-radius: 10px;
            border:none;
            cursor: pointer;
            padding:10px;
            transition: all 0.3s ease;
            font-size: 20px;
        }
        #codFactura{
            display:none;
        }
        .encabezado_producto{
            width: 100px;
            font-weight: bold;
        }
        .productos{
            width: 100px;
            text-align: center;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <?php
        session_start();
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
                                        <th class="encabezados" style=" width: 150px;">Nombre</th>
                                        <th class="encabezados">Precio unitario</th>
                                        <?php
                                            $subtotal=0;
                                            $resultadoProductosCliente=obtenerProductosCliente($codigoFactura, $conexion_db);
                                            while($productos=mysqli_fetch_array($resultadoProductosCliente)){ 
                                                $idProducto=$productos["id_producto"];
                                                $datosProducto=vectorConsulta(consultarProducto($idProducto, $conexion_db)); 
                                                ?>
                                                <tr>
                                                    <td ><?php echo $datosProducto["nombre"]?></td>
                                                    <td><?php echo "$".$datosProducto["precio"]?></td>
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
                                        <th class="encabezados" style=" width: 150px;">Cantidad</th>
                                        <th class="encabezados" style=" width: 150px;">Valor final</th>
                                         <?php
                                            $resultadoProductosCliente=obtenerProductosCliente($codigoFactura, $conexion_db);
                                            while($productos=mysqli_fetch_array($resultadoProductosCliente)){ 
                                                $idProducto=$productos["id_producto"];
                                                $datosProducto=vectorConsulta(consultarProducto($idProducto, $conexion_db)); 
                                                ?>
                                                <tr>
                                                    <td style=" width: 100px; text-align:center"><?php echo $productos["cantidad"]?></td>
                                                    <td style=" width: 100px; text-align:center">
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
                        </tbody>
                </form>
            </div>
            <?php
        }
    ?>
</body>
</html>
<?php 
    $html=ob_get_clean();
    require_once("../libs/dompdf/autoload.inc.php");
    use Dompdf\Dompdf;

    $dompdf= new Dompdf();
    $options = $dompdf->getOptions();
    $options->set(array('isRemoteEnabled'=>true));
    $dompdf->setOptions($options);
        
    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4');
    $dompdf->render();
        
    $dompdf->stream("factura$codigoFactura.pdf", array("Attachment"=>true));
?>