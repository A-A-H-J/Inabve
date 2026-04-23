<?php
    // session_start() ya fue llamado en index.php
    if (!isset($_SESSION['ID_Usuario'])) {
        header("Location: index.php?action=index");
        exit();
    }

    if (isset($_SESSION['mensajeUsuariosAgregar'])) {
        $mensaje = $_SESSION['mensajeUsuariosAgregar'] ?? '';
        unset($_SESSION['mensajeUsuariosAgregar']);
    } else {
        $mensaje = '';
    }

    // ✅ FIX #3: usar $infoCurso['ID_Curso'] en lugar de la variable $id que no existe en la vista
    $idCurso = $infoCurso['ID_Curso'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($infoCurso['nombre_curso'] ?? 'Curso') ?></title>
    <link rel="stylesheet" href="public/css/modal.css">
    <link rel="stylesheet" href="public/css/cursos.css">
</head>
<body>
    <main>
        <div id="profile-section">
            <h2><?= htmlspecialchars($infoCurso['nombre_curso']) ?></h2>
            <img id="profile-picture" src="<?= htmlspecialchars($infoCurso['Foto']) ?>" alt="Imagen del curso">
            <p class="small-description"><?= htmlspecialchars($infoCurso['Descripcion']) ?></p>
        </div>

        <div class="info-section">
            <h3 class="section-title">Información del profesor</h3>
            <p><strong>Profesor: </strong><?= htmlspecialchars($infoCurso['nombre_usuario']) ?></p>
            <p><strong>Correo: </strong><?= htmlspecialchars($infoCurso['Correo']) ?></p>
        </div>

        <div id="pdf-section">
            <div class="dropdown-placeholder">
                <p>Documentos PDF</p>
                <img src="public/img/keyboard_arrow_down.svg" alt="Ver PDFs" id="flechaPDF">
            </div>
            <?php foreach ($archivos as $archivo): ?>
                <p class="pdfs-oculto pdf-item">
                    <a href="<?= htmlspecialchars($archivo['Ruta']) ?>" class="pdf" download>
                        Descargar <?= htmlspecialchars(basename($archivo['Ruta'])) ?>
                    </a>
                    <?php if ($_SESSION['ID_Rol'] != 2): ?>
                    <a href="index.php?action=eliminarPDF&id=<?= $archivo['ID_Archivo'] ?>&idCurso=<?= $archivo['ID_Curso'] ?>" class="cerrar-pdf" title="Eliminar PDF">
                        <img src="public/img/close_small.svg" alt="Eliminar">
                    </a>
                    <?php endif; ?>
                </p>
            <?php endforeach; ?>
        </div>

        <div class="pdf-button-container">
            <?php if ($_SESSION['ID_Rol'] != 2): ?>
                <button class="add-buttonPDF" id="agregarPDF">Agregar PDF</button>
            <?php endif; ?>
        </div>

        <?php if (!empty($materiales) || !empty($consumibles)): ?>
        <div class="info-section" id="info-section">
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
        </div>
        <?php else: ?>
        <!-- ✅ Contenedor siempre presente para que el JS pueda actualizar la tabla por AJAX -->
        <div class="info-section" id="info-section"></div>
        <?php endif; ?>

        <div id="bottom-buttons">
            <a href="index.php?action=vistas" class="back-button">Atrás</a>
            <?php if ($_SESSION['ID_Rol'] != 3): ?>
                <button class="add-resource-button" id="agregarRecurso" data-kit="<?= htmlspecialchars($infoCurso['ID_Kit']) ?>">
                    Agregar recurso
                </button>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal subir PDF -->
    <section class="modalSubidaPDF modal">
        <div class="modal__container modal__containerDPF">
            <div class="tituloPDF">
                <h3>Agregar PDF para el curso</h3>
            </div>
            <!-- ✅ FIX #3: usar $idCurso en lugar de $id -->
            <form action="index.php?action=subirPDF&id=<?= $idCurso ?>" id="formAgregarPDF" method="POST" enctype="multipart/form-data">
                <div class="subirPDF">
                    <img src="public/img/logoPDF.png" alt="PDF" class="imgPDF">
                    <label for="archivoPDF" class="boton-subir">Seleccionar PDF</label>
                    <input type="file" id="archivoPDF" name="archivoPDF" accept="application/pdf">
                </div>

                <div class="form-buttons">
                    <a href="#" class="modalSubidaPDF__close modal__close">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <!-- Modal agregar recurso -->
    <section class="modalRecursosAgregar modal">
        <div class="modal__container modal__containerDPF">
            <div class="tituloPDF">
                <h3>Agregar recurso</h3>
            </div>
            <form class="form" action="index.php?action=agregarRecurso&id=<?= $idCurso ?>" method="POST" id="formAgregar" data-idcurso="<?= $idCurso ?>">
                <input type="hidden" id="IDCurso" name="idKit" value="<?= htmlspecialchars($infoCurso['ID_Kit']) ?>">

                <label for="nombreAgregar">Nombre:</label>
                <input type="text" id="nombreAgregar" name="nameAgregar" class="inputRecurso">

                <label for="actAgregar">Act. fijo:</label>
                <input type="number" id="actAgregar" name="actAgregar" class="inputRecurso">

                <label for="cantidadAgregar">Cantidad:</label>
                <input type="number" name="cantidadAgregar" id="cantidadAgregar" class="inputRecurso">

                <label for="tipoAgregar">Tipo:</label>
                <select id="tipoAgregar" name="tipoAgregar" class="inputRecurso">
                    <option value="1">Material</option>
                    <option value="2">Consumible</option>
                </select>

                <p id="mensajeErrorAgregar" class="mensajeErrorActu"></p>

                <a href="#" class="modal__close modalSubirRecurso__close cancel">Cancelar</a>
                <input type="submit" value="Confirmar" class="modal__close confirm">
            </form>
        </div>
    </section>

    <!-- Modal actualizar recurso -->
    <section class="modalRecursosActualizar modal">
        <div class="modal__container modal__containerDPF">
            <div class="tituloPDF">
                <h3>Actualizar recurso</h3>
            </div>
            <form class="form" action="index.php?action=actualizarRecurso&id=<?= $idCurso ?>" method="POST" id="formActualizar">
                <input type="hidden" id="IDKit"        name="idKIT"        value="<?= htmlspecialchars($infoCurso['ID_Kit']) ?>">
                <!-- ✅ FIX #5 y #6: nombres de campos corregidos -->
                <input type="hidden" id="IDActivoFijo" name="idActivoFijo" value="">
                <input type="hidden" id="IDRecurso"    name="idRecurso"    value="">
                <input type="hidden" id="tipoDefecto"  name="tipoDefecto"  value="">

                <label for="nombreActualizar">Nombre:</label>
                <input type="text" id="nombreActualizar" name="nameActualizar" class="inputRecurso">

                <label for="actActualizar">Act. fijo:</label>
                <input type="number" id="actActualizar" name="actActualizar" class="inputRecurso">

                <label for="cantidadActualizar">Cantidad:</label>
                <input type="number" name="cantidadActualizar" id="cantidadActualizar" class="inputRecurso">

                <label for="tipoActualizar">Tipo:</label>
                <select id="tipoActualizar" name="tipoActualizar" class="inputRecurso"></select>

                <p id="mensajeErrorActualizar" class="mensajeErrorActu"></p>

                <a href="#" class="modal__close modalActualizarRecurso__close cancel">Cancelar</a>
                <input type="submit" value="Confirmar" class="modal__close confirm">
            </form>
        </div>
    </section>

    <!-- Modal eliminar recurso -->
    <section class="modalRecursosEliminar modal">
        <div class="modal__container modal__containerDPF">
            <div class="tituloPDF">
                <h3>¿Estás seguro de eliminar este recurso?</h3>
            </div>
            <form class="form" action="index.php?action=eliminarRecurso" method="POST" id="formEliminar">
                <input type="hidden" id="IDRecursoEliminar"  name="IDRecurso">
                <input type="hidden" id="tipoRecursoElimiar" name="tipo" value="">

                <a href="#" class="modal__close modalEliminarRecurso__close cancel">Cancelar</a>
                <input type="submit" value="Confirmar" class="modal__close confirm">
            </form>
        </div>
    </section>

    <script src="public/js/cursos.js"></script>
</body>
</html>