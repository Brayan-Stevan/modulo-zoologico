<?php
session_start();
 require_once("../../database/connection.php");
    $db = new Database;
    $con = $db ->conectar();

    $doc = $_SESSION['doc_user'];

    $sql_user = $con->prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tipo_user = tip_user.id_tipo_user WHERE user.documento = ?");
    $sql_user->execute([$doc]);
    $fila = $sql_user->fetch(PDO::FETCH_ASSOC);
    
    $sql = $con->prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tipo_user = tip_user.id_tipo_user");
    $sql->execute();
    $usuarios = $sql->fetchAll(PDO::FETCH_ASSOC);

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

    <div class="container">
        <div class="row">
            <div class="col">
                 
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Tipo De Usuario</th>
                            <th>Actualizar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $fila): ?>
                        <tr>
                            <td><?php echo $fila['documento']; ?></td>
                            <td><?php echo $fila['nombre']; ?></td>
                            <td><?php echo $fila['user']; ?></td>
                            <td><?php echo $fila['tipo_user']; ?></td>
                            <td>
                                <a href="" 
                                    onclick="window.open
                                    ('update.php?id=<?php echo $fila['documento']?>','','width=700,height=700, toolbar=No');
                                    void(null);"><button type="button" class="btn btn-outline-success btn-sm">Actualizar</button>
                                </a>
                            </td>
                            <td>
                                <a href="" 
                                    onclick="window.open
                                    ('update.php?id=<?php echo $fila['documento']?>','','width=700,height=700, toolbar=No');
                                    void(null);"><button type="button" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
