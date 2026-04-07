<?php

namespace Controllers;

use MVC\Router;
use Model\ProgresoModulo;
use Model\ActiveRecord;
use Model\RespuestaActividad;

class CreceController
{
    public static function panel(Router $router)
    {
        session_start();

        // Protección de la ruta
        if (!isset($_SESSION['login']) || !$_SESSION['login']) {
            header('Location: /');
            return;
        }

        $id_usuario = $_SESSION['id_usuario'];

        $query = "SELECT m.id_modulo, m.nombre_modulo, m.descripcion, p.estatus, p.actividad_actual ";
        $query .= "FROM cat_modulos m ";
        $query .= "LEFT JOIN progreso_modulos p ON m.id_modulo = p.id_modulo ";
        $query .= "WHERE p.id_usuario = {$id_usuario} ";
        $query .= "ORDER BY m.id_modulo ASC";

        $modulos = ActiveRecord::getDB()->query($query);

        $progresos = [];
        while ($row = $modulos->fetch_assoc()) {
            $progresos[] = $row;
        }

        $router->render('crece/panel-modulos', [
            'titulo' => 'Panel de Módulos',
            'progresos' => $progresos
        ]);
    }

    public static function modulo1(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }
        $id_usuario = $_SESSION['id_usuario'];

        // CORRECCIÓN: Consulta manual con AND para asegurar que sea el Módulo 1
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 1 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Las respuestas ya estaban bien porque usaban SQL manual
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 1";
        $resultados = RespuestaActividad::consultarSQL($query);

        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        $router->render("modulos/modulo1", [
            'titulo' => 'Módulo 1 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo2(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 2 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 2";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo2", [
            'titulo' => 'Módulo 2 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo3(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 3 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 3";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo3", [
            'titulo' => 'Módulo 3 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo4(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 4 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 4";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo4", [
            'titulo' => 'Módulo 4 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo5(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 5 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 5";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo5", [
            'titulo' => 'Módulo 5 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo6(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 6 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 6";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo6", [
            'titulo' => 'Módulo 6 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function modulo7(Router $router)
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        // Protección básica: Si no hay sesión, podrías redirigir al login
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        if (!$id_usuario) {
            header('Location: /');
            return;
        }

        // 1. Buscamos el progreso específicamente para el Módulo 2
        $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = 7 LIMIT 1";
        $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
        $progreso = array_shift($resultadoProgreso);

        // Validación de seguridad por si no existe el registro
        if (!$progreso) {
            header('Location: /panel-modulos');
            return;
        }

        // 2. Consultamos las respuestas guardadas del Módulo 2
        // Usamos el id_modulo = 2 en el WHERE para no mezclar con el Módulo 1
        $query = "SELECT id_pregunta_act, respuesta FROM respuestas_actividades ";
        $query .= "WHERE id_usuario = {$id_usuario} AND id_modulo = 7";
        $resultados = RespuestaActividad::consultarSQL($query);

        // 3. Mapeamos las respuestas para pasarlas a la vista
        $respuestas_guardadas = [];
        foreach ($resultados as $res) {
            $respuestas_guardadas[$res->id_pregunta_act] = $res->respuesta;
        }

        // 4. Renderizamos la nueva vista del módulo 2
        $router->render("modulos/modulo7", [
            'titulo' => 'Módulo 7 | CRECE',
            'progreso' => $progreso,
            'respuestas' => $respuestas_guardadas
        ]);
    }

    public static function guardarActividad()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION)) {
                session_start();
            }

            $id_usuario = $_SESSION['id_usuario'];
            $id_modulo = $_POST['id_modulo'];
            $act_id = (int)$_POST['actividad_id'];

            // 1. Guardar respuestas dinámicas
            foreach ($_POST as $key => $value) {
                if (in_array($key, ['id_modulo', 'actividad_id'])) continue;

                $query = "SELECT * FROM respuestas_actividades WHERE id_usuario = {$id_usuario} ";
                $query .= "AND id_modulo = {$id_modulo} AND id_actividad = {$act_id} AND id_pregunta_act = '{$key}' LIMIT 1";

                $existe = RespuestaActividad::consultarSQL($query);
                $respuesta = !empty($existe) ? array_shift($existe) : new RespuestaActividad();

                $respuesta->id_usuario = $id_usuario;
                $respuesta->id_modulo = $id_modulo;
                $respuesta->id_actividad = $act_id;
                $respuesta->id_pregunta_act = $key;
                $respuesta->respuesta = $value;

                $respuesta->guardar(); // Persistencia automática
            }

            // 2. Actualizar el progreso del módulo (CORRECCIÓN AQUÍ)
            // Utilizamos la misma consulta manual segura que usaste en las vistas
            $queryProgreso = "SELECT * FROM progreso_modulos WHERE id_usuario = {$id_usuario} AND id_modulo = {$id_modulo} LIMIT 1";
            $resultadoProgreso = ProgresoModulo::consultarSQL($queryProgreso);
            $progreso = !empty($resultadoProgreso) ? array_shift($resultadoProgreso) : null;

            // 3. Validamos e incrementamos
            if ($progreso && $act_id === (int)$progreso->actividad_actual) {
                $progreso->actividad_actual += 1;

                // Ajusta este límite (5) dependiendo de cuántas actividades tenga el Módulo 2
                if ($act_id >= 5) {
                    $progreso->estatus = 'completado';
                }

                $progreso->guardar();
            }

            header("Location: /modulo" . $id_modulo);
            exit;
        }
    }
}
