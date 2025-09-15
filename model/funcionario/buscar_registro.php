<?php
session_start();
require_once("../../database/connection.php");
/* include("../../controller/validarSesion.php"); */

$db = new Database();
$con = $db->conectar();

$mysqli = new mysqli("localhost", "root", "", "ejercicio");

$por_pagina = 17;

if (isset($_GET['pagina'])) {
    $pagina = $_GET['pagina'];
} else {
    $pagina = 1;
}

$empieza = ($pagina - 1) * $por_pagina;

$salida = "";
$query = "SELECT * FROM visita
INNER JOIN tipo_bo 
    ON visita.id_tipo_boleta = tipo_bo.id_tipo_boleta
INNER JOIN user 
    ON visita.doc_func = user.documento
ORDER BY visita.id_visita 
LIMIT $empieza, $por_pagina;";


if (isset($_POST['consulta'])) {
    $q = $mysqli->real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM visita 
              INNER JOIN tipo_bo
              ON visita.id_tipo_boleta = tipo_bo.id_tipo_boleta
              INNER JOIN user
              ON visita.doc_func = user.documento
              WHERE visita.documento_visita LIKE '%".$q."%' 
              OR visita.nombre_visita LIKE '%".$q."%'
              OR visita.sexo LIKE '%".$q."%'
              OR visita.telefono LIKE '%".$q."%'
              OR visita.fecha_visita LIKE '%".$q."%'
              OR tipo_bo.tipo_boleta LIKE '%".$q."%'
              OR user.nombre LIKE '%".$q."%'";
              
}

$result = $mysqli->query($query);

if ($result->num_rows > 0) {
    $salida .= "<br>
    <div class='container'>
        <table class='table table tablas table-hover table-sm table-striped'>
            <thead class='table-dark'>
                <tr>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>sexo</th>
                    <th>Telefono</th>
                    <th>Fecha De Visita</th>
                    <th>Tipo De Boleta</th>
                    <th>Funcionario</th>
                </tr>
            </thead>
            <tbody>";

    while ($fila = $result->fetch_assoc()) {
    $salida .= "<tr>
        <td>".$fila['documento_visita']."</td>
        <td>".$fila['nombre_visita']."</td>
        <td>".$fila['sexo']."</td>
        <td>".$fila['telefono']."</td>
        <td>".$fila['fecha_visita']."</td>
        <td>".$fila['tipo_boleta']."</td>
        <td>".$fila['nombre']."</td>
    </tr>";
}

    $salida .= "</tbody></table>";
} else {
    $salida .= "No Se Encuentran Datos";
}

echo $salida;
$mysqli->close();
?>

<?php
// Paginación
$sql = $con->prepare("SELECT COUNT(*) 
                      FROM visita 
                      INNER JOIN tipo_bo 
                      ON visita.id_tipo_boleta = tipo_bo.id_tipo_boleta 
                      ORDER BY visita.id_visita");
$sql->execute();
$resul = $sql->fetchColumn();
$total_paginas = ceil($resul / $por_pagina);

if ($total_paginas == 0) {
    echo "<center>Lista Vacía</center>";
} else {
    echo "<center><a href='search_user.php?pagina=1'><i class='fa fa-arrow-left'></i></a>";
    for ($i = 1; $i <= $total_paginas; $i++) {
        echo "<a href='search_user.php?pagina=".$i."'> ".$i." </a>";
    }
    echo "<a href='search_user.php?pagina=$total_paginas'><i class='fa fa-arrow-right'></i></a></center>";
}
?>