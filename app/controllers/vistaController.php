<?php

    class vistaController {
        private $modelo;

        public function __construct($modelo) {
            $this->modelo = $modelo;
        }

        public function mostrarVistas(){
            $cursos = $this->modelo->obtenerCursos();
            $docentes = $this->modelo->obtenerDocentes();
            require('./app/views/principal.php');
        }

    }

?>