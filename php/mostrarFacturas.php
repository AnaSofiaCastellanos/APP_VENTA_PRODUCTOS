<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Facturas</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuMostrarFacturas_style.css">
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
        <table>
            <th></th>
            <tr>
                <td><div class="tituloPagina">Facturas Recientes</div></td>
            </tr>
        </table>
    </div>
    <div class="tituloApartado">Clientes</div>
    <?php 
        $identificador="CL";
        $resultadoConsultarFactura=consultarFacturas($identificador,$conexion_db);
        //Evalua si encuentra facturas recientes de clientes
        if(mysqli_num_rows($resultadoConsultarFactura)){?>
            <div class="contenedor_FClientes">
                <table>
                    <thead>
                        <th class="encabezadosFactura">NºFactura</th>
                        <th class="encabezadosFactura">Fecha</th>
                        <th class="encabezadosFactura">NºCliente</th>
                        <th class="encabezadosFactura">Nombre</th>
                        <th class="encabezadosFactura">Monto</th>
                        <th class="encabezadosFactura">Empleado</th>
                    </thead>
                    <tbody>
                        <?php 
                            while ($datosFacturasRecientes=mysqli_fetch_array($resultadoConsultarFactura)){ 
                                $resultadoConsultaCliente=consultarCliente($datosFacturasRecientes["clienteVenta"], $conexion_db);
                                if(mysqli_num_rows($resultadoConsultaCliente)){
                                    $datosCliente=vectorConsulta($resultadoConsultaCliente);
                                    $nombreCliente=$datosCliente["nombre"];
                                }else{
                                    $nombreCliente="Desconocido";
                                }

                                $resultadoConsultaEmpleado=consultarEmpleado($datosFacturasRecientes["num_documento_empleados"], $conexion_db);
                                $datosEmpleado=vectorConsulta($resultadoConsultaEmpleado);
                        ?>
                        <tr>
                            <td style=" height: 50px;"><?php 
                                $codigoFactura=$datosFacturasRecientes["id_factura"];
                                echo $codigoFactura;
                            ?></td>
                            <td><?php echo $datosFacturasRecientes["fecha"] ?></td>
                            <td><?php echo $datosFacturasRecientes["clienteVenta"] ?></td>
                            <td><?php echo $nombreCliente?></td>
                            <td><?php echo "$".$datosFacturasRecientes["monto_factura"] ?></td>
                            <td><?php echo $datosEmpleado["nombre"]?></td>
                            <td><a href="generarFactura.php?codFactura=<?php echo $codigoFactura?>" class="textoComplemento">Info<input type="submit" value="<?php echo $codigoFactura?>" name="codFactura" id="codFactura"></a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php
        }else{?>
            <div class="contenedor_FClientes">
                <h2>No hay facturas recientes</h2>
            </div>
            <?php

        }
        ?>
    <div class="tituloApartado">Proveedores</div>
    <?php 
        $identificador="PR";
        $resultadoConsultarFactura=consultarFacturas($identificador,$conexion_db);
        //Evalua si encuentra facturas recientes de proveedores
        if(mysqli_num_rows($resultadoConsultarFactura)){ ?>
            <div class="contenedor_FProveedores">
                <table>
                    <thead>
                        <th class="encabezadosFactura">NºFactura</th>
                        <th class="encabezadosFactura">Fecha</th>
                        <th class="encabezadosFactura">Proveedor</th>
                        <th class="encabezadosFactura">Monto</th>
                        <th class="encabezadosFactura">Empleado</th>
                    </thead>
                    <tbody>
                        <?php 
                            while ($datosFacturasRecientes=mysqli_fetch_array($resultadoConsultarFactura)){ 
                                $resultadoConsultaProveedor=consultarProveedor($datosFacturasRecientes["clienteVenta"], $conexion_db);
                                $datosProveedor=vectorConsulta($resultadoConsultaProveedor); 

                                $resultadoConsultaEmpleado=consultarEmpleado($datosFacturasRecientes["num_documento_empleados"], $conexion_db);
                                $datosEmpleado=vectorConsulta($resultadoConsultaEmpleado);?>
                                <tr>
                                    <td style=" height: 50px;"><?php 
                                        $codigoFactura=$datosFacturasRecientes["id_factura"];
                                        echo $codigoFactura;
                                        ?></td>
                                    <td><?php echo $datosFacturasRecientes["fecha"] ?></td>
                                    <td><?php echo $datosProveedor["nombre"] ?></td>
                                    <td><?php echo "$".$datosFacturasRecientes["monto_factura"] ?></td>
                                    <td><?php echo $datosEmpleado["nombre"] ?></td>
                                    <td><a href="generarFactura.php?codFactura=<?php echo $codigoFactura?>" class="textoComplemento">Info<input type="submit" value="<?php echo $codigoFactura?>" name="codFactura" id="codFactura"></a></td>
                                </tr>
                            <?php } ?>
                    </tbody>
                </table>

            </div>
            <?php

        }else{ ?>
            <div class="contenedor_FProveedores">
                <h2>No hay facturas recientes</h2>
            </div>
            <?php

        }
    ?>
</body>

</html>