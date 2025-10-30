<?php
/**
 * Configuração Centralizada do Banco de Dados
 * Ghost Poet System
 */

// Carregar variáveis de ambiente
require_once __DIR__ . '/env_loader.php';
EnvLoader::load();

// Configurações do banco de dados principal
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'FinalGhost'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

// Configurações do banco de pagamentos
define('PAYMENT_DB_HOST', env('PAYMENT_DB_HOST', 'localhost'));
define('PAYMENT_DB_NAME', env('PAYMENT_DB_NAME', 'FinalGhost'));
define('PAYMENT_DB_USER', env('PAYMENT_DB_USER', 'root'));
define('PAYMENT_DB_PASS', env('PAYMET_DB_PASS', ''));

class Database {
    private static $instance = null;
    private $pdo = null;
    
    private function __construct($host, $dbname, $user, $pass, $charset = 'utf8mb4') {
        try {
            $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset}"
            ];
            
            $this->pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            error_log("Erro na conexão com o banco de dados: " . $e->getMessage());
            throw new Exception("Erro ao conectar com o banco de dados");
        }
    }
    
    public static function getInstance($type = 'main') {
        if (self::$instance === null) {
            switch ($type) {
                case 'payment':
                    self::$instance = new self(
                        PAYMENT_DB_HOST, 
                        PAYMENT_DB_NAME, 
                        PAYMENT_DB_USER, 
                        PAYMENT_DB_PASS
                    );
                    break;
                default:
                    self::$instance = new self(
                        DB_HOST, 
                        DB_NAME, 
                        DB_USER, 
                        DB_PASS
                    );
            }
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Erro na query: " . $e->getMessage());
            throw new Exception("Erro ao executar consulta no banco de dados");
        }
    }
    
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function fetchOne($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }
    
    public function insert($table, $data) {
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, $data);
        
        return $this->pdo->lastInsertId();
    }
    
    public function update($table, $data, $where, $whereParams = []) {
        $set = [];
        foreach (array_keys($data) as $key) {
            $set[] = "{$key} = :{$key}";
        }
        $set = implode(', ', $set);
        
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";
        $params = array_merge($data, $whereParams);
        
        return $this->query($sql, $params)->rowCount();
    }
    
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        return $this->query($sql, $params)->rowCount();
    }
    
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    public function commit() {
        return $this->pdo->commit();
    }
    
    public function rollback() {
        return $this->pdo->rollback();
    }
    
    // Previne clonagem
    private function __clone() {}
    
    // Previne deserialização
    public function __wakeup() {
        throw new Exception("Não é possível deserializar uma instância singleton");
    }
}

// Função helper para obter conexão rápida
function getDB($type = 'main') {
    return Database::getInstance($type)->getConnection();
}

// Função helper para obter instância do banco
function getDatabase($type = 'main') {
    return Database::getInstance($type);
}
?>
