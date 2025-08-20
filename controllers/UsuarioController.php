<?php
require_once 'models/UsuarioModel.php';
require_once 'views/jsonResponse.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function create($data) {
        $result = $this->model->create($data);
        if (isset($result['error'])) {
            return jsonResponse($result, 400);
        }
        return jsonResponse($result, 201);
    }

    public function getAll() {
        return jsonResponse($this->model->getAll());
    }

    public function getById($id) {
        $usuario = $this->model->getById($id);
        if (!$usuario) {
            return jsonResponse(["error" => "Usuario no encontrado"], 404);
        }
        return jsonResponse($usuario);
    }

    public function getReclutadores() {
        return jsonResponse($this->model->getByRol('Reclutador'));
    }

    public function getCandidatos() {
        return jsonResponse($this->model->getByRol('Candidato'));
    }

    public function update($id, $data) {
        if ($this->model->update($id, $data)) {
            return jsonResponse(["message" => "Usuario actualizado correctamente"]);
        }
        return jsonResponse(["error" => "No se pudo actualizar el usuario"], 404);
    }

    public function delete($id) {
        if ($this->model->delete($id)) {
            return jsonResponse(["message" => "Usuario desactivado correctamente"]);
        }
        return jsonResponse(["error" => "No se pudo desactivar el usuario"], 404);
    }
}