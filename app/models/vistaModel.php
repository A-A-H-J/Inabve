<?php
    class vistaModel {
        private $db;

        public function __construct($db){
            $this->db = $db;
        }

        public function obtenerCursos() {
            $sql = "SELECT 
                        cursos.*, 
                        usuarios.Nombre AS nombre_usuario, 
                        kit.Nombre AS nombre_kit
                    FROM cursos
                    LEFT JOIN usuarios ON cursos.ID_Usuario = usuarios.ID_Usuario
                    LEFT JOIN kit ON cursos.ID_Kit = kit.ID_Kit";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $cursos;
        }

        public function obtenerDocentes(){
            $id = 3;
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE ID_Rol = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $docentes;
        }
        
    }
?>