<?php
// Verificar las credenciales del usuario aquí
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $num = $_POST['numero'];
  $password = $_POST['password'];
  

  // Lógica de autenticación (ejemplo básico)
  if ($username === 'Vigil' && $num ===1234 && $password === 'CocaVigil01') {
    // Inicio de sesión exitoso, redirigir a la página correspondiente
    header('principal.php');
    exit();
  } else {
    // Credenciales inválidas, mostrar mensaje de error
    echo 'Usuarion, número de usuario, o contraseña incorrectos. Por favor, intenta nuevamente.';
  }
}
?>