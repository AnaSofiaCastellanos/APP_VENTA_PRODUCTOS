<?php 
    function consultarTodosProductos($conexion_base){
        $queryConsultarTodosProductos="SELECT * FROM productos";
        $resultado=mysqli_query($conexion_base, $queryConsultarTodosProductos);
        
        return $resultado;

    }
    //Consultar tabla productos 
    function consultarProducto($codProducto, $conexion_base){
       $queryConsultarPrecio="SELECT * FROM productos WHERE id_producto='$codProducto'" ;
       $resultado=mysqli_query($conexion_base, $queryConsultarPrecio);
       
       return $resultado;
    }

    //Crear arreglos que contengan la información de la consulta realizada
    function vectorConsulta($resultadoQuery){
        if(mysqli_num_rows($resultadoQuery)){
            $datosConsulta=$resultadoQuery->fetch_array();
            return $datosConsulta;
        }
    }

    //Consultar tabla proveedores
    function consultarProveedor($idProveedor, $conexion_base){
        $queryDescripcionProveedor="SELECT * FROM proveedores WHERE id_proveedor='$idProveedor'" ;
        $resultado=mysqli_query($conexion_base,$queryDescripcionProveedor);
       
        return $resultado;
    }

    //Consultar tabla proveedores con su nombre
    function consultarProveedorNombre($nombreProveedor, $conexion_base){
        $queryVerificarProveedor="SELECT * FROM proveedores WHERE nombre='$nombreProveedor'";
        $resultado=mysqli_query($conexion_base, $queryVerificarProveedor);

        return $resultado;
    }

    //Consultar tabla empleados
    function consultarEmpleado($numEmpleado, $conexion_base){
        $queryConsultarEmpleados="SELECT * FROM empleados WHERE num_documento_empleados='$numEmpleado'" ;
        $resultado=mysqli_query($conexion_base,$queryConsultarEmpleados);
       
        return $resultado;
    }

    //Agregar los productos del cliente en el carrito
    function agregarProductoCarrito($fecha, $id_cliente, $codProducto, $cantidad,$estadoProducto, $conexion_base){
        $queryAgregarCarrito="INSERT INTO carrito (fecha, num_documento_cliente, id_producto, cantidad, estadoProducto) VALUES ('$fecha','$id_cliente','$codProducto', '$cantidad', '$estadoProducto')";
        $resultado=mysqli_query($conexion_base, $queryAgregarCarrito);

        return $resultado;
    }

    //Consultar los productos en el carrito según el cliente y el estado del producto
    function consultarProductosCarritoEnEspera($id_cliente, $conexion_base){
        $queryConsultarCarrito="SELECT * FROM carrito WHERE num_documento_cliente='$id_cliente' AND estadoProducto='En espera'" ;
        $resultado=mysqli_query($conexion_base,$queryConsultarCarrito);
       
        return $resultado;
    }

    //Actualizar los productos de la tienda
    function actualizarProducto($codProducto, $nombre, $precio, $cantidad, $proveedor, $conexion_base){
        $queryActualizarProducto="UPDATE productos SET nombre='$nombre', precio='$precio', cantidad='$cantidad', id_proveedor='$proveedor' WHERE id_producto='$codProducto'" ;
        $resultado=mysqli_query($conexion_base,$queryActualizarProducto);
        return $resultado;

    }

    //En el caso de no exista el proveedor de un producto, se agrega a la base de datos sus datos 
    function agregarProveedor($idProveedor,$nombreProveedor, $direccionProveedor, $telefonoProveedor, $conexion_base){
        $queryAgregarProveedor="INSERT INTO proveedores (id_proveedor, nombre, direccion, telefono) VALUES ('$idProveedor', '$nombreProveedor',
        '$direccionProveedor', '$telefonoProveedor')";
        $resultado=mysqli_query($conexion_base, $queryAgregarProveedor);
        return $resultado;
    }

    //Verificar si el número de documento y contraseña ingresados están registrados en la tabla de empleados
    function validarInfoEmpleado($numDocumento, $contrasena, $conexion_base){
        $queryValidacion="SELECT * FROM empleados WHERE num_documento_empleados='$numDocumento' AND contrasena='$contrasena'";
        $resultado=mysqli_query($conexion_base, $queryValidacion);

        return $resultado;
    }

    //Verificar si el número de documento y contraseña ingresados están registrados en la tabla de clientes
    function validarInfoCliente($numDocumento, $contrasena, $conexion_base){
        $queryValidacion="SELECT * FROM clientes WHERE num_documento_cliente='$numDocumento' AND contrasena='$contrasena'";
        $resultado=mysqli_query($conexion_base, $queryValidacion);

        return $resultado;
    }

    //Pagar la factura generada, enviando los datos de la misma a la tabla de facturas pra su almacenamiento
    function pagarFactura($codigoFactura, $fecha, $idClienteVenta, $cantidadPedido, $monto, $numEmpleado, $conexion_base){
        $queryPagoFactura="INSERT INTO facturas (id_factura,fecha, clienteVenta, cantidad, monto_factura, num_documento_empleados)
        VALUES ('$codigoFactura','$fecha', '$idClienteVenta', '$cantidadPedido', '$monto', '$numEmpleado')";
        $resultado=mysqli_query($conexion_base, $queryPagoFactura);

        return $resultado;
    }

    //Recuperar la información de una factura almacenada en la base de datos según su código
    function recuperarFactura($conexion_base, $codigoFactura){
        $queryRecuperarFactura="SELECT * FROM facturas WHERE id_factura='$codigoFactura'";
        $resultado=mysqli_query($conexion_base, $queryRecuperarFactura);

        return $resultado;
    }
    
    //Recuperar todos los productos y su respectiva información
    function obtenerProductosProveedor($id_proveedor, $conexion_base){
        $queryProductosProveedor="SELECT * FROM productos WHERE id_proveedor='$id_proveedor'";
        $resultado=mysqli_query($conexion_base, $queryProductosProveedor);

        return $resultado;
    }

    //Recuperar todos los productos del cliente
    function obtenerProductosCliente($idFactura, $conexion_base){
        $queryObtenerProductosCliente="SELECT * FROM carrito WHERE id_factura='$idFactura' AND estadoProducto='Pago exitoso'";
        $resultado=mysqli_query($conexion_base, $queryObtenerProductosCliente);

        return $resultado;
    }

    //Recuperar todos los datos de un cliente almacenado en la base de datos
    function consultarCliente($identificacionCliente, $conexion_base){
        $queryConsultarCliente="SELECT * FROM clientes WHERE num_documento_cliente='$identificacionCliente'";
        $resultado=mysqli_query($conexion_base, $queryConsultarCliente);

        return $resultado; 
    }

    //Atajos de teclado para acceder a todos los módulos del aplicativo
    function accesoModulos(){
        ?>
        <a href="menu.php" accesskey="m" ></a><!--Acceso menu principal-->
        <a href="realizarVenta.php" accesskey="v" ></a><!--Acceso menu realizar ventas-->
        <a href="consultaPrecios.php" accesskey="p" ></a><!--Acceso menu consulta de precios-->
        <a href="actualizarProductos.php" accesskey="a" ></a><!--Acceso menu actualizar informacion de productos-->
        <a href="pagoProveedores.php" accesskey="r" ></a><!--Acceso menu pago a proveedores-->
        <a href="mostrarFacturas.php" accesskey="c" ></a><!--Acceso menu mostrar facturas-->
        <?php 
    }

    function consultarFacturas($identificador, $conexion_base){
        $queryConsultarFactura="SELECT * FROM facturas WHERE id_factura LIKE '$identificador%' LIMIT 5";
        $resultado=mysqli_query($conexion_base, $queryConsultarFactura);

        return $resultado;
    }

?>