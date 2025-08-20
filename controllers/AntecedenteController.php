<?php

require_once 'models/AntecedenteAcademicoModel.php';
require_once 'models/AntecedenteLaboralModel.php';
require_once 'views/jsonResponse.php';

class AntecedenteController {
    private $academicoModel;
    private $laboralModel;

    public function __construct() {
        $this->academicoModel = new AntecedenteAcademicoModel();
        $this->laboralModel = new AntecedenteLaboralModel();
    }

    // ANTECEDENTES ACADÉMICOS
    public function createAcademico($data) {
        $result = $this->academicoModel->create($data);
        if (isset($result['error'])) {
            return jsonResponse($result, 400);
        }
        return jsonResponse($result, 201);
    }

    public function getAcademicosByCandidato($candidato_id) {
        $antecedentes = $this->academicoModel->getByCandidato($candidato_id);
        return jsonResponse(array_values($antecedentes));
    }

    // ANTECEDENTES LABORALES
    public function createLaboral($data) {
        $result = $this->laboralModel->create($data);
        if (isset($result['error'])) {
            return jsonResponse($result, 400);
        }
        return jsonResponse($result, 201);
    }

    public function getLaboralesByCandidato($candidato_id) {
        $antecedentes = $this->laboralModel->getByCandidato($candidato_id);
        return jsonResponse(array_values($antecedentes));
    }
}