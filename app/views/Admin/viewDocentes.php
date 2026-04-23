<?php
    // session_start() ya fue llamado en index.php
    if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
        header("Location: index.php?action=vistas");
        exit();
    }

    if (isset($_SESSION['mensajeUsuarios'])) {
        $mensaje = $_SESSION['mensajeUsuarios'] ?? '';
        unset($_SESSION['mensajeUsuarios']);
    } elseif (isset($_SESSION['mensajeUsuariosAgregar'])) {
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
    <!-- ✅ FIX #17: viewport corregido -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/modal.css">
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/docentes.css">
    <link rel="stylesheet" href="public/css/alerta.css">
    <title>Usuarios</title>
</head>
<body>
    <div class="encabezado">
        <div class="titulo">
            <h1>INABVE COLEGIO ESPAÑOL PADRE ARRUPE</h1>
        </div>
    </div>

    <div class="subencabezado">
        <h1>USUARIOS</h1>
    </div>

    <div class="tabla">
        <table>
            <tr>
                <th>ID</th>
                <th>Rol</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($usuarios as $usuario): ?>
                <?php if ($usuario['ID_Usuario'] != 3): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['ID_Usuario']) ?></td>
                    <td><?= htmlspecialchars($usuario['Nombre_Rol']) ?></td>
                    <td><?= htmlspecialchars($usuario['Nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['Correo']) ?></td>
                    <td>
                        <img src="public/img/update.svg"
                            alt="Editar"
                            class="acciones abrirModalUsuariosActualizar"
                            data-id="<?= htmlspecialchars($usuario['ID_Usuario']) ?>"
                            data-rol="<?= htmlspecialchars($usuario['Nombre_Rol']) ?>"
                            data-nombre="<?= htmlspecialchars($usuario['Nombre']) ?>"
                            data-correo="<?= htmlspecialchars($usuario['Correo']) ?>">

                        <img src="public/img/delete.svg"
                            alt="Eliminar"
                            class="acciones abrirModalUsuariosEliminar"
                            data-id="<?= htmlspecialchars($usuario['ID_Usuario']) ?>">
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if (!empty(trim($mensaje))): ?>
        <div class="alerta"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="botones">
        <a href="index.php?action=vistas" class="boton"><button><strong>Atrás</strong></button></a>
        <button class="abrirModalUsuariosAgregar"><strong>Agregar</strong></button>
    </div>

    <!-- Modal agregar -->
    <section class="modalUsuariosAgregar modal">
        <div class="modal__container Agregarcontainer">
            <h2 class="modal__title">Agregar usuario</h2>
            <form class="form" action="index.php?action=agregarUsuario" method="POST" id="formAgregar">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="name">

                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password">

                <label for="email">Correo:</label>
                <input type="email" id="email" name="email">

                <label for="rol">Rol:</label>
                <select id="rol" name="rol">
                    <option value="3">Docente</option>
                    <option value="2">Logística</option>
                </select>

                <p id="mensajeError"></p>

                <div class="form-buttons">
                    <a href="#" class="modal__close modalUsuariosAgregar__close cancel">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <!-- Modal actualizar -->
    <section class="modalUsuariosActualizar modal">
        <div class="modal__container">
            <h2 class="modal__title">Actualizar usuario</h2>
            <form class="form" action="index.php?action=actualizarUsuario" method="POST" id="formActualizar">
                <input type="hidden" id="actualizarID" name="id">

                <label for="nombreActualizar">Nombre:</label>
                <input type="text" id="nombreActualizar" name="nameActualizar">

                <label for="emailActualizar">Correo:</label>
                <input type="email" id="emailActualizar" name="emailActualizar">

                <label for="rolActualizar">Rol:</label>
                <select id="rolActualizar" name="rolActualizar"></select>

                <p id="mensajeErrorActu"></p>

                <div class="form-buttons">
                    <a href="#" class="modal__close modalUsuariosActualizar__close cancel">Cancelar</a>
                    <input type="submit" value="Confirmar" class="modal__close confirm">
                </div>
            </form>
        </div>
    </section>

    <!-- Modal eliminar -->
    <section class="modalUsuariosEliminar modal">
        <div class="modal__container">
            <h3>¿Estás seguro de eliminar este usuario?</h3>
            <form action="index.php?action=borrarUsuario" id="formEliminar" method="POST">
                <input type="hidden" id="eliminarID" name="id">
                <div class="form-buttons">
                    <a href="#" class="modalUsuariosEliminar__close modal__close">Cancelar</a>
                    <input type="submit" value="Confirmar" class="confirmarBtn">
                </div>
            </form>
        </div>
    </section>

    <script src="public/js/usuariosJS.js"></script>
</body>
</html>