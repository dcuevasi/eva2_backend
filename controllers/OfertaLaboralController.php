<?php

require_once 'models/OfertaLaboralModel.php';
require_once 'views/jsonResponse.php';

class OfertaLaboralController {
    private $model;

    public function __construct() {
        $this->model = new OfertaLaboralModel();
    }

    public function create($data, $usuario_rol = null) {
        // Validación de rol
        if ($usuario_rol && $usuario_rol !== 'Reclutador') {
            return jsonResponse(["error" => "Solo reclutadores pueden crear ofertas"], 403);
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

    public function getActivas() {
        return jsonResponse($this->model->getActivas());
    }

    public function getById($id) {
        $oferta = $this->model->getById($id);
        if (!$oferta) {
            return jsonResponse(["error" => "Oferta no encontrada"], 404);
        }
        return jsonResponse($oferta);
    }

    public function update($id, $data, $usuario_rol = null) {
        // Validación de rol
        if ($usuario_rol && $usuario_rol !== 'Reclutador') {
            return jsonResponse(["error" => "Solo reclutadores pueden editar ofertas"], 403);
        }

        if ($this->model->update($id, $data)) {
            return jsonResponse(["message" => "Oferta actualizada correctamente"]);
        }
        return jsonResponse(["error" => "No se pudo actualizar la oferta"], 404);
    }

    public function deactivate($id, $usuario_rol = null) {
        // Validación de rol
        if ($usuario_rol && $usuario_rol !== 'Reclutador') {
            return jsonResponse(["error" => "Solo reclutadores pueden desactivar ofertas"], 403);
        }

        if ($this->model->deactivate($id)) {
            return jsonResponse(["message" => "Oferta desactivada correctamente"]);
        }
        return jsonResponse(["error" => "No se pudo desactivar la oferta"], 404);
    }
}