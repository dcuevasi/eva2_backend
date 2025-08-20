<?php 

require_once 'models/PostulacionModel.php';
require_once 'views/jsonResponse.php';

class PostulacionController {
    private $model;

    public function __construct() {
        $this->model = new PostulacionModel();
    }

    public function create($data, $usuario_rol = null) {
        // Solo candidatos pueden postular
        if ($usuario_rol && $usuario_rol !== 'Candidato') {
            return jsonResponse(["error" => "Solo candidatos pueden postular"], 403);
        }

        $result = $this->model->create($data);
        if (isset($result['error'])) {
            return jsonResponse($result, 400);
        }
        return jsonResponse($result, 201);
    }

    public function getAll() {
        return jsonResponse($this->model->getAll());
    }

    public function getByOferta($oferta_id, $usuario_rol = null) {
        // Solo reclutadores pueden ver postulaciones por oferta
        if ($usuario_rol && $usuario_rol !== 'Reclutador') {
            return jsonResponse(["error" => "Solo reclutadores pueden ver esta información"], 403);
        }

        $postulaciones = $this->model->getByOferta($oferta_id);
        return jsonResponse(array_values($postulaciones));
    }

    public function getByCandidato($candidato_id, $usuario_rol = null) {
        // Solo el mismo candidato puede ver sus postulaciones
        if ($usuario_rol && $usuario_rol !== 'Candidato') {
            return jsonResponse(["error" => "Solo candidatos pueden ver sus postulaciones"], 403);
        }

        $postulaciones = $this->model->getByCandidato($candidato_id);
        return jsonResponse(array_values($postulaciones));
    }

    public function updateEstado($id, $data, $usuario_rol = null) {
        // Solo reclutadores pueden cambiar estados
        if ($usuario_rol && $usuario_rol !== 'Reclutador') {
            return jsonResponse(["error" => "Solo reclutadores pueden cambiar estados"], 403);
        }

        $estado = $data['estado_postulacion'] ?? '';
        $comentario = $data['comentario'] ?? '';

        if ($this->model->updateEstado($id, $estado, $comentario)) {
            return jsonResponse(["message" => "Estado actualizado correctamente"]);
        }
        return jsonResponse(["error" => "No se pudo actualizar el estado"], 404);
    }

    public function getById($id) {
        $postulacion = $this->model->getById($id);
        if (!$postulacion) {
            return jsonResponse(["error" => "Postulación no encontrada"], 404);
        }
        return jsonResponse($postulacion);
    }
}