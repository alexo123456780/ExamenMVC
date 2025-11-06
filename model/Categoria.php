<?php
/**
 * Modelo Categoria
 * Gestiona todas las operaciones CRUD de categorías
 */

require_once 'Database.php';

class Categoria {
    private $db;
    private $table = 'tbl_categorias';

    // Propiedades
    public $iid;
    public $txtnombre_categoria;
    public $txtfoto;
    public $bactivo;
    public $created_at;
    public $updated_at;

    /**
     * Constructor - Obtiene la instancia única de la base de datos
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtiene todas las categorías
     * @param bool $soloActivas Si es true, solo retorna categorías activas
     * @return array Lista de categorías
     */
    public function getAll($soloActivas = false) {
        $query = "SELECT * FROM {$this->table}";
        if ($soloActivas) {
            $query .= " WHERE bactivo = 1";
        }
        $query .= " ORDER BY txtnombre_categoria ASC";

        return $this->db->select($query);
    }

    /**
     * Obtiene una categoría por ID
     * @param int $id ID de la categoría
     * @return array|null Datos de la categoría o null si no existe
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE iid = :id";
        $result = $this->db->select($query, [':id' => $id]);
        return !empty($result) ? $result[0] : null;
    }

    /**
     * Crea una nueva categoría
     * @param array $data Datos de la categoría
     * @return int|bool ID de la categoría creada o false en error
     */
    public function create($data) {
        $query = "INSERT INTO {$this->table}
                  (txtnombre_categoria, txtfoto, bactivo, created_at, updated_at)
                  VALUES (:nombre, :foto, :activo, NOW(), NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':foto' => $data['foto'] ?? null,
            ':activo' => $data['activo'] ?? 1
        ];

        return $this->db->execute($query, $params);
    }

    /**
     * Actualiza una categoría existente
     * @param int $id ID de la categoría
     * @param array $data Datos a actualizar
     * @return bool True si se actualizó correctamente
     */
    public function update($id, $data) {
        $query = "UPDATE {$this->table}
                  SET txtnombre_categoria = :nombre,
                      txtfoto = :foto,
                      bactivo = :activo,
                      updated_at = NOW()
                  WHERE iid = :id";

        $params = [
            ':id' => $id,
            ':nombre' => $data['nombre'],
            ':foto' => $data['foto'] ?? null,
            ':activo' => $data['activo'] ?? 1
        ];

        return $this->db->execute($query, $params);
    }

    /**
     * Elimina una categoría
     * @param int $id ID de la categoría
     * @return bool True si se eliminó correctamente
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE iid = :id";
        return $this->db->execute($query, [':id' => $id]);
    }

    /**
     * Verifica si una categoría tiene productos asociados
     * @param int $id ID de la categoría
     * @return int Cantidad de productos asociados
     */
    public function tieneProductos($id) {
        $query = "SELECT COUNT(*) as total FROM tbl_productos WHERE iidcategoria = :id";
        $result = $this->db->select($query, [':id' => $id]);
        return $result[0]['total'] ?? 0;
    }

    /**
     * Cambia el estado activo/inactivo de una categoría
     * @param int $id ID de la categoría
     * @param int $estado Nuevo estado (0 o 1)
     * @return bool True si se actualizó correctamente
     */
    public function cambiarEstado($id, $estado) {
        $query = "UPDATE {$this->table} SET bactivo = :estado, updated_at = NOW() WHERE iid = :id";
        return $this->db->execute($query, [':id' => $id, ':estado' => $estado]);
    }

    /**
     * Cuenta el total de categorías
     * @param bool $soloActivas Si es true, solo cuenta categorías activas
     * @return int Total de categorías
     */
    public function contar($soloActivas = false) {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($soloActivas) {
            $query .= " WHERE bactivo = 1";
        }
        $result = $this->db->select($query);
        return $result[0]['total'] ?? 0;
    }
}
