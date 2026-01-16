<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar precios del establecimiento</title>
    <!--Logotipo pestaña-->
    <link rel="shortcut icon" href="../img/img_logo.PNG" type="image/x-icon">
    <link rel="stylesheet" href="../css/menuConsultas_style.css">
</head>
<body>
    <?php 
        include("conexion.php");
        include("funciones.php");
        accesoModulos();//Función que permite el acceso a los otros módulos del sistema
    ?>
    <div class="contenedor_principal">
        <form method="post" action="consultaPrecios.php">
                <table>
                    <thead>
                        <th class="tituloPagina">Consulta de precios</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="contenedor_form">
                                    <div class="contenedor-input">
                                        <select name="codigoProducto" id="codigoProducto">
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
                                    
                                    </div> 
                                </div>
                                   
                            </td>
                            <td><button type="submit" name="enviarCodigo" id="enviarCodigo" class="boton">Consultar</button></td>
                        </tr>
                    </tbody>
                </table>
            </div> 
        </form>
    </div>
    <?php
        if(isset($_POST["enviarCodigo"])){
            $codigoProducto=$_POST["codigoProducto"];
            if($codigoProducto==0){ ?>
                <div class="contenedor_resultado">
                    <h1>Seleccione un producto válido</h1>
                </div>
                <?php
                
            }else{
                $resultadoConsulta=consultarProducto($codigoProducto, $conexion_db);//Query para recuperar la información del producto

                if(mysqli_num_rows($resultadoConsulta)){
                    $datosProducto=$resultadoConsulta->fetch_array();//Vector que almacena la información del producto

                    $precioProducto=$datosProducto["precio"];
                    $nombreProducto=$datosProducto["nombre"];
                    ?>
                        <div class="contenedor_resultado">
                            <h1><?php echo "<b>Producto:</b> ". $nombreProducto ." <b>Precio:</b> "."$". $precioProducto?></h1>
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
    ?>
</body>
</html>