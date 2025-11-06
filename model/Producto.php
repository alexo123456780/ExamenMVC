<?php
/**
 * Modelo Producto
 * Gestiona todas las operaciones CRUD de productos
 */

require_once 'Database.php';

class Producto {
    private $db;
    private $table = 'tbl_productos';

    // Propiedades
    public $iid;
    public $txtnombre;
    public $txtfoto;
    public $dprecio;
    public $istock;
    public $bactivo;
    public $iidcategoria;
    public $created_at;
    public $updated_at;

    /**
     * Constructor - Obtiene la instancia única de la base de datos
     */
    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtiene todos los productos con información de categoría
     * @param bool $soloActivos Si es true, solo retorna productos activos
     * @return array Lista de productos
     */
    public function getAll($soloActivos = false) {
        $query = "SELECT p.*, c.txtnombre_categoria as nombre_categoria
                  FROM {$this->table} p
                  LEFT JOIN tbl_categorias c ON p.iidcategoria = c.iid";

        if ($soloActivos) {
            $query .= " WHERE p.bactivo = 1";
        }

        $query .= " ORDER BY p.created_at DESC";

        return $this->db->select($query);
    }

    /**
     * Obtiene un producto por ID con información de categoría
     * @param int $id ID del producto
     * @return array|null Datos del producto o null si no existe
     */
    public function getById($id) {
        $query = "SELECT p.*, c.txtnombre_categoria as nombre_categoria
                  FROM {$this->table} p
                  LEFT JOIN tbl_categorias c ON p.iidcategoria = c.iid
                  WHERE p.iid = :id";

        $result = $this->db->select($query, [':id' => $id]);
        return !empty($result) ? $result[0] : null;
    }

    /**
     * Obtiene productos por categoría
     * @param int $idCategoria ID de la categoría
     * @param bool $soloActivos Si es true, solo retorna productos activos
     * @return array Lista de productos
     */
    public function getByCategoria($idCategoria, $soloActivos = false) {
        $query = "SELECT p.*, c.txtnombre_categoria as nombre_categoria
                  FROM {$this->table} p
                  LEFT JOIN tbl_categorias c ON p.iidcategoria = c.iid
                  WHERE p.iidcategoria = :id_categoria";

        if ($soloActivos) {
            $query .= " AND p.bactivo = 1";
        }

        $query .= " ORDER BY p.txtnombre ASC";

        return $this->db->select($query, [':id_categoria' => $idCategoria]);
    }

    /**
     * Crea un nuevo producto
     * @param array $data Datos del producto
     * @return int|bool ID del producto creado o false en error
     */
    public function create($data) {
        // Validar datos requeridos
        if (!$this->validarDatos($data)) {
            return false;
        }

        $query = "INSERT INTO {$this->table}
                  (txtnombre, txtfoto, dprecio, istock, bactivo, iidcategoria, created_at, updated_at)
                  VALUES (:nombre, :foto, :precio, :stock, :activo, :categoria, NOW(), NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':foto' => $data['foto'] ?? null,
            ':precio' => $data['precio'],
            ':stock' => $data['stock'],
            ':activo' => $data['activo'] ?? 1,
            ':categoria' => $data['categoria']
        ];

        return $this->db->execute($query, $params);
    }

    /**
     * Actualiza un producto existente
     * @param int $id ID del producto
     * @param array $data Datos a actualizar
     * @return bool True si se actualizó correctamente
     */
    public function update($id, $data) {
        // Validar datos requeridos
        if (!$this->validarDatos($data)) {
            return false;
        }

        $query = "UPDATE {$this->table}
                  SET txtnombre = :nombre,
                      txtfoto = :foto,
                      dprecio = :precio,
                      istock = :stock,
                      bactivo = :activo,
                      iidcategoria = :categoria,
                      updated_at = NOW()
                  WHERE iid = :id";

        $params = [
            ':id' => $id,
            ':nombre' => $data['nombre'],
            ':foto' => $data['foto'] ?? null,
            ':precio' => $data['precio'],
            ':stock' => $data['stock'],
            ':activo' => $data['activo'] ?? 1,
            ':categoria' => $data['categoria']
        ];

        return $this->db->execute($query, $params);
    }

