<?php

    class adminController {
        private $modelo;

        public function __construct($modelo) {
            $this->modelo = $modelo;
        }

        public function mostrarVistasDocente($mensaje){
            $usuarios = $this->modelo->obtenerUsuarios();
            require './app/views/Admin/viewDocentes.php';
        }

        public function borrarDocente($id){
            if($this->modelo->modificarEncargado($id)){
                return $this->modelo->eliminarUsuarios($id);
            }

            return false;
        }

        public function agregarUsuarios($nombre, $contra, $correo, $rol){
            return $this->modelo->agregarUsuarios($nombre, $contra, $correo, $rol);
        }

        public function actualizarUsuarios($id, $nombre, $correo, $rol){
            return $this->modelo->actualizarUsuarios($id, $nombre, $correo, $rol);
        }

        public function agregarCursos($nombre, $descripcion, $encargado, $kit, $rutaDestino){
            if($this->modelo->validarKit($kit)){
                return false;
            }
            
            $idKit = $this->modelo->agregarKit($kit);

            if($idKit){
                return $this->modelo->agregarCursos($nombre, $descripcion, $encargado, $idKit, $rutaDestino);
            }

            return false;
        }
        
        public function actualizarCursos($idKit, $id, $nombre, $kit, $descripcion, $encargado){

            $this->modelo->actualizarKit($idKit, $kit);

            return $this->modelo->actualizarCursos($id, $nombre, $descripcion, $encargado);
        }

        public function borrarCurso($idKit, $id){
            if($this->modelo->eliminarCursos($id)){
                return $this->modelo->eliminarKit($idKit);
            }

            return false;
        }   
    }

?>