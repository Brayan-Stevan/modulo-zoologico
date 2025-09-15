<?php
session_start();
require_once("../../database/connection.php");
$db = new Database;
$con = $db->conectar();

$doc = $_SESSION['doc_user'];

$sql = $con->prepare("SELECT * 
                      FROM user 
                      INNER JOIN tip_user ON user.id_tipo_user = tip_user.id_tipo_user 
                      WHERE user.documento = :doc");
$sql->bindParam(':doc', $_SESSION['doc_user']);
$sql->execute();
$fila = $sql->fetch(PDO::FETCH_ASSOC);


/* $consulta = $con->query("SELECT id, nombre, correo, celular FROM pr ORDER BY id ASC");
$consulta->execute();
$usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC); */
?>

<!DOCTYPE html>
<html lang="es">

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
    <!-- Bootstrap 5 -->

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="registros.js"></script>
</head>

<body class="bg-light">

    <div class="container py-4">
        <h5 class="text-center mb-2">Bienvenido Señ@r <?php echo $fila['nombre']; ?> Tu Rol Es <?php echo $fila['tipo_user']; ?></h5>
        <h2 class="text-center mb-4">Gestión de Visitas - Zoológico</h2>

        <div class="row g-4">

            <!-- Formulario manual -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        Registrar Visita Manualmente
                    </div>
                    <div class="card-body">
                        <form enctype="multipart/form-data" id="form-zoologico" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Documento Del Visitante</label>
                                <input type="number" id="docu" name="docu" class="form-control" placeholder=" Ej. 10064..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre del Visitante</label>
                                <input type="text" id="nomb" name="nomb" class="form-control" placeholder="Ej. Juan Pérez" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sexo</label>
                                <select name="sex" id="sex" class="form-select" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Telefono del Visitante</label>
                                <input type="number" id="telefo" name="telefo" class="form-control" placeholder="321..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de Entrada</label>
                                <select name="tipo_boleta" id="tipo_boleta" class="form-select sol" required>
                                    <option value="">Seleccione Tipo De Boleta</option>
                                    <?php
                                    $control = $con->prepare("SELECT * FROM tipo_bo WHERE id_tipo_boleta IN (1, 2, 3)");
                                    $control->execute();

                                    while ($tp = $control->fetch(mode: PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $tp['id_tipo_boleta'] . '">' . $tp['tipo_boleta'] . '</option>';
                                    }

                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Guardar Visita</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Subida de CSV -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        Cargar Visitas desde Archivo CSV
                    </div>
                    <div class="card-body">
                        <form action="datos_csv.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Seleccionar archivo (.csv)</label>
                                <input type="file" id="csv" name="data_csv" class="form-control" accept=".csv" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Subir Archivo</button>
                        </form>
                        <small class="text-muted d-block mt-2">
                            El archivo debe contener: documento, visitante, fecha_hora, tipo_boleta.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de registros -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-dark text-white">
                Registros de Visitas
            </div>
            <div class="card-body">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <form class="d-flex" role="search">
                            <!-- <label for="caja_busqueda">Buscar: </label> -->
                            <input class="form-control me-2" type="text" name="caja-busqueda" id="caja-busqueda" placeholder="Buscar" aria-label="Search">
                        </form>
                        <div id="datos"></div>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const form = document.getElementById('form-zoologico');

        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append('docu', document.getElementById('docu').value);
            formData.append('nomb', document.getElementById('nomb').value);
            formData.append('sex', document.getElementById('sex').value);
            formData.append('telefo', document.getElementById('telefo').value);
            formData.append('tipo_boleta', document.getElementById('tipo_boleta').value);

            try {
                const response = await fetch('guardar_visitas.php', {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.json();

                if (result.message) {
                    alert(result.message);
                    limpiarFormulario();
                } else if (result.error) {
                    alert(result.error);
                }
            } catch (error) {
                console.error(error);
                alert('Error al conectar con el servidor.');
            }
        });

        function limpiarFormulario() {
            document.getElementById('docu').value = '';
            document.getElementById('nomb').value = '';
            document.getElementById('sex').value = '';
            document.getElementById('telefo').value = '';
            document.getElementById('tipo_boleta').value = '';
        }
    </script>
</body>

</html>