<?php
session_start();
require_once("../../database/connection.php");
$db = new Database;
$con = $db->conectar();
$id_funcionario = $_SESSION['doc_user'];

$tipo      = $_FILES['data_csv']['type'];
$tamano    = $_FILES['data_csv']['size'];
$archivotmp = $_FILES['data_csv']['tmp_name'];
$lineas    = file($archivotmp);

$i = 0;
$insertados = 0;

foreach ($lineas as $linea) {
    $cantidad_registros = count($lineas);
    $cantidad_regist_agregados = ($cantidad_registros - 1);

    if ($i != 0) {
        $datos = explode(";", $linea);

        $documento  = !empty($datos[0]) ? trim(str_replace('"', '', $datos[0])) : '';
        $nombre  = !empty($datos[1]) ? trim(str_replace('"', '', $datos[1])) : '';
        $sexo  = !empty($datos[2]) ? trim(str_replace('"', '', $datos[2])) : '';
        $telefono = !empty($datos[3]) ? trim(str_replace('"', '', $datos[3])) : '';
        $fecha_visita = !empty($datos[4]) ? trim(str_replace('"', '', $datos[4])) : '';
        $tipo_boleta = !empty($datos[5]) ? trim(str_replace('"', '', $datos[5])) : '';
        $id_funcionario = !empty($datos[6]) ? trim(str_replace('"', '', $datos[6])) : '';

        if (!empty($documento) && !empty($telefono)) {
        $insertData = $con->prepare("INSERT INTO visita 
        (documento_visita, nombre_visita, sexo, telefono, fecha_visita, id_tipo_boleta, doc_func) 
        VALUES ('$documento', '$nombre', '$sexo', '$telefono', '$fecha_visita', '$tipo_boleta', '$id_funcionario')");
        $insertData->execute();
        $insertados++;
        }
    }
    $i++;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Proceso De Archivo SCV</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>


<div style="margin:20px; padding:15px; border-radius:5px; background:#d4edda; color:#155724; border:1px solid #c3e6cb;">
    Archivo procesado correctamente.
    <br>
    Registros insertados: <?php echo $insertados; ?>
</div>
<a href="index.php" class="btn btn-secondary atras">Atrás</a>

</html>