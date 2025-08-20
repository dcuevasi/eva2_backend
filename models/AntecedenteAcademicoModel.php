<?php

class AntecedenteAcademicoModel {
    private $dataPath = 'data/antecedentes_academicos.json';

    private function readData() {
        if (!file_exists($this->dataPath)) {
            if (!is_dir('data')) mkdir('data', 0777, true);
            file_put_contents($this->dataPath, json_encode([], JSON_PRETTY_PRINT));
        }
        return json_decode(file_get_contents($this->dataPath), true) ?? [];
    }

    private function writeData($data) {
        return file_put_contents($this->dataPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function create($data) {
        if (empty($data['candidato_id']) || empty($data['institucion']) || empty($data['titulo_obtenido'])) {
            return ["error" => "Los campos candidato_id, institucion y titulo_obtenido son requeridos"];
        }

        $antecedentes = $this->readData();
        $data['id'] = uniqid();
        $antecedentes[] = $data;
        $this->writeData($antecedentes);
        return $data;
    }

    public function getByCandidato($candidato_id) {
        $antecedentes = $this->readData();
        return array_filter($antecedentes, fn($a) => $a['candidato_id'] == $candidato_id);
    }

    public function getAll() {
        return $this->readData();
    }
}