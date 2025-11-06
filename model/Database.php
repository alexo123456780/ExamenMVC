<?php

class Database {
    /**
     * Instancia única de la clase (Singleton)
     * @var Database|null
     */
    private static $instance = null;

    /**
     * Objeto PDO para la conexión a la base de datos
     * @var PDO|null
     */
    private $connection = null;

    /**
     * Constructor privado para prevenir instanciación directa
     * Implementación del patrón Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Previene la clonación del objeto (Singleton)
     */
    private function __clone() {}

    /**
     * Previene la deserialización del objeto (Singleton)
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un Singleton");
    }

    /**
     * Método estático para obtener la única instancia de la clase
     * @return Database Instancia única de la clase Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtiene la conexión PDO
     * @return PDO Objeto de conexión PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Ejecuta una consulta preparada SELECT
     * @param string $query Consulta SQL
     * @param array $params Parámetros para la consulta preparada
     * @return array Resultados de la consulta
     */
    public function select($query, $params = []) {
        try {
            $stmt = $this->connection->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error en SELECT: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Ejecuta una consulta preparada INSERT, UPDATE o DELETE
     * @param string $query Consulta SQL
     * @param array $params Parámetros para la consulta preparada
     * @return bool|int True en UPDATE/DELETE, ID insertado en INSERT, False en error
     */
    public function execute($query, $params = []) {
        try {
            $stmt = $this->connection->prepare($query);
            $result = $stmt->execute($params);

            // Si es un INSERT, retornar el ID insertado
            if (stripos($query, 'INSERT') === 0) {
                return $this->connection->lastInsertId();
            }

            return $result;
        } catch (PDOException $e) {
            error_log("Error en EXECUTE: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Inicia una transacción
     */
    public function beginTransaction() {
        $this->connection->beginTransaction();
    }

    /**
     * Confirma una transacción
     */
    public function commit() {
        $this->connection->commit();
    }

    /**
     * Revierte una transacción
     */
    public function rollback() {
        $this->connection->rollBack();
    }
}
