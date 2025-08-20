<?php
error_reporting(0);
ini_set('display_errors', 0);

// Importar controladores
require_once 'controllers/UsuarioController.php';
require_once 'controllers/OfertaLaboralController.php';
require_once 'controllers/PostulacionController.php';
require_once 'controllers/AntecedenteController.php';

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');
$request = explode('/', $uri);

// Eliminar "evaluacion_1" del array si está presente
if ($request[0] === 'evaluacion_1') {
    array_shift($request);
}

if (empty($request[0])) {
    echo json_encode(["message" => "API Cliente Feliz funcionando correctamente"]);
    exit;
}

// Obtener datos del cuerpo de la petición
$data = json_decode(file_get_contents("php://input"), true) ?? [];

// RUTAS USUARIOS
if ($request[0] === 'usuarios') {
    $controller = new UsuarioController();
    $id = $request[1] ?? null;

    switch ($method) {
        case 'GET':
            if ($id) {
                echo $controller->getById($id);
            } elseif (isset($request[1]) && $request[1] === 'reclutadores') {
                echo $controller->getReclutadores();
            } elseif (isset($request[1]) && $request[1] === 'candidatos') {
                echo $controller->getCandidatos();
            } else {
                echo $controller->getAll();
            }
            break;
        case 'POST':
            echo $controller->create($data);
            break;
        case 'PUT':
            echo $controller->update($id, $data);
            break;
        case 'DELETE':
            echo $controller->delete($id);
            break;
        default:
            http_response_code(405);
            echo json_encode(["error" => "Método no permitido"]);
    }
}

// RUTAS OFERTAS LABORALES
elseif ($request[0] === 'ofertas-laborales') {
    $controller = new OfertaLaboralController();
    $id = $request[1] ?? null;
    $usuario_rol = $data['usuario_rol'] ?? null;

    switch ($method) {
        case 'GET':
            // PRIMERO verificar rutas especiales
            if (isset($request[1]) && $request[1] === 'activas') {
                // GET /ofertas-laborales/activas
                echo $controller->getActivas();
            } elseif ($id) {
                // GET /ofertas-laborales/{id}/postulaciones
                if (isset($request[2]) && $request[2] === 'postulaciones') {
                    $postulacionController = new PostulacionController();
                    echo $postulacionController->getByOferta($id, $usuario_rol);
                } else {
                    // GET /ofertas-laborales/{id}
                    echo $controller->getById($id);
                }
            } else {
                // GET /ofertas-laborales
                echo $controller->getAll();
            }
            break;
        case 'POST':
            echo $controller->create($data, $usuario_rol);
            break;
        case 'PUT':
            echo $controller->update($id, $data, $usuario_rol);
            break;
        case 'PATCH':
            // PATCH /ofertas-laborales/{id}/deactivate
            if (isset($request[2]) && $request[2] === 'deactivate') {
                echo $controller->deactivate($id, $usuario_rol);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Ruta no encontrada"]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(["error" => "Método no permitido"]);
    }
}

// RUTAS POSTULACIONES
elseif ($request[0] === 'postulaciones') {
    $controller = new PostulacionController();
    $id = $request[1] ?? null;
    $usuario_rol = $data['usuario_rol'] ?? null;

    switch ($method) {
        case 'GET':
            if ($id) {
                echo $controller->getById($id);
            } else {
                echo $controller->getAll();
            }
            break;
        case 'POST':
            echo $controller->create($data, $usuario_rol);
            break;
        case 'PATCH':
            // PATCH /postulaciones/{id}/estado
            if (isset($request[2]) && $request[2] === 'estado') {
                echo $controller->updateEstado($id, $data, $usuario_rol);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Ruta no encontrada"]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(["error" => "Método no permitido"]);
    }
}

// RUTAS MIS POSTULACIONES (para candidatos)
elseif ($request[0] === 'mis-postulaciones') {
    $controller = new PostulacionController();
    $candidato_id = $request[1] ?? null;
    $usuario_rol = $data['usuario_rol'] ?? 'Candidato';

    switch ($method) {
        case 'GET':
            if ($candidato_id) {
                echo $controller->getByCandidato($candidato_id, $usuario_rol);
            } else {
                http_response_code(400);
                echo json_encode(["error" => "ID de candidato requerido"]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(["error" => "Método no permitido"]);
    }
}

// RUTAS ANTECEDENTES
elseif ($request[0] === 'antecedentes') {
    $controller = new AntecedenteController();
    $tipo = $request[1] ?? null; // 'academicos' o 'laborales'
    $candidato_id = $request[2] ?? null;

    switch ($method) {
        case 'GET':
            if ($tipo === 'academicos' && $candidato_id) {
                echo $controller->getAcademicosByCandidato($candidato_id);
            } elseif ($tipo === 'laborales' && $candidato_id) {
                echo $controller->getLaboralesByCandidato($candidato_id);
            } else {
                http_response_code(400);
                echo json_encode(["error" => "Ruta inválida. Use /antecedentes/academicos/{candidato_id} o /antecedentes/laborales/{candidato_id}"]);
            }
            break;
        case 'POST':
            if ($tipo === 'academicos') {
                echo $controller->createAcademico($data);
            } elseif ($tipo === 'laborales') {
                echo $controller->createLaboral($data);
            } else {
                http_response_code(400);
                echo json_encode(["error" => "Tipo de antecedente inválido"]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(["error" => "Método no permitido"]);
    }
}

// RUTA NO ENCONTRADA
else {
    http_response_code(404);
    echo json_encode([
        "error" => "Ruta no encontrada", 
        "ruta_solicitada" => $request[0],
        "rutas_disponibles" => [
            "usuarios",
            "ofertas-laborales", 
            "postulaciones",
            "mis-postulaciones",
            "antecedentes"
        ]
    ]);
}