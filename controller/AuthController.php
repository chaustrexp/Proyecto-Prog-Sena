<?php
/**
 * Controlador de Autenticación
 */

require_once __DIR__ . '/BaseController.php';

/**
 * Controlador AuthController
 * Gestiona los procesos de autenticación, validación de credenciales,
 * gestión de sesiones y control de acceso al sistema.
 */
class AuthController extends BaseController {
    
    public function __construct() {
        // No llamamos al constructor padre para evitar el check_auth.php
        // Pero necesitamos inicializar las propiedades básicas
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->viewPath = 'auth';
    }

    /**
     * Mostrar formulario de login
     */
    public function index() {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect(BASE_PATH);
        }

        $error = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);

        // No usamos $this->render() porque incluye header/sidebar proteguidos
        $this->renderLogin(['error' => $error]);
    }

    /**
     * Procesar inicio de sesión
     */
    public function login() {
        if (!$this->isMethod('POST')) {
            $this->redirect(BASE_PATH . 'auth/index');
        }

        $email = $this->post('email');
        $password = $this->post('password');

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = "Por favor, complete todos los campos pertinentes.";
            $this->redirect(BASE_PATH . 'auth/index');
        }

        try {
            require_once __DIR__ . '/../config/conexion.php';
            $db = Database::getInstance()->getConnection();
            
            $usuario = null;
            $tabla_encontrada = '';
            
            // 1. Buscar en centro_formacion (Administrador)
            $stmt = $db->prepare("SELECT cent_id as id, cent_nombre as nombre, correo as email, password, estado FROM centro_formacion WHERE correo = ?");
            $stmt->execute([$email]);
            $resultado = $stmt->fetch();
            
            if ($resultado) {
                $usuario = $resultado;
                $usuario['rol'] = 'Administrador';
                $tabla_encontrada = 'centro_formacion';
                $id_columna = 'cent_id';
            } else {
                // 2. Buscar en coordinacion
                $stmt = $db->prepare("SELECT coord_id as id, coord_nombre as nombre, correo as email, password, estado FROM coordinacion WHERE correo = ?");
                $stmt->execute([$email]);
                $resultado = $stmt->fetch();
                
                if ($resultado) {
                    $usuario = $resultado;
                    $usuario['rol'] = 'Coordinador';
                    $tabla_encontrada = 'coordinacion';
                    $id_columna = 'coord_id';
                } else {
                    // 3. Buscar en instructor
                    $stmt = $db->prepare("SELECT inst_id as id, CONCAT(inst_nombres, ' ', inst_apellidos) as nombre, inst_correo as email, password, estado FROM instructor WHERE inst_correo = ?");
                    $stmt->execute([$email]);
                    $resultado = $stmt->fetch();
                    
                    if ($resultado) {
                        $usuario = $resultado;
                        $usuario['rol'] = 'Instructor';
                        $usuario['instructor_id'] = $resultado['id'];
                        $tabla_encontrada = 'instructor';
                        $id_columna = 'inst_id';
                    }
                }
            }
            
            // Validar estado y contraseña
            if ($usuario) {
                if ($usuario['estado'] !== 'Activo') {
                    $_SESSION['login_error'] = "El usuario se encuentra inactivo. Consulte con el administrador.";
                    $this->redirect(BASE_PATH . 'auth/index');
                }
                
                if (password_verify($password, $usuario['password'])) {
                    
                    // Iniciar variables de sesión
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['usuario_rol'] = $usuario['rol'];
                    
                    if ($usuario['rol'] === 'Instructor') {
                        $_SESSION['instructor_id'] = $usuario['id'];
                    }
                    
                    // Variables redundantes para compatibilidad con el resto del sistema
                    $_SESSION['id'] = $usuario['id'];
                    $_SESSION['nombre'] = $usuario['nombre'];
                    $_SESSION['rol'] = $usuario['rol'];
                    
                    // Actualizar último acceso en la tabla correspondiente
                    $stmtUpdate = $db->prepare("UPDATE {$tabla_encontrada} SET ultimo_acceso = NOW() WHERE {$id_columna} = ?");
                    $stmtUpdate->execute([$usuario['id']]);
                    
                    $this->redirect(BASE_PATH);
                } else {
                    $_SESSION['login_error'] = "Credenciales incorrectas.";
                    $this->redirect(BASE_PATH . 'auth/index');
                }
            } else {
                $_SESSION['login_error'] = "Credenciales incorrectas o usuario no existe.";
                $this->redirect(BASE_PATH . 'auth/index');
            }
        } catch (Exception $e) {
            $_SESSION['login_error'] = "Error del sistema: " . $e->getMessage();
            $this->redirect(BASE_PATH . 'auth/index');
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: ' . BASE_PATH . 'auth/index');
        exit;
    }

    /**
     * Renderizado especial para login (sin header/sidebar del sistema)
     */
    private function renderLogin($data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../views/auth/login.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            die("Vista de login no encontrada.");
        }
    }
}
