<?php

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController {
  public static function login(Router $router) {
    $alertas = [];

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
       $usuario = new Usuario($_POST);
       
       $alertas = $usuario->validarLogin();

       if(empty($alertas)) {
        //  verificar que el usuario exita
        $usuario = Usuario::where('email', $usuario->email);

        if(!$usuario || !$usuario->confirmado) {
          Usuario::setAlerta('error', 'El Usuario No existe o Cuenta No verificada');
        } else {
          // El usuario existe
          if(password_verify($_POST['password'], $usuario->password)) {
          //  iniciar la sesion
          session_start();
          $_SESSION['id'] = $usuario->id;
          $_SESSION['nombre'] = $usuario->nombre;
          $_SESSION['email'] = $usuario->email;
          $_SESSION['login'] = true;
          
          // Redireccionar 
          header('Location: /dashboard');
          } else {
            Usuario::setAlerta('error', 'Password Incorrecto');
          }
        }
        
       }
    }
    
    $alertas = Usuario::getAlertas();
    // Remder a la vista
    $router->render('auth/login', [
      'titulo' => 'Iniciar Sesion',
      'alertas' => $alertas
    ]);
  }

  public static function logout(Router $router) {
    session_start();
    $_SESSION = [];
    header('Location: /');
  
  }

  public static function crear(Router $router) {
    $alertas = [];
    $usuario = new Usuario;
    
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
      $usuario->sincronizar($_POST);
      
      $alertas = $usuario->validarCuentaNueva();
      $existeUsuario = Usuario::where('email', $usuario->email);
     
      if(empty($alertas)) {
         if($existeUsuario) {
        Usuario::setAlerta('error', 'El Usuario ya esta registrado');
        $alertas = Usuario::getAlertas();
      } else {
        // Hashear el Password
        $usuario->validarPassword();
        $usuario->hashPassword();
        // Eliminar password2
        unset($usuario->password2);
        // Generar Token 
        $usuario->crearToken();
       
        // Crear un Nuevo Usuario
       $resultado = $usuario->guardar();

      //  Enviar email
      $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
      $email->enviarConfirmacion();

       if($resultado) {
          header('Location: /mensaje');
       }
      }
      }
      
      
    }

      // Remder a la vista
    $router->render('auth/crear', [
      'titulo' => 'Crear Tu Cuenta',
      'usuario' => $usuario,
      'alertas' => $alertas
    ]);
  }

 public static function olvide(Router $router) {
    $alertas = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email']);

        if (!$email) {
            $alertas['error'][] = 'El email es obligatorio';
        } else {
            // Buscar usuario
            $usuario = Usuario::where('email', $email);
            if ($usuario && $usuario->confirmado)  {
              // Generar token
              $usuario->crearToken();
              unset($usuario->password2);

              // actualizar usuario
              $usuario->guardar();
              //  Enviar email
             $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
             $email->enviarInstrucciones();

                // Enviar email o generar token (según tu lógica)
                $alertas['exito'][] = 'Se ha enviado un correo para restablecer tu contraseña';
            } else {
                $alertas['error'][] = 'No existe un usuario con ese email';
            }
        }
    }

    $router->render('auth/olvide', [
         'titulo' => 'Olvide mi Password',
        'alertas' => $alertas
    ]);
}


     public static function restablecer(Router $router) {
    $token = s($_GET['token']);
    $mostrar = true;
    if(!$token) {
      header('Location: /');
    }

    // Identificar al usuario con este token
    $usuario = Usuario::where('token', $token);
    if(empty($usuario)) {
      Usuario::setAlerta('error', 'Token no Valido');
      $mostrar = false;
    }
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Agregar nuevo password
      $usuario->sincronizar($_POST);

      // validar el  password
      $alertas = $usuario->validarPassword();

      if(empty($alertas)) {
        // hashear el password
        $usuario->hashPassword();
        // Eliminar el token
        $usuario->token = null;
        // Guardar el usuario en la BD
       $resultado =  $usuario->guardar();
        // Redireccionar
       if($resultado) {
        header('Location: /');
       }
      }
     
    }

    $alertas = Usuario::getAlertas();
     // muestra la vista
    $router->render('auth/restablecer', [
      'titulo' => 'Restablecer Password',
      'alertas' => $alertas,
      'mostrar' => $mostrar
    ]);
  }

  public static function mensaje(Router $router) {
   $router->render('auth/mensaje', [
    'titulo' => 'Cuenta Creada con Exito'
   ]);

  
  }

 public static function confirmar(Router $router) {
    // 1. Obtener y validar el token
    $token = s($_GET['token']);
    if(!$token) {
        header('Location: /');
        return; // Asegurar que el script se detenga después de la redirección
    }
    
    // 2. Encontrar al usuario con el token
    $usuario = Usuario::where('token', $token);

    if(!$usuario) {
        // 3a. Error: Token no válido
        Usuario::setAlerta('error', 'Token No Válido');
    } else {
        // 3b. Éxito: Confirmar la cuenta y limpiar el token
        
        // Aplicar los cambios al objeto
        
        $usuario->confirmado = '1'; // A menudo se usa '1' como string en algunos ORMs
        $usuario->token = null;
        
        // El unset($usuario->password2) es opcional si solo es una propiedad temporal.
        
        // 🔴 CRUCIAL: GUARDAR LOS CAMBIOS EN LA BASE DE DATOS
        $resultado = $usuario->guardar(); // Asumiendo que 'guardar()' actualiza el registro

        if ($resultado) {
            Usuario::setAlerta('exito', 'Cuenta Confirmada Correctamente');
        } else {
             // Manejar un error de guardado en la DB, si es necesario
             Usuario::setAlerta('error', 'Error al guardar la confirmación');
        }
    }

    // 4. Renderizar la vista
    $alertas = Usuario::getAlertas();
    
    $router->render('auth/confirmar', [
        'titulo' => 'Tu cuenta Ha sido confirmada',
        'alertas' => $alertas,
        'usuario' => $usuario // Opcional: pasar el usuario a la vista
    ]);
}
}