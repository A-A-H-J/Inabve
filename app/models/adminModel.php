<?php
    class adminModel {
        private $db;

        public function __construct($db) {
            $this->db = $db;
        }

        public function obtenerUsuarios() {
            $stmt = $this->db->prepare("
                SELECT u.ID_Usuario, r.Rol AS Nombre_Rol, u.Nombre, u.Correo
                FROM usuarios u
                JOIN roles r ON u.ID_Rol = r.ID_Rol
                WHERE u.ID_Usuario != 1
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function modificarEncargado($id) {
            $stmt = $this->db->prepare("UPDATE cursos SET ID_Usuario = NULL WHERE ID_Usuario = ?");
            return $stmt->execute([$id]);
        }

        public function eliminarUsuarios($id) {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE ID_Usuario = :id");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }

        // ✅ FIX #11: validación de duplicado solo por nombre (no por nombre+contraseña)
        public function validarUsuarioPorNombre($nombre, $idExcluir = null) {
            $stmt = $this->db->prepare("SELECT ID_Usuario FROM usuarios WHERE Nombre = :name");
            $stmt->bindParam(':name', $nombre);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$usuario) {
                return false; // No existe, está libre
            }

            // Si se pasa un ID a excluir (para actualización), ignorar ese registro
            if ($idExcluir !== null && $usuario['ID_Usuario'] == $idExcluir) {
                return false;
            }

            return true; // Nombre ya en uso por otro usuario
        }

        public function agregarUsuarios($nombre, $contra, $correo, $rol) {
            // ✅ FIX #11: validar duplicado solo por nombre
            if ($this->validarUsuarioPorNombre($nombre)) {
                return false;
            }

            $contrasenaHash = password_hash($contra, PASSWORD_DEFAULT);

            $stmt = $this->db->prepare("INSERT INTO usuarios (Nombre, Contrasena, Correo, ID_Rol) VALUES (:nombre, :contrasena, :correo, :rol)");
            $stmt->bindParam(':nombre',     $nombre);
            $stmt->bindParam(':contrasena', $contrasenaHash);
            $stmt->bindParam(':correo',     $correo);
            $stmt->bindParam(':rol',        $rol);

            return $stmt->execute();
        }

        public function actualizarUsuarios($id, $nombre, $correo, $rol) {
            // ✅ FIX #11: excluir el propio usuario al validar nombre único
            if ($this->validarUsuarioPorNombre($nombre, $id)) {
                return false;
            }

            $stmt = $this->db->prepare("UPDATE usuarios SET Nombre = :nombre, Correo = :correo, ID_Rol = :rol WHERE ID_Usuario = :id");
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':rol',    $rol);
            $stmt->bindParam(':id',     $id);

            return $stmt->execute();
        }

        public function validarKit($kit) {
            $stmt = $this->db->prepare("SELECT ID_Kit FROM kit WHERE Nombre = :nombre");
            $stmt->bindParam(':nombre', $kit);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        }

        public function agregarKit($kit) {
            $stmt = $this->db->prepare("INSERT INTO kit (Nombre) VALUES (:nombre)");
            $stmt->bindParam(':nombre', $kit);

            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }

            return false;
        }

        public function agregarCursos($nombre, $descripcion, $encargado, $idKit, $rutaDestino) {
            $stmt = $this->db->prepare("INSERT INTO cursos (ID_Usuario, ID_Kit, Nombre, Descripcion, Foto) VALUES (:encargado, :kit, :nombre, :descripcion, :foto)");
            $stmt->bindParam(':encargado',   $encargado);
            $stmt->bindParam(':kit',         $idKit);
            $stmt->bindParam(':nombre',      $nombre);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':foto',        $rutaDestino);

            return $stmt->execute();
        }

        public function actualizarKit($idKit, $kit) {
            $stmt = $this->db->prepare("UPDATE kit SET Nombre = :nombre WHERE ID_Kit = :id");
            $stmt->bindParam(':nombre', $kit);
            $stmt->bindParam(':id',     $idKit);
            return $stmt->execute();
        }

        public function actualizarCursos($id, $nombre, $descripcion, $encargado) {
            $stmt = $this->db->prepare("UPDATE cursos SET ID_Usuario = :idUsuario, Nombre = :nombre, Descripcion = :descripcion WHERE ID_Curso = :id");
            $stmt->bindParam(':idUsuario',   $encargado);
            $stmt->bindParam(':nombre',      $nombre);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->bindParam(':id',          $id);
            return $stmt->execute();
        }

        public function eliminarKit($idKit) {
            $stmt = $this->db->prepare("DELETE FROM kit WHERE ID_Kit = :id");
            $stmt->bindParam(':id', $idKit);
            return $stmt->execute();
        }

        public function eliminarCursos($id) {
            $stmt = $this->db->prepare("DELETE FROM cursos WHERE ID_Curso = :id");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }
    }
?>