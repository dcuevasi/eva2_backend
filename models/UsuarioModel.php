<?php

class UsuarioModel {
    private $dataPath = 'data/usuarios.json';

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

        if (empty($data['nombre']) || empty($data['apellido']) || empty($data['email']) || 
            empty($data['contraseña']) || empty($data['rol'])) {
            return ["error" => "Los campos nombre, apellido, email, contraseña y rol son requeridos"];
        }

        $usuarios = $this->readData();
        $data['id'] = uniqid();
        $data['fecha_registro'] = date('Y-m-d H:i:s');
        $data['estado'] = 'Activo';
        
        // Hash de la contraseña
        $data['contraseña'] = password_hash($data['contraseña'], PASSWORD_DEFAULT);
        
        $usuarios[] = $data;
        $this->writeData($usuarios);
        
        unset($data['contraseña']);
        return $data;
    }

    public function getAll() {
        $usuarios = $this->readData();
        foreach ($usuarios as &$usuario) {
            unset($usuario['contraseña']);
        }
        return $usuarios;
    }

    public function getById($id) {
        $usuarios = $this->readData();
        foreach ($usuarios as $usuario) {
            if ($usuario['id'] == $id) {
                unset($usuario['contraseña']);
                return $usuario;
            }
        }
        return null;
    }

    public function getByRol($rol) {
        $usuarios = $this->readData();
        $filtrados = [];
        foreach ($usuarios as $usuario) {
            if ($usuario['rol'] == $rol && $usuario['estado'] == 'Activo') {
                unset($usuario['contraseña']);
                $filtrados[] = $usuario;
            }
        }
        return $filtrados;
    }

    public function update($id, $data) {
        $usuarios = $this->readData();
        foreach ($usuarios as &$usuario) {
            if ($usuario['id'] == $id) {
                // Solo actualizar campos permitidos
                $allowed = ['nombre', 'apellido', 'fecha_nacimiento', 'telefono', 'direccion'];
                foreach ($allowed as $field) {
                    if (isset($data[$field])) {
                        $usuario[$field] = $data[$field];
                    }
                }
                $this->writeData($usuarios);
                return true;
            }
        }
        return false;
    }

    public function delete($id) {
        $usuarios = $this->readData();
        foreach ($usuarios as &$usuario) {
            if ($usuario['id'] == $id) {
                $usuario['estado'] = 'Inactivo';
                $this->writeData($usuarios);
                return true;
            }
        }
        return false;
    }
}