<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago a proveedores</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuPagoProveedor_style.css">
</head>
<body>
    <?php 
        session_start();
        $documentoEmpleado=$_SESSION["documento"];

        include("conexion.php");
        include("funciones.php");
        accesoModulos();//Función que permite el acceso a los otros módulos del sistema
    ?>
    <div class="contenedor_principal">
        <form method="post" action="pagoProveedores.php">
            <div class="contenedor_form">
                <table>
                    <thead>
                        <th class="tituloPagina">Pago a proveedores</th>
                    </thead>
                    <tbody>
                        <div class="contenedor-input">
                            <tr>
                                <td><select id="proveedor" name="proveedor">
                                    <option value="0">Seleccionar el proveedor</option>
                                    <?php 
                                    $queryProveedores="SELECT * FROM proveedores";
                                    $resultadoProveedores=mysqli_query($conexion_db, $queryProveedores);

                                    while($proveedores=mysqli_fetch_array($resultadoProveedores)){
                                        ?>
                                        <option><?php echo $proveedores["nombre"]?></option>
                                        <?php
                                    } ?>
                                </select></td>
                            </tr>
                        </div>
                        <div class="contenedor-input">
                            <tr><td><input type="text" name="codigoFactura" id="codigoFactura" placeholder="Código Recibo"></td></tr>
                        </div>
                        
                        <div class="contenedor-input">
                            <tr><td><input type="text" name="cantidadMonto" id="cantidadMonto" placeholder="Cantidad Pedido"></td></tr>
                        </div> 
                        <div class="contenedor-input">
                            <tr><td><input type="text" name="montoAPagar" id="montoAPagar" placeholder="Monto"></td></tr>
                        </div>
                        <tr>
                            <td><button type="submit" name="enviarMonto" id="enviarMonto" class="boton">Pagar</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>  
        </form>
    </div>
    <?php 
    if(isset($_POST["enviarMonto"])){
        date_default_timezone_set("America/Bogota");
        $codigoFactura=$_POST["codigoFactura"];
        $codigoFactura="PR".$codigoFactura;

        $queryVerificarCodigoFactura="SELECT * FROM facturas WHERE id_factura='$codigoFactura'";
        $resultadoVerificarCodigo=mysqli_query($conexion_db, $queryVerificarCodigoFactura);

        if(mysqli_num_rows($resultadoVerificarCodigo)){
            ?>
            <div class="contenedor_resultado">
                <h1>El Nº <?php echo $codigoFactura ?> de factura  registrado ya se encuentra en nuestro sistema.</h1>
            </div>
        <?php
        }else{
            $fechaFactura=date("Y-m-d");
            $cantidad=$_POST["cantidadMonto"];
            $monto=$_POST["montoAPagar"];

            $proveedorSeleccionado=$_POST["proveedor"];
            
            $resultadoVerificarProveedor=consultarProveedorNombre($proveedorSeleccionado, $conexion_db);
            
            $datosProveedor=vectorConsulta($resultadoVerificarProveedor);//Vector que almacena la información del proveedor seleccionado
            $idProveedor=$datosProveedor["id_proveedor"];//Variable que almacena el id del proveedor seleccionado

            $_SESSION["proveedorSeleccionado"]=$idProveedor;

            $resultadoPagoProveedor=pagarFactura($codigoFactura, $fechaFactura, $idProveedor, $cantidad, $monto,$documentoEmpleado, $conexion_db);

            if($resultadoPagoProveedor==True){
                ?>
                <div class="contenedor_resultado">
                    <table>
                        <th> <h1>¡Pago realizado exitosamente!</h1></th>
                        <tr>
                            <td><a href="generarFactura.php?codFactura=<?php echo $codigoFactura?>" class="textoComplemento">Generar factura<input type="submit" value="<?php echo $codigoFactura?>" name="codFactura" id="codFactura"></a></td>
                        </tr>

                    </table>
                </div>
            <?php 
            }else{?>
                <div class="contenedor_resultado">
                    <h1>Error al realizar el pago al proveedor seleccionado.</h1>
                </div>
                <?php
            }
        }   
    }
    

   
    ?>
</body>
</html>