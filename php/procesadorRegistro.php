<?php
    if(isset($_POST["registrarse"])){
        include("conexion.php");
        

        $nombre=$_POST["nombre"];
        $apellido=$_POST["apellido"];
        $tipoDoc=$_POST["tipoDoc"];
        $numDoc=$_POST["numDoc"];
        $telefono=$_POST["telefono"];
        $contrasena=$_POST["contrasena"];

        $validacionEmpleado="PA";

        if(strstr($contrasena, $validacionEmpleado)){//Funcion que valida si los caracteres PA fueron inngresados en el input de registro
            //La contraseña ingresada contiene las siglas que identifican a los empleados
            $contrasena=md5($contrasena);

            $query_registro="INSERT INTO empleados (nombre, apellido, tipo_documento, num_documento_empleados, telefono, contrasena) VALUES ('$nombre', '$apellido',
            '$tipoDoc', '$numDoc', '$telefono','$contrasena')";
            $resultado_query=mysqli_query($conexion_db, $query_registro);

        }else{//La contraseña ingresada no tiene las siglas de empleado, por lo que es un usuario
            $contrasena=md5($contrasena);
            $query_registro="INSERT INTO clientes (nombre, apellido, tipo_documento, num_documento_cliente, telefono, contrasena) VALUES ('$nombre', '$apellido',
            '$tipoDoc', '$numDoc', '$telefono','$contrasena')";
            $resultado_query=mysqli_query($conexion_db, $query_registro);
        }

        if($resultado_query==true){
            echo "<script> 
                alert('Registro exitoso');

                window.location='../html/formLogin.html';
                </script>";
        }else{
            echo "<script> 
                alert('Error a la hora de registrar sus datos');
                window.location='../html/formRegister.html';
            </script>";
        }

    }
?>