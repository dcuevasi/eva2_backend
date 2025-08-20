<?php

class PostulacionModel {
    private $dataPath = 'data/postulaciones.json';

    private function readData() {
        if (!file_exists($this->dataPath)) {
            if (!is_dir('data')) mkdir('data', 0777, true);
            file_put_contents($this->dataPath, json_encode([], JSON_PRETTY_PRINT));
        }
        return json_decode(file_get_contents($this->dataPath), true) ?? [];
    }

    private function writeData($data) {
        if (!is_dir('data')) {
            mkdir('data', 0777, true);
        }
        
        $result = file_put_contents($this->dataPath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        if ($result === false) {
            error_log("ERROR: No se pudo escribir en " . $this->dataPath);
            return false;
        }
        error_log("SUCCESS: Datos guardados en " . $this->dataPath . " - Bytes: " . $result);
        return true;
    }

    public function create($data) {
        if (empty($data['candidato_id']) || empty($data['oferta_laboral_id'])) {
            return ["error" => "Los campos candidato_id y oferta_laboral_id son requeridos"];
        }

        $postulaciones = $this->readData();
        $data['id'] = uniqid();
        $data['estado_postulacion'] = 'Postulando';
        $data['fecha_postulacion'] = date('Y-m-d H:i:s');
        $data['fecha_actualizacion'] = date('Y-m-d H:i:s');
        
        $postulaciones[] = $data;
        
        // Verificar que se guarde correctamente
        if ($this->writeData($postulaciones)) {
            return $data;
        } else {
            return ["error" => "No se pudo guardar la postulación"];
        }
    }

    public function getAll() {
        return $this->readData();
    }

    public function getByOferta($oferta_id) {
        $postulaciones = $this->readData();
        return array_filter($postulaciones, fn($p) => $p['oferta_laboral_id'] == $oferta_id);
    }

    public function getByCandidato($candidato_id) {
        $postulaciones = $this->readData();
        return array_filter($postulaciones, fn($p) => $p['candidato_id'] == $candidato_id);
    }

    public function updateEstado($id, $estado_postulacion, $comentario = '') {
        $postulaciones = $this->readData();
        foreach ($postulaciones as &$postulacion) {
            if ($postulacion['id'] == $id) {
                $postulacion['estado_postulacion'] = $estado_postulacion;
                $postulacion['comentario'] = $comentario;
                $postulacion['fecha_actualizacion'] = date('Y-m-d H:i:s');
                return $this->writeData($postulaciones);
            }
        }
        return false;
    }

    public function getById($id) {
        foreach ($this->readData() as $postulacion) {
            if ($postulacion['id'] == $id) return $postulacion;
        }
        return null;
    }
}