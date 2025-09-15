<?php
session_start();
require_once("../../database/connection.php");
$db = new Database;
$con = $db ->conectar();

$doc = $_SESSION['doc_user'];

$sql = $con -> prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tipo_user = tip_user.id_tipo_user WHERE user.documento = $doc");

$sql -> execute();
$users = $sql -> fetch();


?>

<?php
if (isset($_POST['cerrar'])) {
    session_destroy();
    header("Location: ../../index.html");
    exit();
}
?>

<?php
if (isset($_POST['guardar'])) {
    $tipo_user = $_POST['tipo_user'];
    $sql = $con -> prepare("SELECT * FROM tip_user WHERE tipo_user = ?");

    $sql -> execute([$tipo_user]);
    $fila = $sql -> fetch();
    if ($fila){
        echo '<script>alert("El tipo de usuario ya existe");</script>';
        echo '<script>window.location="create_tu.php" </script>';
    }
    
    else {
        $insert = $con -> prepare("INSERT INTO tip_user (tipo_user) VALUES (?)");
        $insert ->execute([$tipo_user]);
        echo '<script>alert("Se Inserto El Registro");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>MODULO DE CREACION DE ROLES <?php echo $users['nombre']; ?> <?php echo $users['tipo_user']; ?></h3>
    <form method="post">
        <input type="submit" name="cerrar" value="Cerrar Sesión">
    </form>

    <table border="2">
        <form action="" method="post" name="save_tu" autocomplete="off">
            <h2>Registro Tipos Usuario</h2>
            <input type="text" name="tipo_user" placeholder="Ingrese Tipo Usuario" required style="text-transform: uppercase;">
            <input type="submit" name="guardar" value="Guardar">
        </form>
    </table>
</body>

</html>