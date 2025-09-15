<?php
require_once("../database/connection.php");
$db = new Database;
session_start();
$con = $db->conectar();


   if($_POST["inicio"]) {
    
      $nombre = $_POST["usuario"];
      $contra = $_POST["clave"];

    

      $sql = $con -> prepare("SELECT * FROM user WHERE user = ? ");
      $sql -> execute([$nombre]);
      $fila = $sql -> fetch();


      if ($fila && password_verify($contra, $fila['contrasena'])){
         $_SESSION['id_user'] = $fila['documento'];
         $_SESSION['nombres'] = $fila['nombre'];
         $_SESSION['usuario'] = $fila['user'];
         $_SESSION['doc_user'] = $fila['documento'];
         $_SESSION['tipo'] = $fila['id_tipo_user'];
         

         if ($_SESSION['tipo'] == 1) {
            header("Location: ../model/admin/index.php");
            exit();
         }

         if ($_SESSION['tipo'] == 2) {
            header("Location: ../model/usuarios/index.php");
            exit();
         }

         if ($_SESSION['tipo'] == 3) {
            header("Location: ../model/funcionario/index.php");
            exit();
         }
      }
         else {
            echo '<script>alert("Usuario o contraseña incorrecto");</script>';
            echo '<script>window.location="../index.html";</script>';
            exit();
         }
   }
   
?>