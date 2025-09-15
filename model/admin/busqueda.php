<?php
session_start();
require_once("../../database/connection.php");
/* include("../../controller/validarSesion.php"); */

$db = new Database();
$con = $db->conectar();

$_SESSION['id_user'];

$sql = $con->prepare("SELECT * FROM user, tip_user WHERE user.id_tipo_user = tip_user.id_tipo_user 
                      AND user.documento = :id_user");
$sql->bindParam(':id_user', $_SESSION['id_user']);
$sql->execute();
$usua = $sql->fetch();

$usuario = $usua['user'];
$nombre  = $usua['nombre'];
$tipuser = $usua['tipo_user'];
?>



<?php
if (isset($_POST['cerrar'])) {
    session_destroy();
    header("Location: ../../index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Reporte Usuarios</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Invocar a JQuery para que funcione el archivo JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="busqueda.js"></script>
</head>

<body class="admin">
    <header class="site-header">
        <div class="container-fluid" style="background: linear-gradient(to right, rgba(255, 0, 255, 0.7), rgba(0, 204, 255, 0.7));">
            <div class="row">
                <div class="col-12 redes-custom">
                    <img id="logo" src="../../controller/image/avatar.png" alt="logo" class="logo">
                    <h1>Bienvenido Señ@r <?php echo $usua['nombre']; ?> Tu Rol Es <?php echo $usua['tipo_user']; ?></h1>
                    <form class="d-flex" role="search">
                        <!-- <label for="caja_busqueda">Buscar: </label> -->
                        <input class="form-control me-2" type="text" name="caja-busqueda" id="caja-busqueda" placeholder="Buscar" aria-label="Search">
                    </form>
                    <form method="post">
                        <!-- <button type="submit" name="cerrar" class="btn btn-outline-light">Cerrar Sesión</button> -->
                        <!-- <input type="submit" name="cerrar" value="Cerrar Sesión" class="cerrar"> -->
                        <div class="btn-group" role="group" aria-label="Doble botón">
                            <input type="submit" name="cerrar" value="Cerrar Sesión" class="btn btn-danger">
                            <button type="button" class="btn btn-secondary" onclick="window.history.back()">Volver</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </header>
</body>

</html>
<!-- <form method="POST">
        <tr>
            <td colspan="2" align="center"><?php echo $usua['nombre'] ?></td>
        </tr>
        <br>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Cerrar sesión" name="btncerrar" />
                <input type="submit" formaction="index.php" value="Regresar" />
            </td>
        </tr>
    </form> -->


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Usuarios</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <!-- <section class="title">
        <h1><?php echo $usua['tipo_user'] ?> CONSULTAR USUARIOS</h1>
    </section> -->

    <section class="principal">
        <!-- <div class="form1-2">
            <label for="caja_busqueda">Buscar: </label>
            <input type="text" name="caja-busqueda" id="caja-busqueda">
        </div> -->

        <div id="datos"></div>
    </section>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
</body>

</html>