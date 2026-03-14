<?php
/**
 * ============================================================
 * InstructorController.php
 * ============================================================
 * Controlador para la gestión CRUD de Instructores del sistema.
 * Solo accesible por los roles Administrador y Coordinador.
 *
 * Rutas atendidas (definidas en routing.php):
 *   GET  instructor/index    → Listado de instructores
 *   GET  instructor/crear    → Formulario de creación
 *   POST instructor/crear    → Guardar nuevo instructor
 *   GET  instructor/ver      → Detalle de un instructor
 *   GET  instructor/editar   → Formulario de edición
 *   POST instructor/editar   → Guardar cambios
 *   GET  instructor/eliminar → Eliminar instructor
 *
 * @package Controllers
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../model/InstructorModel.php';
require_once __DIR__ . '/../model/CentroFormacionModel.php';

/**
 * Class InstructorController
 *
 * Gestiona el ciclo de vida completo de los instructores:
 * listado, creación, visualización, edición y eliminación.
 * Extiende BaseController para aprovechar render(), redirect(),
 * validate() y demás utilidades comunes.
 */
class InstructorController extends BaseController {

    /** @var CentroFormacionModel Modelo para obtener centros de formación en formularios */
    private $centroModel;

    /**
     * Constructor: inicializa modelos y define la subcarpeta de vistas.
     */
    public function __construct() {
        parent::__construct(); // Ejecuta check_auth.php → protege todas las acciones
        $this->model       = new InstructorModel();
        $this->centroModel = new CentroFormacionModel();
        $this->viewPath    = 'instructor'; // Vistas en views/instructor/
    }

    // ──────────────────────────────────────────────────────────
    //  LISTADO
    // ──────────────────────────────────────────────────────────

    /**
     * Muestra el listado completo de instructores.
     * Solo accesible por Administrador y Coordinador.
     */
    public function index() {
        verificarRol(['Administrador']); // Restringir acceso por rol
        $registros = $this->model->getAll(); // Obtener todos los instructores con su centro

        $data = [
            'pageTitle'         => 'Gestión de Instructores',
            'registros'         => $registros,
            'totalInstructores' => count($registros),
            'mensaje'           => $this->getFlashMessage() // Mensaje de operación anterior
        ];

        $this->render('index', $data);
    }

    // ──────────────────────────────────────────────────────────
    //  CREAR
    // ──────────────────────────────────────────────────────────

    /**
     * Muestra el formulario de creación o procesa el envío (POST).
     * En GET renderiza el formulario con la lista de centros disponibles.
     * En POST delega a store().
     */
    public function crear() {
        if ($this->isMethod('POST')) {
            return $this->store(); // Si es POST, procesar guardado
        }

        // GET: mostrar formulario vacío con centros de formación
        $data = [
            'pageTitle' => 'Nuevo Instructor',
            'centros'   => $this->centroModel->getAll()
        ];

        $this->render('crear', $data);
    }

    /**
     * Valida y guarda un nuevo instructor en la base de datos.
     * Redirige con mensaje de éxito o error según el resultado.
     */
    public function store() {
        // Validar campos obligatorios del formulario
        $errors = $this->validate($_POST, [
            'inst_nombres',
            'inst_apellidos',
            'inst_correo',
            'centro_formacion_cent_id'
        ]);

        if (!empty($errors)) {
            // Guardar errores y datos anteriores en sesión para repoblar el formulario
            $_SESSION['errors']    = $errors;
            $_SESSION['old_input'] = $_POST;
            $this->redirect(BASE_PATH . 'instructor/crear');
        }

        try {
            $this->model->create($_POST);
            $_SESSION['success'] = 'Instructor creado exitosamente';
            $this->redirect(BASE_PATH . 'instructor');
        } catch (Exception $e) {
            $_SESSION['error']     = 'Error al crear el instructor: ' . $e->getMessage();
            $_SESSION['old_input'] = $_POST;
            $this->redirect(BASE_PATH . 'instructor/crear');
        }
    }

    // ──────────────────────────────────────────────────────────
    //  VER
    // ──────────────────────────────────────────────────────────

