<?php 
session_start(); 
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $correo = $_POST['correo']; 
    $password = $_POST['password']; 

    $sql = "SELECT * FROM usuarios WHERE email = ?"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("s", $correo); 
    $stmt->execute(); 
    $resultado = $stmt->get_result(); 

    if ($usuario = $resultado->fetch_assoc()) { 

        if (password_verify($password, $usuario['password'])) { 

            $_SESSION['idusuario'] = $usuario['idusuario']; 
            $_SESSION['name'] = $usuario['name']; 
            $_SESSION['rol'] = $usuario['rol']; 

            // REDIRECCIONES
            if ($usuario['rol'] == 'admin') { 
                header("Location: ../admin/dashboard.php"); 
            } else { 
                header("Location: ../index.php"); 
            } 

            exit(); 

        } else { 
            echo "Contraseña incorrecta"; 
        } 

    } else { 
        echo "Usuario no encontrado"; 
    } 
} 
?>