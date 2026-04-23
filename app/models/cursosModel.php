<?php
    class cursosModel {
        private $db;

        public function __construct($db) {
            $this->db = $db;
        }

        public function obtenerArchivosCurso($id) {
            $stmt = $this->db->prepare("SELECT * FROM archivos WHERE ID_Curso = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function obtenerInfoCurso($id) {
            $stmt = $this->db->prepare("
                SELECT
                    c.ID_Curso,
                    c.Nombre AS nombre_curso,
                    c.Descripcion,
                    c.ID_Kit,
                    c.Foto,
                    u.ID_Usuario,
                    u.Nombre AS nombre_usuario,
                    u.Correo
                FROM cursos c
                JOIN usuarios u ON c.ID_Usuario = u.ID_Usuario
                WHERE c.ID_Curso = :id
            ");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function obtenerMaterialesCurso($id) {
            $stmt = $this->db->prepare("
                SELECT
                    mat.ID_Materiales,
                    mat.Nombre AS nombre_material,
                    mat.Cantidad AS cantidad_material,
                    mat.ID_Activo_Fijo,
                    af.Numero AS numero_material
                FROM cursos c
                LEFT JOIN materiales mat ON c.ID_Kit = mat.ID_Kit
                LEFT JOIN activosfijos af ON mat.ID_Activo_Fijo = af.ID_Activos_Fijos
                WHERE c.ID_Curso = :id
            ");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function obtenerConsumiblesCurso($id) {
            $stmt = $this->db->prepare("
                SELECT
                    cons.ID_Consumibles,
                    cons.Nombre AS nombre_consumible,
                    cons.Cantidad AS cantidad_consumible,
                    cons.ID_Activo_Fijo,
                    af.Numero AS numero_consumible
                FROM cursos c
                LEFT JOIN consumibles cons ON c.ID_Kit = cons.ID_Kit
                LEFT JOIN activosfijos af ON cons.ID_Activo_Fijo = af.ID_Activos_Fijos
                WHERE c.ID_Curso = :id
            ");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function agregarPDF($rutaDestino, $idCurso) {
            $stmt = $this->db->prepare("INSERT INTO archivos (ID_Curso, Ruta) VALUES (:idCurso, :ruta)");
            $stmt->bindParam(':idCurso', $idCurso, PDO::PARAM_INT);
            $stmt->bindParam(':ruta',    $rutaDestino, PDO::PARAM_STR);
            return $stmt->execute();
        }

        public function agregarActivoFijo($actFijo) {
            $stmt = $this->db->prepare("INSERT INTO activosfijos (Numero) VALUES (:numero)");
            $stmt->bindParam(':numero', $actFijo);
            $stmt->execute();
            return $this->db->lastInsertId();
        }

        // ✅ FIX #14: nuevo método para obtener el ID de un activo fijo existente
        public function obtenerIdActivoFijo($actFijo) {
            $stmt = $this->db->prepare("SELECT ID_Activos_Fijos FROM activosfijos WHERE Numero = :numero");
            $stmt->bindParam(':numero', $actFijo);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ? $resultado['ID_Activos_Fijos'] : false;
        }

        public function agregarMaterial($idKit, $nombre, $actFijo, $cantidad) {
            $stmt = $this->db->prepare("INSERT INTO materiales (ID_Kit, ID_Activo_Fijo, Nombre, Cantidad) VALUES (:idKit, :idActivoFijo, :nombre, :cantidad)");
            $stmt->bindParam(':idKit',        $idKit,   PDO::PARAM_INT);
            $stmt->bindParam(':idActivoFijo', $actFijo);
            $stmt->bindParam(':nombre',       $nombre);
            $stmt->bindParam(':cantidad',     $cantidad);
            return $stmt->execute();
        }

        public function agregarConsumible($idKit, $nombre, $actFijo, $cantidad) {
            $stmt = $this->db->prepare("INSERT INTO consumibles (ID_Kit, ID_Activo_Fijo, Nombre, Cantidad) VALUES (:idKit, :idActivoFijo, :nombre, :cantidad)");
            $stmt->bindParam(':idKit',        $idKit,   PDO::PARAM_INT);
            $stmt->bindParam(':idActivoFijo', $actFijo);
            $stmt->bindParam(':nombre',       $nombre);
            $stmt->bindParam(':cantidad',     $cantidad);
            return $stmt->execute();
        }

        public function verificarActivoFijo($actFijo) {
            $stmt = $this->db->prepare("SELECT ID_Activos_Fijos FROM activosfijos WHERE Numero = :numero");
            $stmt->bindParam(':numero', $actFijo);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        }

        public function actualizarActivoFijo($idActivoFijo, $numeroNuevo) {
            $stmt = $this->db->prepare("UPDATE activosfijos SET Numero = ? WHERE ID_Activos_Fijos = ?");
            $stmt->execute([$numeroNuevo, $idActivoFijo]);
        }

        public function actualizarMaterial($id, $nombre, $cantidad) {
            $stmt = $this->db->prepare("UPDATE materiales SET Nombre = :nombre, Cantidad = :cantidad WHERE ID_Materiales = :id");
            $stmt->bindParam(':nombre',   $nombre);
            $stmt->bindParam(':cantidad', $cantidad);
            $stmt->bindParam(':id',       $id);
            $stmt->execute();
        }

        public function actualizarConsumibles($id, $nombre, $cantidad) {
            $stmt = $this->db->prepare("UPDATE consumibles SET Nombre = :nombre, Cantidad = :cantidad WHERE ID_Consumibles = :id");
            $stmt->bindParam(':nombre',   $nombre);
            $stmt->bindParam(':cantidad', $cantidad);
            $stmt->bindParam(':id',       $id);
            $stmt->execute();
        }

        public function borrarMaterial($id) {
            $stmt = $this->db->prepare("DELETE FROM materiales WHERE ID_Materiales = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }

        public function borrarConsumible($id) {
            $stmt = $this->db->prepare("DELETE FROM consumibles WHERE ID_Consumibles = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }

        public function obtenerRuta($idPDF) {
            $stmt = $this->db->prepare("SELECT Ruta FROM archivos WHERE ID_Archivo = :id");
            $stmt->bindParam(':id', $idPDF);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ? $resultado['Ruta'] : false;
        }

        public function eliminarPDF($idPDF) {
            $stmt = $this->db->prepare("DELETE FROM archivos WHERE ID_Archivo = :id");
            $stmt->bindParam(':id', $idPDF);
            return $stmt->execute();
        }
    }
?>