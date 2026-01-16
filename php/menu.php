<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú principal</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menu_style.css">
</head>
<body>
    <?php
     include("conexion.php");
     include("funciones.php");

    session_start();
    $documentoEmpleado=$_SESSION["documento"];
    $contrasenaEmpleado=$_SESSION["contrasena"];
    $resultadoInformacionEmpleado=consultarEmpleado($documentoEmpleado, $conexion_db);

    $datosEmpleado=vectorConsulta($resultadoInformacionEmpleado);
    $nombreEmpleado=$datosEmpleado["nombre"]. " ".$datosEmpleado["apellido"];

    date_default_timezone_set("America/Bogota");
    $fechaActual=date("d-m-Y");
    $horaActual=date("H:i a")
    
    ?>
    <div class="contenedor_menu">
        <div class="contenedor_apartados">
            <div class="contenedor_apartados_interno">
                <table>
                    <thead>
                        <th><h1 class="tituloPagina">Menú principal</h1></th>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="funcionesApp"><a href="../php/realizarVenta.php" accesskey="v" >Realizar venta</a>
                            <div>Atajo de teclado: Alt+v</div></td>
                        </tr>
                        <tr>
                            <td class="funcionesApp"><a href="../php/consultaPrecios.php" accesskey="p" >Consulta de precios</a>
                            <div>Atajo de teclado: Alt+p</div></td>
                        </tr>
                        <tr>
                            <td class="funcionesApp"><a href="../php/actualizarProductos.php" accesskey="a" >Actualizar productos</a>
                            <div>Atajo de teclado: Alt+a</div></td>
                        </tr>
                        <tr>
                            <td class="funcionesApp"><a href="../php/pagoProveedores.php" accesskey="r" >Pago a proveedores</a>
                            <div>Atajo de teclado: Alt+r</div></td>
                        </tr>
                        <tr>
                            <td class="funcionesApp"><a href="../php/mostrarFacturas.php" accesskey="c" >Mostrar Facturas</a>
                            <div>Atajo de teclado: Alt+c</div></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="contenedor_info_empleado">
            <table>
                <th>
                    <div class="contenedor_imagen_marca">
                        <img src="../img/img_logo.png">
                    </div>
                </th>
                <tr><td>
                    <div class="datos_empleado">
                        <table>
                            <thead>
                                <th class="encabezado">Empleado:</th>
                                <th style="font-weight: 400;"><?php echo $nombreEmpleado ?></th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="encabezado">Nº Identificación:</td>
                                    <td><?php echo $documentoEmpleado ?></td>
                                </tr>
                                <tr>
                                    <th class="encabezado">Fecha:</th>
                                    <th class="encabezado">Hora:</th>
                                </tr>
                                <tr>
                                    <td><?php echo $fechaActual ?></td>
                                    <td><?php echo $horaActual ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
      
                </td></tr>
                <tr>
                    <td><a href="cerrarSesion.php" class="boton">Cerrar Sesión</a></td>
                </tr>
            </table>
        </div>
    </div>
    
</body>
</html>