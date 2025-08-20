<?php

class OfertaLaboralModel {
    private $dataPath = 'data/ofertas_laborales.json';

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
        
        if (empty($data['titulo']) || empty($data['reclutador_id'])) {
            return ["error" => "Los campos titulo y reclutador_id son requeridos"];
        }

        $ofertas = $this->readData();
        $data['id'] = uniqid();
        $data['fecha_publicacion'] = date('Y-m-d');
        $data['estado'] = 'Vigente';
        $data['tipo_contrato'] = $data['tipo_contrato'] ?? 'Indefinido';
        
        $ofertas[] = $data;
        $this->writeData($ofertas);
        return $data;
    }

    public function getAll() {
        return $this->readData();
    }

    public function getActivas() {
        $ofertas = $this->readData();
        return array_filter($ofertas, fn($o) => $o['estado'] == 'Vigente');
    }

    public function getById($id) {
        foreach ($this->readData() as $oferta) {
            if ($oferta['id'] == $id) return $oferta;
        }
        return null;
    }

    public function update($id, $data) {
        $ofertas = $this->readData();
        foreach ($ofertas as &$oferta) {
            if ($oferta['id'] == $id) {
                // Campos permitidos para actualizar
                $allowed = ['titulo', 'descripcion', 'ubicacion', 'salario', 'tipo_contrato', 'fecha_cierre'];
                foreach ($allowed as $field) {
                    if (isset($data[$field])) {
                        $oferta[$field] = $data[$field];
                    }
                }
                $this->writeData($ofertas);
                return true;
            }
        }
        return false;
    }

    public function deactivate($id) {
        $ofertas = $this->readData();
        foreach ($ofertas as &$oferta) {
            if ($oferta['id'] == $id) {
                $oferta['estado'] = 'Baja';
                $this->writeData($ofertas);
                return true;
            }
        }
        return false;
    }
}