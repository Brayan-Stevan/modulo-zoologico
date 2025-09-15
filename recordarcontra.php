<?php
session_start();
 require_once("database/connection.php");
    $db = new Database;
    $con = $db ->conectar();

    if (isset($_POST['validar'])) {

        $usuario =$_POST["usuario"];
        $documento =$_POST["documento"];

        if (empty($usuario)|| empty($documento)){
            echo '<script>alert ("llena Los Campos");</script>';
        }

        else {
            $sql = $con->prepare("SELECT * FROM user WHERE user = ? AND documento = ?");
            $sql->execute([$usuario, $documento]);
            $fila = $sql ->  fetchAll(mode: PDO::FETCH_ASSOC);

            if($fila) {
                $_SESSION['documento'] = $documento;
                header("location:nueva_contraseña.php");
                exit();
            }
            else{
                 echo '<script>alert ("Usuario o Documento Incorrecto");</script>';
            }

        }
        
    }

    
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Inicio Sesion | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    
</head>

<body onload="form1.usuario.focus()" class="instructor">
    

    <div class="login-box">
        <!--crea una caja imaginaria-->
        <img src="controller/image/logo.png" class="avatar" alt="Avatar Image">
 
        <!--insertamos una imagen-->
        <h1>RECUPERAR CONTRASEÑA</h1>
        <!--Inserta titulo-->
        
        <form method="POST" name="select" id="select" autocomplete="off">
            <!--crea formularios-->

            <label for="usuario">USUARIO</label>
            <input type="text" name="usuario" id="usuario" placeholder="Digite Usuario">
            
            <label for="documento">DOCUMENTO</label>
            <input type="number" name="documento" id="documento" placeholder="Ingrese Documento">
            
            <input type="submit" name="validar"  value="Validar">
        </form>
    </div>
</body>

</html>