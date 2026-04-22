<?php
/**
 * Database Connection Class
 * Singleton pattern for MySQL PDO connection
 */

class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    // Prevent cloning
    private function __clone() {}
    
    // Prevent unserialization
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * Get database connection
 */
function db() {
    return Database::getInstance()->getConnection();
}

/**
 * Execute a query and return results
 */
function query($sql, $params = []) {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch all results
 */
function fetchAll($sql, $params = []) {
    return query($sql, $params)->fetchAll();
}

/**
 * Fetch single row
 */
function fetchOne($sql, $params = []) {
    return query($sql, $params)->fetch();
}

/**
 * Fetch single value
 */
function fetchValue($sql, $params = []) {
    return query($sql, $params)->fetchColumn();
}

/**
 * Return array of column names for a table
 */
function tableColumns($table) {
    $rows = fetchAll("SHOW COLUMNS FROM {$table}");
    if (!$rows) return [];
    return array_column($rows, 'Field');
}

/**
 * Check if a column exists in a table
 */
function columnExists($table, $column) {
    $cols = tableColumns($table);
    return in_array($column, $cols, true);
}

/**
 * Insert and return last ID
 */
function insert($table, $data) {
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
    query($sql, $data);
    return db()->lastInsertId();
}

/**
 * Update records
 */
function update($table, $data, $where, $whereParams = []) {
    $set = [];
    foreach ($data as $key => $value) {
        $set[] = "{$key} = :{$key}";
    }
    $sql = "UPDATE {$table} SET " . implode(', ', $set) . " WHERE {$where}";
    return query($sql, array_merge($data, $whereParams))->rowCount();
}

/**
 * Delete records
 */
function delete($table, $where, $params = []) {
    $sql = "DELETE FROM {$table} WHERE {$where}";
    return query($sql, $params)->rowCount();
}
