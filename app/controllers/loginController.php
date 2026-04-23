<?php

    class loginController {
        private $modelo;

        public function __construct($modelo) {
            $this->modelo = $modelo;
        }

        public function mostrarLogin($error = '') {
            require './app/views/login/loginView.php';
        }

        public function login($nombre, $contrasena) {
            $usuario = $this->modelo->validarUsuario($nombre, $contrasena);

            if ($usuario) {
                // ✅ FIX #2: session_start() ya fue llamado en index.php,
                // solo regeneramos el ID para prevenir session fixation
                session_regenerate_id(true);
                $_SESSION['ID_Usuario'] = $usuario['ID_Usuario'];
                $_SESSION['ID_Rol']     = $usuario['ID_Rol'];
                $_SESSION['Nombre']     = $usuario['Nombre'];
                return true;
            }

            return false;
        }
    }
?>