<?php

namespace Controllers;

use Model\Tarea;
use Model\Proyecto;
use MVC\Router; // 🔹 Asegúrate de tener esta importación si usas Router

class tareaController {
  public static function index() {
    $proyectoId = $_GET['id'];
     if(!$proyectoId) header('Location: /dashboard');
    

     $proyecto = Proyecto::where('url', $proyectoId);

     session_start();

     if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) header('Location: /404');
     
     $tareas = Tarea::belongTo('proyectoId', $proyecto->id);
     echo json_encode(['tareas'=> $tareas]);
  }

  public static function crear(Router $router)
  {
    session_start();
    isAuth();

    $proyectoUrl = $_POST['proyectoId'];
    $proyecto = Proyecto::where('url', $proyectoUrl);

 

    if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
        echo json_encode(['tipo' => 'error', 'mensaje' => 'Proyecto no válido']);
        return;
    }

    // Crear la tarea
    $tarea = new Tarea($_POST);
    $tarea->proyectoId = $proyecto->id; // Asignar el ID numérico real

    
    $resultado = $tarea->guardar();



    if ($resultado) {
        $respuesta = [
            'tipo' => 'exito',
            'id' => $resultado['id'] ?? null,
            'mensaje' => 'Tarea creada correctamente',
            'tarea' => $tarea,
            'proyectoId' => $proyecto->id
        ];
    } else {
        $respuesta = [
            'tipo' => 'error',
            'mensaje' => 'Error al guardar en la base de datos'
        ];
    }

    echo json_encode($respuesta);
  }

public static function actualizar() {
    session_start();

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Validar que el proyecto exista
        $proyecto = Proyecto::where('url', $_POST['proyectoId']);

        if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
            echo json_encode([
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al actualizar la tarea (proyecto no válido)'
            ]);
            return;
        }

        // Crear la tarea con los datos recibidos
        $tarea = new Tarea($_POST);
        $tarea->proyectoId = $proyecto->id;

        // Intentar guardar la actualización
        $resultado = $tarea->guardar();

        if ($resultado) {
            echo json_encode([
                'tipo' => 'exito',
                'mensaje' => 'Tarea actualizada correctamente',
                'tarea' => $tarea
            ]);
        } else {
            echo json_encode([
                'tipo' => 'error',
                'mensaje' => 'No se pudo actualizar la tarea en la base de datos'
            ]);
        }
    }
}


public static function eliminar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        session_start();
        isAuth(); // ✅ si usas la función global de autenticación

        // Validar que el proyecto exista
        $proyecto = Proyecto::where('url', $_POST['proyectoId']);

        if (!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
            echo json_encode([
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al eliminar la tarea (proyecto no válido)'
            ]);
            return;
        }

        // Crear el objeto Tarea con los datos recibidos
        $tarea = new Tarea($_POST);

        // Ejecutar eliminación
        $resultado = $tarea->eliminar();

        if ($resultado) {
            echo json_encode([
                'tipo' => 'exito',
                'mensaje' => 'Tarea eliminada correctamente'
            ]);
        } else {
            echo json_encode([
                'tipo' => 'error',
                'mensaje' => 'No se pudo eliminar la tarea de la base de datos'
            ]);
        }
    }
}

}