    /**
     * Muestra el detalle de un instructor específico.
     *
     * @uses $_GET['id'] ID del instructor a consultar.
     */
    public function ver() {
        $id = $this->get('id', 0);

        if (!$id) {
            $_SESSION['error'] = 'ID no válido';
            $this->redirect(BASE_PATH . 'instructor');
        }

        $registro = $this->model->getById($id);

        if (!$registro) {
            $_SESSION['error'] = 'Instructor no encontrado';
            $this->redirect(BASE_PATH . 'instructor');
        }

        // Ya no consultamos 'usuarios'. Usamos el correo del instructor directamente.
        $usuario = ['email' => $registro['inst_correo'] ?? ''];
        
        $data = [
            'pageTitle' => 'Ver Instructor',
            'registro'  => $registro,
            'usuario'   => $usuario
        ];

        $this->render('ver', $data);
    }

    // ──────────────────────────────────────────────────────────
    //  EDITAR
    // ──────────────────────────────────────────────────────────

    /**
     * Muestra el formulario de edición (GET) o procesa los cambios (POST).
     *
     * @uses $_GET['id'] ID del instructor a editar.
     */
    public function editar() {
        $id = $this->get('id', 0);

        if (!$id) {
            $_SESSION['error'] = 'ID no válido';
            $this->redirect(BASE_PATH . 'instructor');
        }

        if ($this->isMethod('POST')) {
            $this->update($id); // Procesar actualización
            return;
        }

        // GET: cargar datos actuales del instructor y lista de centros
        $registro = $this->model->getById($id);

        if (!$registro) {
            $_SESSION['error'] = 'Instructor no encontrado';
            $this->redirect(BASE_PATH . 'instructor');
        }

        $data = [
            'pageTitle' => 'Editar Instructor',
            'registro'  => $registro,
            'centros'   => $this->centroModel->getAll()
        ];

        $this->render('editar', $data);
    }

    /**
     * Valida y actualiza los datos de un instructor existente.
     *
     * @param int $id ID del instructor a actualizar.
     */
    public function update($id) {
        $errors = $this->validate($_POST, [
            'inst_nombres',
            'inst_apellidos',
            'inst_correo',
            'centro_formacion_cent_id'
        ]);

        if (!empty($errors)) {
            $_SESSION['errors']    = $errors;
            $_SESSION['old_input'] = $_POST;
            $this->redirect(BASE_PATH . "instructor/editar?id={$id}");
        }

        try {
            $this->model->update($id, $_POST);
            $_SESSION['success'] = 'Instructor actualizado exitosamente';
            $this->redirect(BASE_PATH . 'instructor');
        } catch (Exception $e) {
            $_SESSION['error']     = 'Error al actualizar el instructor: ' . $e->getMessage();
            $_SESSION['old_input'] = $_POST;
            $this->redirect(BASE_PATH . "instructor/editar?id={$id}");
        }
    }

    // ──────────────────────────────────────────────────────────
    //  ELIMINAR
    // ──────────────────────────────────────────────────────────

    /**
     * Elimina un instructor de la base de datos previa confirmación en el frontend.
     *
     * @uses $_GET['id'] ID del instructor a eliminar.
     */
    public function eliminar() {
        $id = $this->get('id', 0);

        if (!$id) {
            $_SESSION['error'] = 'ID no válido';
            $this->redirect(BASE_PATH . 'instructor');
        }

        try {
            $this->model->delete($id);
            $_SESSION['success'] = 'Instructor eliminado exitosamente';
        } catch (Exception $e) {
            // Puede fallar si el instructor tiene fichas u otras relaciones activas
            $_SESSION['error'] = 'Error al eliminar el instructor: ' . $e->getMessage();
        }

        $this->redirect(BASE_PATH . 'instructor');
    }
    /**
     * Gestión del perfil del instructor (Autogestión).
     * Permite al instructor ver y editar su propia información.
     */
    public function profile() {
        // Verificar que el usuario esté logueado y sea Instructor
        // Verificar que el usuario esté logueado y sea Instructor o Administrador
        $instructor_id = $_SESSION['instructor_id'] ?? null;
        $rol = $_SESSION['usuario_rol'] ?? '';

        if (!$instructor_id) {
            $_SESSION['error'] = 'Acceso no autorizado';
            $this->redirect(BASE_PATH . 'auth/index');
        }

        // Si es POST, procesar la actualización
        if ($this->isMethod('POST')) {
            $target_id = isset($_POST['target_instructor_id']) ? (int)$_POST['target_instructor_id'] : $instructor_id;
            
            // Seguridad: Solo el dueño o un Administrador puede editar
            if ($target_id !== $instructor_id && $rol !== 'Administrador') {
                $_SESSION['error'] = 'No tiene permisos para editar este perfil';
                $this->redirect(BASE_PATH . 'instructor/profile');
            }
            
            return $this->updateProfile($target_id);
        }

        // El instructor solo ve su propia información de perfil
        $view_instructor_id = $instructor_id;
        
        // Obtener datos del instructor logueado
        $registro = $this->model->getById($view_instructor_id);
        
        // Determinar si es el dueño para permitir edición o no
        $is_owner = ($view_instructor_id == $instructor_id);
        
        // Ya no consultamos a 'usuarios' porque el correo está en la tabla instructor
        $usuario = ['email' => $registro['inst_correo'] ?? ''];

        if (!$registro) {
            $_SESSION['error'] = 'Información de perfil no encontrada';
            $this->redirect(BASE_PATH);
        }

        $data = [
            'pageTitle'          => 'Mi Perfil',
            'registro'           => $registro,
            'usuario'            => $usuario,
            'view_instructor_id' => $view_instructor_id,
            'instructor_id'      => $instructor_id,
            'is_owner'           => $is_owner,
            'success'            => $_SESSION['success'] ?? null,
            'error'              => $_SESSION['error'] ?? null,
            'errors'             => $_SESSION['errors'] ?? []
        ];

        // Limpiar mensajes de sesión
        unset($_SESSION['success'], $_SESSION['error'], $_SESSION['errors']);

        $this->render('profile', $data);
    }

