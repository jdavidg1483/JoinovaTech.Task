<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoinovaTECH | <?php echo $titulo ?? ''; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="shortcut icon" href="build/img/joinovatech.png" type="image/png">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Open+Sans&display=swap" rel="stylesheet"> 

    <!-- Tu CSS -->
    <link rel="stylesheet" href="build/css/app.css">

  <!-- Font Awesome oficial -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <?php echo $contenido; ?>
    <?php echo $script ?? ''; ?>

    <!-- ✅ Script para mostrar/ocultar contraseña -->
    <!-- <script>
      document.addEventListener('DOMContentLoaded', () => {
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        if (passwordInput && togglePassword) {
          const icon = togglePassword.querySelector('i');
          togglePassword.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
          });
        }
      });
    </script> -->
    <script src="/build/js/ocultar.js"></script>

</body>
</html>
