<?php
    session_start();
    require_once "app/config/dataBase.php";
    require_once "app/models/loginModel.php";
    require_once "app/models/vistaModel.php";
    require_once "app/models/adminModel.php";
    require_once "app/models/cursosModel.php";
    require_once "app/controllers/loginController.php";
    require_once "app/controllers/vistaController.php";
    require_once "app/controllers/adminController.php";
    require_once "app/controllers/cursosController.php";

    try {
        // Datos de conexión del servidor remoto
        $host = 'sql105.infinityfree.com';
        $user = 'if0_41724219';
        $pass = 'pCXYVRQcFtS';
        $name = 'if0_41724219_inabev';

        $db = new PDO(
            "mysql:host=$host;dbname=$name;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    } catch (PDOException $e) {
        die("FALLO TÉCNICO DE CONEXIÓN: " . $e->getMessage());
    }

    $loginModel     = new loginModel($db);
    $vistaModel     = new vistaModel($db);
    $adminModel     = new adminModel($db);
    $cursosModel    = new cursosModel($db);
    $loginController  = new loginController($loginModel);
    $vistaController  = new vistaController($vistaModel);
    $adminController  = new adminController($adminModel);
    $cursosController = new cursosController($cursosModel);

    $accion = $_GET['action'] ?? 'index';

    switch ($accion) {

        case 'index':
            $loginController->mostrarLogin('');
            break;

        case 'login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nombre = htmlspecialchars($_POST['name']);
                $contra = htmlspecialchars($_POST['password']);

                if ($loginController->login($nombre, $contra)) {
                    header("Location: index.php?action=vistas");
                    exit();
                } else {
                    $loginController->mostrarLogin("Usuario o contraseña incorrectos");
                }
            }
            break;

        case 'vistas':
            $vistaController->mostrarVistas();
            break;

        case 'docentes':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            $adminController->mostrarVistasDocente('');
            break;

        case 'borrarUsuario':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id = $_POST['id'] ?? null;

                if (!$id) {
                    $_SESSION['mensajeUsuarios'] = "ID inválido";
                    header("Location: index.php?action=docentes");
                    exit();
                }

                if ($adminController->borrarDocente($id)) {
                    $_SESSION['mensajeUsuarios'] = "Usuario eliminado correctamente";
                } else {
                    $_SESSION['mensajeUsuarios'] = "No se puede eliminar: tiene cursos asignados.";
                }
                header("Location: index.php?action=docentes");
                exit();
            }
            break;

        case 'agregarUsuario':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nombre = htmlspecialchars($_POST['name']);
                $contra = htmlspecialchars($_POST['password']);
                $correo = htmlspecialchars($_POST['email']);
                $rol    = htmlspecialchars($_POST['rol']);

                if ($adminController->agregarUsuarios($nombre, $contra, $correo, $rol)) {
                    $_SESSION['mensajeUsuariosAgregar'] = "Usuario agregado correctamente";
                } else {
                    $_SESSION['mensajeUsuariosAgregar'] = "Error al registrar el usuario (puede que el nombre ya exista)";
                }
                header("Location: index.php?action=docentes");
                exit();
            }
            break;

        case 'actualizarUsuario':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id     = htmlspecialchars($_POST['id']);
                $nombre = htmlspecialchars($_POST['nameActualizar']);
                $correo = htmlspecialchars($_POST['emailActualizar']);
                $rol    = htmlspecialchars($_POST['rolActualizar']);

                if ($adminController->actualizarUsuarios($id, $nombre, $correo, $rol)) {
                    $_SESSION['mensajeUsuariosAgregar'] = "Usuario actualizado correctamente";
                } else {
                    $_SESSION['mensajeUsuariosAgregar'] = "Error al actualizar (el nombre puede estar en uso)";
                }
                header("Location: index.php?action=docentes");
                exit();
            }
            break;

        case 'agregarCurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nombre      = htmlspecialchars($_POST['name']);
                $kit         = htmlspecialchars($_POST['kit']);
                $descripcion = htmlspecialchars($_POST['descripcion']);
                $encargado   = htmlspecialchars($_POST['encargado']);

                if (!isset($_FILES['archivoImagenGuardar']) || $_FILES['archivoImagenGuardar']['error'] !== UPLOAD_ERR_OK) {
                    $_SESSION['mensajeUsuariosAgregar'] = "Debes seleccionar una imagen para el curso.";
                    header("Location: index.php?action=vistas");
                    exit();
                }

                $nombreOriginal = $_FILES['archivoImagenGuardar']['name'];
                $temporal       = $_FILES['archivoImagenGuardar']['tmp_name'];
                $mime           = mime_content_type($temporal);
                $extensionesPermitidas = ['image/jpeg', 'image/png', 'image/gif'];

                if (!in_array($mime, $extensionesPermitidas)) {
                    $_SESSION['mensajeUsuariosAgregar'] = "El archivo no es una imagen válida (jpg, png, gif).";
                    header("Location: index.php?action=vistas");
                    exit();
                }

                $carpetaDestino = __DIR__ . '/public/img/cursosImg/';
                if (!is_dir($carpetaDestino)) {
                    mkdir($carpetaDestino, 0755, true);
                }

                $nombreFinal  = uniqid('curso_') . '_' . basename($nombreOriginal);
                $rutaDestino  = $carpetaDestino . $nombreFinal;
                $rutaWeb      = 'public/img/cursosImg/' . $nombreFinal;

                if (move_uploaded_file($temporal, $rutaDestino)) {
                    if ($adminController->agregarCursos($nombre, $descripcion, $encargado, $kit, $rutaWeb)) {
                        $_SESSION['mensajeUsuariosAgregar'] = "";
                    } else {
                        $_SESSION['mensajeUsuariosAgregar'] = "Error al registrar el curso (el nombre del kit puede estar en uso).";
                    }
                } else {
                    $_SESSION['mensajeUsuariosAgregar'] = "Error al mover el archivo de imagen.";
                }

                header("Location: index.php?action=vistas");
                exit();
            }
            break;

        case 'actualizarCurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $idKit       = htmlspecialchars($_POST['actualizarIdKit']);
                $id          = htmlspecialchars($_POST['actualizarId']);
                $nombre      = htmlspecialchars($_POST['nameActualizar']);
                $kit         = htmlspecialchars($_POST['kitActualizar']);
                $descripcion = htmlspecialchars($_POST['descripcionActualizar']);
                $encargado   = htmlspecialchars($_POST['encargadoActualizar']);

                if ($adminController->actualizarCursos($idKit, $id, $nombre, $kit, $descripcion, $encargado)) {
                    $_SESSION['mensajeUsuariosAgregar'] = "";
                } else {
                    $_SESSION['mensajeUsuariosAgregar'] = "Error al actualizar el curso.";
                }
                header("Location: index.php?action=vistas");
                exit();
            }
            break;

        case 'borrarCurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] != 1) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id    = $_POST['id'];
                $idKit = $_POST['idKit'];

                if ($adminController->borrarCurso($idKit, $id)) {
                    $_SESSION['mensajeUsuariosAgregar'] = "Curso eliminado correctamente";
                } else {
                    $_SESSION['mensajeUsuariosAgregar'] = "No se pudo eliminar el curso.";
                }
                header("Location: index.php?action=vistas");
                exit();
            }
            break;

        case 'subirPDF':
            if (!isset($_SESSION['ID_Usuario'])) {
                header("Location: index.php?action=index");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!isset($_FILES['archivoPDF']) || $_FILES['archivoPDF']['error'] !== UPLOAD_ERR_OK) {
                    $idCurso = $_GET['id'] ?? 0;
                    header("Location: index.php?action=mostrarCurso&id=$idCurso");
                    exit();
                }

                $nombreOriginal = $_FILES['archivoPDF']['name'];
                $temporal       = $_FILES['archivoPDF']['tmp_name'];
                $carpetaDestino = __DIR__ . '/public/pdf/';
                $nombreArchivo  = basename($nombreOriginal);
                $rutaFisica     = $carpetaDestino . $nombreArchivo;
                $rutaWeb        = 'public/pdf/' . $nombreArchivo;
                $idCurso        = $_GET['id'] ?? 0;

                if (!is_dir($carpetaDestino)) {
                    mkdir($carpetaDestino, 0755, true);
                }

                if (move_uploaded_file($temporal, $rutaFisica)) {
                    $cursosController->agregarPDF($rutaWeb, $idCurso);
                }

                header("Location: index.php?action=mostrarCurso&id=$idCurso");
                exit();
            }
            break;

        case 'eliminarPDF':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] == 3) {
                header("Location: index.php?action=vistas");
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                $idPDF   = $_GET['id']      ?? null;
                $idCurso = $_GET['idCurso'] ?? 0;

                if ($idPDF && $cursosController->eliminarPDF($idPDF)) {
                    header("Location: index.php?action=mostrarCurso&id=$idCurso");
                } else {
                    header("Location: index.php?action=mostrarCurso&id=$idCurso");
                }
                exit();
            }
            break;

        case 'agregarRecurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] == 3) {
                echo "Sin permisos"; exit;
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $idKit   = htmlspecialchars($_POST['idKit']);
                $nombre  = htmlspecialchars($_POST['nameAgregar']);
                $actFijo = htmlspecialchars($_POST['actAgregar']);
                $tipo    = htmlspecialchars($_POST['tipoAgregar']);
                $cantidad = htmlspecialchars($_POST['cantidadAgregar']);

                if (!$cursosController->verificarActivoFijo($actFijo)) {
                    $nuevoActivoFijo = $cursosController->agregarActivoFijo($actFijo);
                } else {
                    $nuevoActivoFijo = $cursosController->obtenerIdActivoFijo($actFijo);
                }

                if ($nuevoActivoFijo) {
                    if ($tipo == 1) {
                        $cursosController->agregarMaterial($idKit, $nombre, $nuevoActivoFijo, $cantidad);
                    } else {
                        $cursosController->agregarConsumibles($idKit, $nombre, $nuevoActivoFijo, $cantidad);
                    }
                }

                echo "Recurso agregado correctamente";
                exit;
            }
            break;

        case 'actualizarRecurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] == 3) {
                echo "Sin permisos"; exit;
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id           = htmlspecialchars($_POST['idRecurso']);
                $idKit        = htmlspecialchars($_POST['idKIT']);
                $idActivoFijo = htmlspecialchars($_POST['idActivoFijo']);
                $nombre       = htmlspecialchars($_POST['nameActualizar']);
                $actFijo      = htmlspecialchars($_POST['actActualizar']);
                $tipo         = htmlspecialchars($_POST['tipoActualizar']);
                $tipoDefecto  = htmlspecialchars($_POST['tipoDefecto']);
                $cantidad     = htmlspecialchars($_POST['cantidadActualizar']);

                $cursosController->actualizarActivoFijo($idActivoFijo, $actFijo);

                if ($tipo == $tipoDefecto) {
                    if ($tipo == 1) {
                        $cursosController->actualizarMaterial($id, $nombre, $cantidad);
                    } else {
                        $cursosController->actualizarConsumibles($id, $nombre, $cantidad);
                    }
                } else {
                    if ($tipo == "2") {
                        $cursosController->agregarConsumibles($idKit, $nombre, $idActivoFijo, $cantidad);
                        $cursosController->borrarMaterial($id);
                    } else {
                        $cursosController->agregarMaterial($idKit, $nombre, $idActivoFijo, $cantidad);
                        $cursosController->borrarConsumible($id);
                    }
                }

                echo "Recurso actualizado correctamente";
                exit;
            }
            break;

        case 'obtenerTablaRecursos':
            if (!isset($_SESSION['ID_Usuario'])) {
                echo "Sin permisos"; exit;
            }
            $idCurso  = $_GET['id'];
            $tablaHTML = $cursosController->generarTablaRecursos($idCurso);
            echo $tablaHTML;
            exit;

        case 'eliminarRecurso':
            if (!isset($_SESSION['ID_Usuario']) || $_SESSION['ID_Rol'] == 3) {
                echo "Sin permisos"; exit;
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $id   = htmlspecialchars($_POST['IDRecurso']);
                $tipo = htmlspecialchars($_POST['tipo']);

                if ($tipo == "1") {
                    $cursosController->borrarMaterial($id);
                } else {
                    $cursosController->borrarConsumible($id);
                }

                echo "Recurso eliminado correctamente";
                exit;
            }
            break;

        case 'mostrarCurso':
            if (!isset($_SESSION['ID_Usuario'])) {
                header("Location: index.php?action=index");
                exit();
            }
            $idCurso = $_GET['id'] ?? 0;
            $cursosController->mostrarCursos($idCurso);
            exit();

        case 'logout':
            $_SESSION = [];
            session_destroy();
            header("Location: index.php?action=index");
            exit();

        default:
            if (isset($_SESSION['ID_Usuario'])) {
                header("Location: index.php?action=vistas");
            } else {
                header("Location: index.php?action=index");
            }
            exit();
    }
?>