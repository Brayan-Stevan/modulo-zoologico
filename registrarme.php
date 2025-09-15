<?php
session_start();
 require_once("database/connection.php");
    $db = new Database;
    $con = $db ->conectar();

    if (isset($_POST['validar'])) {

        $documento = $_POST['documento'];
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $usuario = $_POST['usuario'];
        $clave = $_POST['clave'];
        $tipo_user = $_POST['tipo_user'];

        $sql = $con->prepare("SELECT * FROM user WHERE documento = '$documento' OR user = '$usuario' OR correo = '$correo'");
        $sql -> execute();

        $fila = $sql ->  fetchAll(mode: PDO::FETCH_ASSOC);
        if ($fila) {
            echo '<script>alert ("El usuario, documento o Correo ya existe");</script>';
            echo '<script>window.location="index.html"</script>';
        }

        else if ($documento == "" || $nombre == "" || $correo == "" || $usuario == "" || $clave == "" || $tipo_user == "") {
            echo '<script>alert("DATOS VACIOS, POR FAVOR DELIGENCIE");</script>';
            echo '<script>window.location="index.html"</script>';
        }

        else {
            $pass_cifrado=password_hash($clave,PASSWORD_DEFAULT,array("pass"=>12));

            $insertSQL = $con-> prepare("INSERT INTO user(documento, nombre, correo, user, contrasena, id_tipo_user)
            VALUES ('$documento', '$nombre', '$correo', '$usuario', '$pass_cifrado', '$tipo_user')");
            $insertSQL -> execute();
            echo '<script>alert("Se Inserto El Registro Exitosamente");</script>';
            echo '<script> window.location="index.html" </script>';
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
        <h1>REGISTRO DE USUARIOS</h1>
        <!--Inserta titulo-->
        
        <form method="POST" name="select" id="select" autocomplete="off">
            <!--crea formularios-->
            <label for="documento">DOCUMENTO</label>
            <input type="number" name="documento" id="documento" placeholder="Ingrese Documento">

            <label for="nombre">NOMBRE</label>
            <input type="text" name="nombre" id="nombre" placeholder="Ingrese Nombre">

            <label for="correo">CORREO</label>
            <input type="email" name="correo" id="correo" placeholder="Ingrese Tu Correo">

            <label for="usuario">USUARIO</label>
            <input type="text" name="usuario" id="usuario" placeholder="Digite Usuario">

            <label for="password">CONTRASEÑA</label>
            <input type="password" name="clave" id="password" placeholder="Ingrese Contraseña">

            <select name="tipo_user" id="tipo_user" class="select-css">
                <option value="">Seleccione Tipo Usuario</option>
                <?php
                  $control = $con -> prepare("SELECT * FROM tip_user");
                  $control -> execute();

                  while ($tp = $control -> fetch(mode: PDO::FETCH_ASSOC)) 
                  {
                    echo '<option value="' . $tp['id_tipo_user'] . '">' . $tp['tipo_user'] . '</option>';
                }
                
                ?>
            </select>
            
            <input type="submit" name="validar"  value="Validar">
            <a href="validarcorreo.html">Recordar Contraseña?</a>
            <!--sirve para crear hiperviculos o enlaces a otras paginas-->
            <br>
            <!--Crea un salto de linea-->
            <a href="registrarme.php">Registrarme?</a>

        </form>
    </div>
</body>

</html>