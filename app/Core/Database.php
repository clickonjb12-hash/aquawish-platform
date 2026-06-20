<?php
/**
 * Database Connection Manager
 * Handles PDO connection and query execution with prepared statements
 */

class Database {
    private $pdo;
    private $stmt;
    private static $instance = null;

    /**
     * Get singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor - establish database connection
     */
    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        } catch (PDOException $e) {
            $this->logError('Database Connection Error: ' . $e->getMessage());
            throw new Exception('Database connection failed. Please check your configuration.');
        }
    }

    /**
     * Get PDO connection
     */
    public function getConnection() {
        return $this->pdo;
    }

    /**
     * Execute a query with prepared statement
     *
     * @param string $sql SQL query with placeholders
     * @param array $params Parameters to bind
     * @return Database
     */
    public function query($sql, $params = []) {
        try {
            $this->stmt = $this->pdo->prepare($sql);
            $this->stmt->execute($params);
            return $this;
        } catch (PDOException $e) {
            $this->logError('Query Error: ' . $e->getMessage() . ' | SQL: ' . $sql);
            throw new Exception('Database query failed');
        }
    }

    /**
     * Get single result
     */
    public function single() {
        return $this->stmt->fetch();
    }

    /**
     * Get all results
     */
    public function getAll() {
        return $this->stmt->fetchAll();
    }

    /**
     * Get results count
     */
    public function count() {
        return $this->stmt->rowCount();
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }

    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->pdo->rollBack();
    }

    /**
     * Select records
     *
     * @param string $table Table name
     * @param array $conditions WHERE conditions
     * @param array $orderBy ORDER BY clause
     * @param int $limit LIMIT
     * @param int $offset OFFSET
     */
    public function select($table, $conditions = [], $orderBy = [], $limit = null, $offset = null) {
        $sql = "SELECT * FROM $table";

        if (!empty($conditions)) {
            $whereClause = [];
            $params = [];
            foreach ($conditions as $key => $value) {
                $whereClause[] = "$key = ?";
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $whereClause);
        } else {
            $params = [];
        }

        if (!empty($orderBy)) {
            $orderClauses = [];
            foreach ($orderBy as $column => $direction) {
                $orderClauses[] = "$column $direction";
            }
            $sql .= ' ORDER BY ' . implode(', ', $orderClauses);
        }

        if ($limit !== null) {
            $sql .= ' LIMIT ' . intval($limit);
            if ($offset !== null) {
                $sql .= ' OFFSET ' . intval($offset);
            }
        }

        return $this->query($sql, $params);
    }

    /**
     * Insert record
     *
     * @param string $table Table name
     * @param array $data Column => value pairs
     */
    public function insert($table, $data = []) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";

        return $this->query($sql, array_values($data));
    }

    /**
     * Update record
     *
     * @param string $table Table name
     * @param array $data Column => value pairs to update
     * @param array $conditions WHERE conditions
     */
    public function update($table, $data = [], $conditions = []) {
        $setClauses = [];
        $params = [];

        foreach ($data as $key => $value) {
            $setClauses[] = "$key = ?";
            $params[] = $value;
        }

        $sql = "UPDATE $table SET " . implode(', ', $setClauses);

        if (!empty($conditions)) {
            $whereClause = [];
            foreach ($conditions as $key => $value) {
                $whereClause[] = "$key = ?";
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $whereClause);
        }

        return $this->query($sql, $params);
    }

    /**
     * Delete record
     *
     * @param string $table Table name
     * @param array $conditions WHERE conditions
     */
    public function delete($table, $conditions = []) {
        $sql = "DELETE FROM $table";

        if (empty($conditions)) {
            throw new Exception('Delete requires WHERE conditions for safety');
        }

        $whereClause = [];
        $params = [];
        foreach ($conditions as $key => $value) {
            $whereClause[] = "$key = ?";
            $params[] = $value;
        }
        $sql .= ' WHERE ' . implode(' AND ', $whereClause);

        return $this->query($sql, $params);
    }

    /**
     * Execute raw query (use with caution)
     * Always use prepared statements with parameters
     */
    public function raw($sql, $params = []) {
        return $this->query($sql, $params);
    }

    /**
     * Log error
     */
    private function logError($message) {
        $logFile = LOGS_PATH . '/database_errors.log';
        if (!is_dir(LOGS_PATH)) {
            mkdir(LOGS_PATH, 0755, true);
        }
        error_log(date('Y-m-d H:i:s') . ' - ' . $message . "\n", 3, $logFile);
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserializing
     */
    private function __wakeup() {}
}
