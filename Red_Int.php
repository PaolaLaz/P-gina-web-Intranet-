<?php
// Este archivo se llamaría "validar_login.php"

// Obtener los valores del formulario de inicio de sesión
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Aquí deberías realizar la validación de usuario y contraseña
// Verificar si son válidos en tu sistema de autenticación

if ($usuario == 'usuario_valido' && $contrasena == 'contrasena_valida') {
  // Si las credenciales son válidas, redirige al usuario a la página deseada
  header('Location: intranet_principal.php');
  exit(); // Es importante detener la ejecución del script después de la redirección
} else {
  // Si las credenciales no son válidas, puedes mostrar un mensaje de error o redirigir a otra página
  header('Location: inicio_sesion.php?error=1');
  exit();
}
?>
