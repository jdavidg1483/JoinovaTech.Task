<?php
namespace Controllers;

use Model\Proyecto;
use Model\Usuario;
use MVC\Router;

class DashboardController {

  public static function index(Router $router) {
     session_start();
     isAuth();

     $id = $_SESSION['id'];
     $proyectos = Proyecto::belongTo('propietarioId', $id);

  
   $router->render('dashboard/index', [
      'titulo' => 'Proyectos',
      'proyectos' => $proyectos
   ]);
  }

  public static function crear_proyecto(Router $router) {
     session_start();
     isAuth();
     $alertas = [];

     if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $proyecto = new Proyecto($_POST);
       
      //   validar
      $alertas = $proyecto->validarProyecto();

      if(empty($alertas)) {
         // generar una UrL unica
         $hash = md5(uniqid());
         $proyecto->url = $hash;
         // Almacenar el creador del ecto
         $proyecto->propietarioId = $_SESSION['id'];
         // Guardar el Proyecto
         $proyecto->guardar();
         // Redireccionar
      header('Location: /proyecto?id=' . $proyecto->url);



      }
     }
     $router->render('dashboard/crear-proyecto', [
        'alertas' => $alertas,
        'titulo' => 'Crear Proyecto'
   ]);
  }

  public static function proyecto(Router $router) {
    session_start();
     isAuth();
     $alertas = [];

     $token = $_GET['id'];

     if(!$token) {
      header('Location: /dashboard');
     }
     //   revisar el propietarioId
     $proyecto = Proyecto::where('url', $token);
     if($proyecto->propietarioId !== $_SESSION['id']) {
      header('Location: /dashboard');
     }

     $router->render('dashboard/proyecto', [
      'titulo' => $proyecto->proyecto
   ]);
  }
  public static function perfil(Router $router) {
    session_start();
    isAuth();
    $alertas = [];
    $usuario = Usuario::find($_SESSION['id']);

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuario->sincronizar($_POST);
        $alertas = $usuario->validar_perfil(); // 1. Validar campos (nombre, email)
        
        if(empty($alertas)) {
            // 2. Verificar si el nuevo email ya está registrado por OTRO usuario
            $existeUsuario = Usuario::where('email', $usuario->email);

            // 🟢 CORRECCIÓN DE LÓGICA
            // El usuario existe Y el ID del usuario encontrado es diferente al ID del usuario actual
            if($existeUsuario && $existeUsuario->id !== $usuario->id) {
                // Mensaje de error (no puede usar el email de otra persona)
                Usuario::setAlerta('error', 'El email ya se encuentra registrado por otro usuario');
            } else {
                // 3. Guardar el Usuario (si el email es suyo o es un email nuevo y único)
                $usuario->guardar();
                
                // Alertas de exito
                Usuario::setAlerta('exito', 'Cambios guardados con Éxito');
                
                // Asignar el nombre nuevo a la barra de navegación (SESSION)
                $_SESSION['nombre'] = $usuario->nombre;
            }
        }
        
        // 4. Obtener las alertas (de validación o de la DB) para renderizar
        $alertas = $usuario->getAlertas();
    }

    $router->render('dashboard/perfil', [
        'titulo' => 'Perfil',
        'usuario' => $usuario,
        'alertas' => $alertas
    ]);
}

public static function cambiar_password(Router $router) {
    session_start();
    isAuth();
    $alertas = [];
    
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
       $usuario = Usuario::find($_SESSION['id']);

      //  sincronizar con los dato del usuario
      $usuario->sincronizar($_POST);
      $alertas = $usuario->nuevo_password();
       if(empty($alertas)) {
         $resultado = $usuario->comprobar_password();
        if($resultado) {
         // Asignar el nuevo password
         $usuario->password = $usuario->password_nuevo;
         // eliminar propiedades no necesarias
         unset($usuario->password_actual);
         unset($usuario->password_nuevo);
         // Hashear nuevo password
         $usuario->hashPassword();
         // actualizar usuario
         $resultado = $usuario->guardar();
         
         if($resultado) {
            Usuario::setAlerta('exito', 'Password Actualizado Correctamente');
            $alertas = $usuario->getAlertas();
         }
        } else {
         Usuario::setAlerta('error', 'Password Incorrecto');
         $alertas = $usuario->getAlertas();
        }
       }

    }
   $router->render('dashboard/cambiar-password', [
      'titulo' => 'Cambiar Password',
      'alertas' => $alertas
   ]);
}
}