    /**
     * Procesa la actualización del perfil del instructor.
     */
    private function updateProfile($id) {
        $db = Database::getInstance()->getConnection();
        
        // Validar información básica
        $errors = $this->validate($_POST, [
            'inst_nombres',
            'inst_apellidos',
            'inst_correo',
            'inst_telefono'
        ]);

        // Validar cambio de contraseña si se proporcionó algo
        $cambioPassword = !empty($_POST['nueva_password']);
        if ($cambioPassword) {
            if (empty($_POST['password_actual'])) {
                $errors['password_actual'] = 'Debe ingresar su contraseña actual para cambiarla';
            }
            if (strlen($_POST['nueva_password']) < 6) {
                $errors['nueva_password'] = 'La nueva contraseña debe tener al menos 6 caracteres';
            }
            if ($_POST['nueva_password'] !== $_POST['confirmar_password']) {
                $errors['confirmar_password'] = 'Las nuevas contraseñas no coinciden';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect(BASE_PATH . 'instructor/profile');
        }

        try {
            $db->beginTransaction();

            // 1. Actualizar tabla instructor
            $dataInstructor = [
                'inst_nombres' => $_POST['inst_nombres'],
                'inst_apellidos' => $_POST['inst_apellidos'],
                'inst_correo' => $_POST['inst_correo'],
                'inst_telefono' => $_POST['inst_telefono'],
                'centro_formacion_cent_id' => $_POST['centro_formacion_cent_id'],
                'inst_estado' => 'Activo'
            ];
            $this->model->update($id, $dataInstructor);

            // Las actualizaciones de nombre y correo ya se hicieron en update() (tabla instructor).
            // No necesitamos actualizar tabla usuarios porque ya no existe.

            // 3. Procesar cambio de contraseña si aplica
            if ($cambioPassword) {
                // Si es el dueño, verificar contraseña actual
                if ($_SESSION['instructor_id'] == $id) {
                    $stmt = $db->prepare("SELECT password FROM instructor WHERE inst_id = ?");
                    $stmt->execute([$id]);
                    $user = $stmt->fetch();

                    if (!$user || !password_verify($_POST['password_actual'], $user['password'])) {
                        throw new Exception('La contraseña actual es incorrecta');
                    }
                }
                // Si es un administrador editando a otro, no requiere contraseña actual

                // Hashear y actualizar nueva contraseña en la tabla instructor
                $nuevaHash = password_hash($_POST['nueva_password'], PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE instructor SET password = ? WHERE inst_id = ?");
                $stmt->execute([$nuevaHash, $id]);
            }

            $db->commit();
            
            // Actualizar sesión si el nombre cambió
            $_SESSION['usuario_nombre'] = $_POST['inst_nombres'] . ' ' . $_POST['inst_apellidos'];
            $_SESSION['nombre'] = $_SESSION['usuario_nombre'];
            $_SESSION['usuario_email'] = $_POST['inst_correo'];

            $_SESSION['success'] = 'Perfil actualizado correctamente';
            $this->redirect(BASE_PATH . 'instructor/profile');

        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Error al actualizar perfil: ' . $e->getMessage();
            $this->redirect(BASE_PATH . 'instructor/profile');
        }
    }
}
?>
