<?php
/**
 * ============================================================
 * CentroFormacionModel.php
 * ============================================================
 * Modelo de acceso a datos para la entidad Centro de Formación.
 * Un centro agrupa instructores y coordinaciones.
 *
 * Tabla principal: centro_formacion
 *   - cent_id     INT (PK, AUTO_INCREMENT)
 *   - cent_nombre VARCHAR(100)
 *
 * @package Models
 */

require_once __DIR__ . '/../config/conexion.php';

/**
 * Class CentroFormacionModel
 *
 * Operaciones CRUD sobre la tabla `centro_formacion`.
 */
class CentroFormacionModel {

    /** @var PDO Conexión activa a la base de datos */
    private $db;

    /**
     * Constructor: obtiene la conexión singleton de la base de datos.
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM centro_formacion ORDER BY cent_nombre");
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM centro_formacion WHERE cent_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO centro_formacion (cent_nombre, correo, password, estado) VALUES (?, ?, ?, ?)");
        $password = !empty($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : password_hash('123456', PASSWORD_BCRYPT);
        return $stmt->execute([
            $data['cent_nombre'],
            $data['correo'] ?? null,
            $password,
            $data['estado'] ?? 'Activo'
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE centro_formacion SET cent_nombre = ?, correo = ?, estado = ?";
        $params = [
            $data['cent_nombre'],
            $data['correo'] ?? null,
            $data['estado'] ?? 'Activo'
        ];

        if (!empty($data['password'])) {
            $sql .= ", password = ?";
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        $sql .= " WHERE cent_id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function delete($id) {
        // Antes de eliminar un centro, habría que considerar las restricciones de FK (Instructores, Coordinaciones)
        $stmt = $this->db->prepare("DELETE FROM centro_formacion WHERE cent_id = ?");
        return $stmt->execute([$id]);
    }
}
?>
