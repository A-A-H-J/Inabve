<?php

    class cursosController {
        private $modelo;

        public function __construct($modelo) {
            $this->modelo = $modelo;
        }

        public function mostrarCursos($id) {
            // ✅ FIX #7: eliminada la llamada incorrecta a obtenerArchivos()
            // que buscaba por ID_Archivo en lugar de ID_Curso.
            // Solo se usa obtenerArchivosCurso() que tiene la query correcta.
            $infoCurso   = $this->modelo->obtenerInfoCurso($id);
            
            // ✅ FIX #19: validar que el curso existe antes de mostrar
            if (!$infoCurso) {
                die("Error: Curso no encontrado o no tienes permiso para acceder.");
            }
            
            $materiales  = $this->modelo->obtenerMaterialesCurso($id) ?? [];
            $consumibles = $this->modelo->obtenerConsumiblesCurso($id) ?? [];
            $archivos    = $this->modelo->obtenerArchivosCurso($id);
            require './app/views/cursos.php';
        }

        public function agregarPDF($rutaDestino, $idCurso) {
            return $this->modelo->agregarPDF($rutaDestino, $idCurso);
        }

        public function agregarActivoFijo($activoFijo) {
            return $this->modelo->agregarActivoFijo($activoFijo);
        }

        // ✅ FIX #14: nuevo método para obtener el ID de un activo fijo existente
        public function obtenerIdActivoFijo($actFijo) {
            return $this->modelo->obtenerIdActivoFijo($actFijo);
        }

        public function agregarMaterial($idKit, $nombre, $actFijo, $cantidad) {
            return $this->modelo->agregarMaterial($idKit, $nombre, $actFijo, $cantidad);
        }

        public function agregarConsumibles($idKit, $nombre, $actFijo, $cantidad) {
            return $this->modelo->agregarConsumible($idKit, $nombre, $actFijo, $cantidad);
        }

        public function verificarActivoFijo($actFijo) {
            return $this->modelo->verificarActivoFijo($actFijo);
        }

        public function generarTablaRecursos($idCurso) {
            $materiales  = $this->modelo->obtenerMaterialesCurso($idCurso);
            $consumibles = $this->modelo->obtenerConsumiblesCurso($idCurso);

            ob_start();
            ?>
            <h4 class="section-title">Recursos del curso</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Act. fijo</th>
                        <?php if ($_SESSION['ID_Rol'] != 3): ?>
                            <th>Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materiales as $material): ?>
                        <tr>
                            <td><?= htmlspecialchars($material['ID_Materiales']) ?></td>
                            <td>Material</td>
                            <td><?= htmlspecialchars($material['nombre_material']) ?></td>
                            <td><?= htmlspecialchars($material['cantidad_material']) ?></td>
                            <td><?= htmlspecialchars($material['numero_material']) ?></td>
                            <?php if ($_SESSION['ID_Rol'] != 3): ?>
                                <td>
                                    <button class="action-button" title="Editar"
                                        data-tipo="Material"
                                        data-nombre="<?= htmlspecialchars($material['nombre_material']) ?>"
                                        data-cantidad="<?= htmlspecialchars($material['cantidad_material']) ?>"
                                        data-actfijo="<?= htmlspecialchars($material['numero_material']) ?>"
                                        data-idactivofijo="<?= htmlspecialchars($material['ID_Activo_Fijo']) ?>"
                                        data-id="<?= htmlspecialchars($material['ID_Materiales']) ?>">
                                        <img src="public/img/update.svg" alt="Editar">
                                    </button>
                                    <button class="action-button" title="Eliminar"
                                        data-id="<?= htmlspecialchars($material['ID_Materiales']) ?>"
                                        data-tipo="1">
                                        <img src="public/img/delete.svg" alt="Eliminar">
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>

                    <?php foreach ($consumibles as $consumible): ?>
                        <tr>
                            <td><?= htmlspecialchars($consumible['ID_Consumibles']) ?></td>
                            <td>Consumible</td>
                            <td><?= htmlspecialchars($consumible['nombre_consumible']) ?></td>
                            <td><?= htmlspecialchars($consumible['cantidad_consumible']) ?></td>
                            <td><?= htmlspecialchars($consumible['numero_consumible']) ?></td>
                            <?php if ($_SESSION['ID_Rol'] != 3): ?>
                                <td>
                                    <button class="action-button" title="Editar"
                                        data-tipo="Consumible"
                                        data-nombre="<?= htmlspecialchars($consumible['nombre_consumible']) ?>"
                                        data-cantidad="<?= htmlspecialchars($consumible['cantidad_consumible']) ?>"
                                        data-actfijo="<?= htmlspecialchars($consumible['numero_consumible']) ?>"
                                        data-idactivofijo="<?= htmlspecialchars($consumible['ID_Activo_Fijo']) ?>"
                                        data-id="<?= htmlspecialchars($consumible['ID_Consumibles']) ?>">
                                        <img src="public/img/update.svg" alt="Editar">
                                    </button>
                                    <button class="action-button" title="Eliminar"
                                        data-id="<?= htmlspecialchars($consumible['ID_Consumibles']) ?>"
                                        data-tipo="2">
                                        <img src="public/img/delete.svg" alt="Eliminar">
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php
            return ob_get_clean();
        }

        public function actualizarActivoFijo($idActivoFijo, $actFijo) {
            $this->modelo->actualizarActivoFijo($idActivoFijo, $actFijo);
        }

        public function actualizarMaterial($id, $nombre, $cantidad) {
            $this->modelo->actualizarMaterial($id, $nombre, $cantidad);
        }

        public function actualizarConsumibles($id, $nombre, $cantidad) {
            $this->modelo->actualizarConsumibles($id, $nombre, $cantidad);
        }

        public function borrarMaterial($id) {
            $this->modelo->borrarMaterial($id);
        }

        public function borrarConsumible($id) {
            $this->modelo->borrarConsumible($id);
        }

        public function eliminarPDF($idPDF) {
            $ruta = $this->modelo->obtenerRuta($idPDF);

            if (!$ruta) {
                return false;
            }

            $rutaFisica = $_SERVER['DOCUMENT_ROOT'] . $ruta;

            if (file_exists($rutaFisica) && unlink($rutaFisica)) {
                return $this->modelo->eliminarPDF($idPDF);
            }

            // Si el archivo físico no existe, igual eliminamos el registro de BD
            return $this->modelo->eliminarPDF($idPDF);
        }
    }
?>