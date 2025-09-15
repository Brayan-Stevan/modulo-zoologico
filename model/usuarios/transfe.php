<?php
session_start();
require_once("../../database/connection.php");
$db = new Database;
$con = $db->conectar();

$sql = $con->prepare("SELECT * FROM user WHERE id_documento = ?");
$sql->execute([$_GET['id']]);
$receptor = $sql->fetch();

$doc = $_SESSION['doc_user']; 
$msg = "";

if (isset($_POST['update'])) {
    $monto = $_POST['sal'];
    $fechaHora = date("Y-m-d H:i:s");
    $id_destinatario = $receptor['id_documento'];

    
    $insert = $con->prepare("INSERT INTO transferencia (monto, fecha_hora, id_documento)
                             VALUES (?, ?, ?)");
    $insert->execute([$monto, $fechaHora, $doc]);

    
    $updateSaldoRem = $con->prepare("UPDATE user SET saldo_inicial = saldo_inicial - ? WHERE id_documento = ?");
    $updateSaldoRem->execute([$monto, $doc]);

    
    $updateSaldoDest = $con->prepare("UPDATE user SET saldo_inicial = saldo_inicial + ? WHERE id_documento = ?");
    $updateSaldoDest->execute([$monto, $id_destinatario]);

    $msg = "Transferencia de $monto realizada con éxito a " . $receptor['nombre'] . " el $fechaHora";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
            <h3 class="text-center mb-4">Realizar Transferencia</h3>

            <?php if (!empty($msg)): ?>
                <div class="alert alert-success text-center"><?php echo $msg; ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Monto a transferir</label>
                    <input type="number" name="sal" class="form-control" min="1" required>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="update" class="btn btn-primary">Enviar</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
