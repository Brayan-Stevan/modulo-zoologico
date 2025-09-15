<?php
session_start();
require_once("../../database/connection.php");
$db = new Database;
$con = $db->conectar();

$id_funcionario = $_SESSION['doc_user'];

try {
    // Validar y procesar los datos del formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $docu   = trim($_POST['docu']);
        $nomb       = trim($_POST['nomb']);
        $sex      = trim($_POST['sex']);
        $telefo     = trim($_POST['telefo']);
        $tipo_boleta  = trim($_POST['tipo_boleta']);

        
        $insert = $con->prepare("INSERT INTO visita 
        (documento_visita, nombre_visita, sexo, telefono, fecha_visita, id_tipo_boleta, doc_func) 
        VALUES (?, ?, ?, ?, NOW(), ?, ?)");

        $insert->execute([$docu, $nomb, $sex, $telefo, $tipo_boleta, $id_funcionario]);

        echo json_encode(['message' => 'Visita registrada correctamente.']);
    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}
