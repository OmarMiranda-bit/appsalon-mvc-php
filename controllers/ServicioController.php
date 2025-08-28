<?php
namespace Controllers;

use Model\Servicio;
use MVC\Router;

class ServicioController {
    public static function index(Router $router) {
        session_start();
        isAdmin();
        $servicios = Servicio::all();
        
        $router->render('servicios/index', [
            'nombre' => $_SESSION['nombre'],
            'servicios' => $servicios
        ]);
    }

    public static function crear(Router $router) {
        session_start();
        isAdmin();

        $servicio = new Servicio;
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lógica para crear un nuevo servicio
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();

            if(empty($alertas)) {
                // Guardar en la base de datos
                $servicio->guardar();
                header('Location: /servicios');
            }
        }
        
        $router->render('servicios/crear', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function actualizar(Router $router) {
        session_start();
        isAdmin();
        
        if(!is_numeric($_GET['id'])) return; // Validar que el ID sea numerico
        $servicio = Servicio::find($_GET['id']); // Funciona para autocompletar los campos segun su ID
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lógica para actualizar un servicio existente
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();

            if(empty($alertas)) {
                $servicio->guardar();
                header('Location: /servicios');
            }
        }
        
        $router->render('servicios/actualizar', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }

    public static function eliminar() {
        session_start();
        isAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lógica para eliminar un servicio existente
            $id = $_POST['id'];
            $servicio = Servicio::find($id);

            $servicio->eliminar();
            header('Location: /servicios');
        }

    }
}