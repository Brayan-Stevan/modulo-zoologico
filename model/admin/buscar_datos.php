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
$query = "SELECT * FROM user 
          INNER JOIN tip_user 
          ON user.id_tipo_user = tip_user.id_tipo_user 
          ORDER BY user.documento 
          LIMIT $empieza, $por_pagina";

if (isset($_POST['consulta'])) {
    $q = $mysqli->real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM user 
              INNER JOIN tip_user 
              ON user.id_tipo_user = tip_user.id_tipo_user
              WHERE user.nombre LIKE '%".$q."%' 
              OR user.documento LIKE '%".$q."%'
              OR user.user LIKE '%".$q."%'
              OR tip_user.tipo_user LIKE '%".$q."%'
              OR user.correo LIKE '%".$q."%'";
}

$result = $mysqli->query($query);

if ($result->num_rows > 0) {
    $salida .= "<br><br>
    <div class='container'>
        <table class='table table-striped tablas table-hover table-sm table-striped'>
            <thead class='table-dark'>
                <tr>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Tipo Usuario</th>
                    <th>Usuario</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>";

    while ($fila = $result->fetch_assoc()) {
    $salida .= "<tr>
        <td>".$fila['documento']."</td>
        <td>".$fila['nombre']."</td>
        <td>".$fila['correo']."</td>
        <td>".$fila['tipo_user']."</td>
        <td>".$fila['user']."</td>
        <td>
            <a href=''
                onclick=\"window.open('update.php?id=".$fila['documento']."','update','width=700,height=700,toolbar=no'); return false;\">
                <button type='button' class='btn btn-outline-success btn-sm'>Actualizar</button>
            </a>
        </td>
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
                      FROM user 
                      INNER JOIN tip_user 
                      ON user.id_tipo_user = tip_user.id_tipo_user 
                      ORDER BY user.documento");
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