    /**
     * Elimina un producto
     * @param int $id ID del producto
     * @return bool True si se eliminó correctamente
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE iid = :id";
        return $this->db->execute($query, [':id' => $id]);
    }

    /**
     * Cambia el estado activo/inactivo de un producto
     * @param int $id ID del producto
     * @param int $estado Nuevo estado (0 o 1)
     * @return bool True si se actualizó correctamente
     */
    public function cambiarEstado($id, $estado) {
        $query = "UPDATE {$this->table} SET bactivo = :estado, updated_at = NOW() WHERE iid = :id";
        return $this->db->execute($query, [':id' => $id, ':estado' => $estado]);
    }

    /**
     * Actualiza el stock de un producto
     * @param int $id ID del producto
     * @param int $cantidad Nueva cantidad de stock
     * @return bool True si se actualizó correctamente
     */
    public function actualizarStock($id, $cantidad) {
        $query = "UPDATE {$this->table} SET istock = :cantidad, updated_at = NOW() WHERE iid = :id";
        return $this->db->execute($query, [':id' => $id, ':cantidad' => $cantidad]);
    }

    /**
     * Busca productos por nombre
     * @param string $termino Término de búsqueda
     * @return array Lista de productos que coinciden
     */
    public function buscar($termino) {
        $query = "SELECT p.*, c.txtnombre_categoria as nombre_categoria
                  FROM {$this->table} p
                  LEFT JOIN tbl_categorias c ON p.iidcategoria = c.iid
                  WHERE p.txtnombre LIKE :termino
                  ORDER BY p.txtnombre ASC";

        return $this->db->select($query, [':termino' => "%{$termino}%"]);
    }

    /**
     * Cuenta el total de productos
     * @param bool $soloActivos Si es true, solo cuenta productos activos
     * @return int Total de productos
     */
    public function contar($soloActivos = false) {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($soloActivos) {
            $query .= " WHERE bactivo = 1";
        }
        $result = $this->db->select($query);
        return $result[0]['total'] ?? 0;
    }

    /**
     * Obtiene productos con stock bajo (menos de 10 unidades)
     * @return array Lista de productos con stock bajo
     */
    public function getStockBajo() {
        $query = "SELECT p.*, c.txtnombre_categoria as nombre_categoria
                  FROM {$this->table} p
                  LEFT JOIN tbl_categorias c ON p.iidcategoria = c.iid
                  WHERE p.istock < 10 AND p.bactivo = 1
                  ORDER BY p.istock ASC";

        return $this->db->select($query);
    }

    /**
     * Valida los datos del producto
     * @param array $data Datos a validar
     * @return bool True si los datos son válidos
     */
    private function validarDatos($data) {
        // Validar campos requeridos
        if (empty($data['nombre']) || empty($data['precio']) ||
            empty($data['stock']) || empty($data['categoria'])) {
            return false;
        }

        // Validar que el precio sea numérico y positivo
        if (!is_numeric($data['precio']) || $data['precio'] <= 0) {
            return false;
        }

        // Validar que el stock sea numérico y no negativo
        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            return false;
        }

        return true;
    }

    /**
     * Obtiene estadísticas de productos
     * @return array Estadísticas generales
     */
    public function getEstadisticas() {
        $query = "SELECT
                    COUNT(*) as total_productos,
                    SUM(CASE WHEN bactivo = 1 THEN 1 ELSE 0 END) as productos_activos,
                    SUM(CASE WHEN bactivo = 0 THEN 1 ELSE 0 END) as productos_inactivos,
                    SUM(istock) as total_stock,
                    AVG(dprecio) as precio_promedio,
                    MIN(dprecio) as precio_minimo,
                    MAX(dprecio) as precio_maximo
                  FROM {$this->table}";

        $result = $this->db->select($query);
        return $result[0] ?? [];
    }
}
