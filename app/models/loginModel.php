<?php
    class loginModel {
        private $db;

        public function __construct($db){
            $this->db = $db;
        }

        public function validarUsuario($nombre, $contrasena) {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE Nombre = :name");
            $stmt->bindParam(':name', $nombre);
            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($contrasena, $usuario['Contrasena'])) {
                return $usuario; 
            }

            return false; 
        }

    }

?>