<?php
session_start();
 require_once("../../database/connection.php");
    $db = new Database;
    $con = $db ->conectar();

    $doc = $_SESSION['doc_user'];

    $sql = $con -> prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tipo_user = tip_user.id_tipo_user WHERE user.documento = $doc");

    $sql -> execute();
    $fila = $sql -> fetch();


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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body class="admin">
    <header class="site-header">
        <div class="container-fluid" style="background: linear-gradient(to right, rgba(255, 0, 255, 0.7), rgba(0, 204, 255, 0.7));">
            <div class="row">
                <div class="col-12 redes-custom">
                    <img id="logo" src="../../controller/image/avatar.png" alt="logo" class="logo">
                    <h1>Bienvenido Señ@r <?php echo $fila['nombre']; ?> Tu Rol Es <?php echo $fila['tipo_user']; ?></h1>
                    <form method="post">
                        <button type="submit" name="cerrar" class="btn btn-outline-light">Cerrar Sesión</button>
                        <!-- <input type="submit" name="cerrar" value="Cerrar Sesión" class="cerrar"> -->
                    </form>
                </div>
            </div>
        </div>
    </header>
        <main class="contenedor_fondo">
            <div class="container-contenido">
                <div class="contenido">
                    <img src="../../controller/image/avatar.png" alt="Usuarios">
                    <h2><a href="create_us.php">USUARIOS</a></h2>
                </div>

                <div class="contenido">
                    <img src="../../controller/image/avatar.png" alt="Tipo_Usuarios">
                    <h3><a href="create_tu.php">TIPOS USUARIOS</a></h3>
                </div>

                <div class="contenido">
                    <img src="../../controller/image/avatar.png" alt="Busca_usuarios">
                    <h3><a href="busqueda.php">BUSCAR USUARIOS</a></h3>
                </div>
            </div>
        </main>
            <!-- </div> -->
        <!-- <div class="contenido">
            <div class="tipo_usuario">
                <a href="create_tu.php">tipos Usuarios </a>
            </div>
            <div class="usuario">
                <a href="create_us.php">Usuarios</a>
            </div>
        </div> -->
        
</body>

</html>
