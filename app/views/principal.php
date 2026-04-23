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
?>
<!DOCTYPE html>
<!-- ✅ FIX #18: lang="es" -->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/modal.css">
    <link rel="stylesheet" href="public/css/principal.css">
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/alerta.css">
    <title>Página principal</title>
</head>
<body>
    <div class="encabezado">
        <div class="titulo">
            <h1>INABVE COLEGIO ESPAÑOL PADRE ARRUPE</h1>
        </div>

        <div class="opciones">
            <?php
                if ($_SESSION['ID_Rol'] == 1) {
                    require "Admin/botonesPrincipal.php";
                }
            ?>
            <a href="index.php?action=logout" class="opciones" id="alogout">
                <img src="public/img/logout.svg" alt="Cerrar sesión">
            </a>
        </div>
    </div>

    <div class="subencabezado">
        <h1>CURSOS</h1>
    </div>

    <?php if (!empty(trim($mensaje))): ?>
        <div class="alerta"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="contenido">
        <div class="Buscador">
            <p id="texto-buscador">Buscador</p>
            <input type="text" id="busqueda" autocomplete="off">

            <div id="sugerencias">
                <?php foreach ($cursos as $curso): ?>
                    <?php if ($_SESSION['ID_Rol'] != 3 || $_SESSION['ID_Usuario'] == $curso['ID_Usuario']): ?>
                        <div class="cursos">
                            <div class="informacion">
                                <a href="index.php?action=mostrarCurso&id=<?= $curso['ID_Curso'] ?>" class="tituloCurso">
                                    <h2><?= htmlspecialchars($curso['Nombre']) ?></h2>
                                </a>
                                <p><?= htmlspecialchars($curso['Descripcion']) ?></p>
                            </div>

                            <?php if ($_SESSION['ID_Rol'] == 1): ?>
                            <div class="opcionesCursos">
                                <img src="public/img/update.svg" alt="Editar"
                                    class="abrirModalCursosActualizar"
                                    data-id="<?= htmlspecialchars($curso['ID_Curso']) ?>"
                                    data-nombre="<?= htmlspecialchars($curso['Nombre']) ?>"
                                    data-kit="<?= htmlspecialchars($curso['nombre_kit']) ?>"
                                    data-descripcion="<?= htmlspecialchars($curso['Descripcion']) ?>"
                                    data-id-encargado="<?= htmlspecialchars($curso['ID_Usuario']) ?>"
                                    data-idkit="<?= htmlspecialchars($curso['ID_Kit']) ?>">

                                <img src="public/img/delete.svg" alt="Eliminar"
                                    class="abrirModalCursosEliminar"
                                    data-id="<?= htmlspecialchars($curso['ID_Curso']) ?>"
                                    data-idkit="<?= htmlspecialchars($curso['ID_Kit']) ?>">
                            </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <footer class="espacio-final"></footer>

    <!-- Modal agregar curso -->
    <section class="modalModulos modal">
        <div class="modal__container">
            <h2 class="modal__title">Agregar curso</h2>
            <form action="index.php?action=agregarCurso" class="form" method="POST" id="formAgregarCurso" enctype="multipart/form-data">
                <label>Nombre</label>
                <input type="text" name="name" id="nombreAgregarCurso">

                <label>Nombre del kit</label>
                <input type="text" name="kit" id="kitAgregarCurso">

                <label>Descripción</label>
                <textarea id="descripcionAgregarCurso" name="descripcion" rows="4" cols="50" placeholder="Escribe aquí una descripción..."></textarea>

                <label>Encargado</label>
                <select name="encargado">
                    <?php foreach ($docentes as $docente): ?>
                        <option value="<?= htmlspecialchars($docente['ID_Usuario']) ?>">
                            <?= htmlspecialchars($docente['Nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Imagen</label>
                <input type="file" id="agregarImgCurso" name="archivoImagenGuardar" accept="image/jpeg,image/png,image/gif">

                <p class="mensajeErrorAgregar" id="mensajeErrorAgregar"></p>

                <div class="form-buttons">
                    <a href="#" class="modal__close modalModulos__close">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <!-- Modal actualizar curso -->
    <section class="modalModulos modalCursosActualizar modal">
        <div class="modal__container">
            <h2 class="modal__title">Actualizar curso</h2>
            <form action="index.php?action=actualizarCurso" id="formActualizarCurso" class="form formActualizar" method="POST">
                <input type="hidden" id="actualizarID"    name="actualizarId">
                <input type="hidden" id="actualizarIDKit" name="actualizarIdKit">

                <label>Nombre</label>
                <input type="text" id="actualizarNombre" name="nameActualizar">

                <label>Nombre del kit</label>
                <input type="text" id="actualizarKit" name="kitActualizar">

                <label>Descripción</label>
                <textarea id="actualizarDescripcion" name="descripcionActualizar" rows="4" cols="50" placeholder="Escribe aquí una descripción..."></textarea>

                <label>Encargado</label>
                <select name="encargadoActualizar" id="encargadoActualizar">
                    <?php foreach ($docentes as $docente): ?>
                        <option value="<?= htmlspecialchars($docente['ID_Usuario']) ?>">
                            <?= htmlspecialchars($docente['Nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="mensajeErrorAgregar" id="mensajeErrorActualizar"></p>

                <div class="form-buttons">
                    <a href="#" class="modal__close modalCurosActualizar__close">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <!-- Modal eliminar curso -->
    <section class="modalCursosEliminar modal">
        <div class="modal__container">
            <h3>¿Estás seguro de eliminar este curso?</h3>
            <form action="index.php?action=borrarCurso" id="formEliminar" method="POST">
                <input type="hidden" id="eliminarID"    name="id">
                <input type="hidden" id="eliminarIDKit" name="idKit">

                <div class="form-buttons">
                    <a href="#" class="modalCurosEliminar__close modal__close">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <script src="public/js/vistaJS.js"></script>
</body>
</html>