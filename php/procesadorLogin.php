<?php 
    if(isset($_POST["iniciarSesion"])){
        session_start();
        include("conexion.php");
        include("funciones.php");

        $numDoc=$_POST["numDoc"];
        $contrasena=$_POST["contrasena"];

        $_SESSION["documento"]=$numDoc;
       

        $validacionEmpleado="PA";

        if(strstr($contrasena, $validacionEmpleado)){//Empleados
            $contrasena=md5($contrasena);
            $_SESSION["contrasena"]=$contrasena;

            $resultadoEmpleados=validarInfoEmpleado($numDoc, $contrasena, $conexion_db);
            if (mysqli_num_rows($resultadoEmpleados)){
                echo "<script> 
                    window.location='../php/menu.php';
                </script>";
            }else{
                echo "<script> 
                    alert('La información ingresada es incorrecta')
                    window.location='../html/formLogin.html';
                </script>";
            }
        }else{//Clientes
            $contrasena=md5($contrasena);
            $_SESSION["contrasena"]=$contrasena;
            
            $resultadoClientes=validarInfoCliente($numDoc, $contrasena, $conexion_db);
            if (mysqli_num_rows($resultadoClientes)){
                echo "<script> 
                    alert('El cliente se encuentra registrado en nuestro sistema')
                    window.location='../html/formLogin.html';
                </script>";
            }else{
                echo "<script> 
                    alert('El cliente no se encuentra registrado en nuestro sistema')
                    window.location='../html/formRegister.html';
                </script>";
            }
        }
    }
?>