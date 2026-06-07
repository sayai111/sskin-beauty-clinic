<?php
/**
 * Universal Database Connection
 * Auto-detects PostgreSQL (Heroku) or MySQL (localhost/other hosting)
 */

// Load environment variables from .env file if it exists
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Only set if not already set in environment
            if (!getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Check if running on Heroku with PostgreSQL
$database_url = getenv('DATABASE_URL');

if ($database_url) {
    // HEROKU / POSTGRESQL
    $db = parse_url($database_url);
    
    $host = $db['host'];
    $port = $db['port'];
    $dbname = ltrim($db['path'], '/');
    $username = $db['user'];
    $password = $db['pass'];
    
    // Create PostgreSQL connection
    $conn_string = "host=$host port=$port dbname=$dbname user=$username password=$password sslmode=require";
    $pg_conn = pg_connect($conn_string);
    
    if (!$pg_conn) {
        error_log("PostgreSQL Connection Failed: " . pg_last_error());
        die("Database connection failed. Please check your configuration.");
    }
    
    pg_set_client_encoding($pg_conn, 'UTF8');
    
    // Wrap PostgreSQL connection for compatibility with mysqli code
    class DatabaseWrapper {
        private $conn;
        private $type = 'pgsql';
        public $connect_error = null;
        public $error = null;
        public $insert_id = 0;
        
        public function __construct($connection) {
            $this->conn = $connection;
        }
        
        public function query($sql) {
            // Convert MySQL syntax to PostgreSQL
            $sql = $this->convertSyntax($sql);
            
            $result = pg_query($this->conn, $sql);
            if (!$result) {
                $this->error = pg_last_error($this->conn);
                error_log("Query failed: " . $this->error);
                return false;
            }
            
            // Capture insert_id for INSERT queries
            if (stripos($sql, 'INSERT INTO') !== false) {
                $oid_result = pg_query($this->conn, "SELECT lastval()");
                if ($oid_result) {
                    $row = pg_fetch_row($oid_result);
                    $this->insert_id = intval($row[0]);
                }
            }
            
            return new ResultWrapper($result, 'pgsql');
        }
        
        // Convert MySQL syntax to PostgreSQL
        private function convertSyntax($sql) {
            // IFNULL() → COALESCE()
            $sql = preg_replace('/IFNULL\s*\(/i', 'COALESCE(', $sql);
            
            // Remove backticks
            $sql = str_replace('`', '', $sql);
            
            return $sql;
        }
        
        public function prepare($sql) {
            // Convert MySQL syntax
            $sql = $this->convertSyntax($sql);
            return new StatementWrapper($this->conn, $sql);
        }
        
        public function real_escape_string($string) {
            return pg_escape_string($this->conn, $string);
        }
        
        public function set_charset($charset) {
            pg_set_client_encoding($this->conn, 'UTF8');
            return true;
        }
        
        public function close() {
            if ($this->conn) {
                pg_close($this->conn);
            }
        }
        
        // Helper method to check if column exists (PostgreSQL compatible)
        public function columnExists($table, $column) {
            $result = pg_query_params($this->conn, 
                "SELECT column_name FROM information_schema.columns WHERE table_name=$1 AND column_name=$2",
                array($table, $column)
            );
            return ($result && pg_num_rows($result) > 0);
        }
    }
    
    class StatementWrapper {
        private $conn;
        private $sql;
        private $params = [];
        private $types = '';
        private $result = null;
        public $error = null;
        public $insert_id = 0;
        
        public function __construct($connection, $sql) {
            $this->conn = $connection;
            $this->sql = $sql;
        }
        
        public function bind_param($types, ...$params) {
            $this->types = $types;
            $this->params = $params;
            return true;
        }
        
        public function execute() {
            // Replace ? placeholders with $1, $2, etc for PostgreSQL
            $sql = $this->sql;
            $count = 1;
            $sql = preg_replace_callback('/\?/', function($matches) use (&$count) {
                return '$' . $count++;
            }, $sql);
            
            // Execute with parameters
            if (!empty($this->params)) {
                $result = pg_query_params($this->conn, $sql, $this->params);
            } else {
                $result = pg_query($this->conn, $sql);
            }
            
            if (!$result) {
                $this->error = pg_last_error($this->conn);
                error_log("Statement execution failed: " . $this->error);
                return false;
            }
            
            $this->result = $result;
            
            // Capture insert_id for INSERT queries
            if (stripos($this->sql, 'INSERT INTO') !== false) {
                $oid_result = pg_query($this->conn, "SELECT lastval()");
                if ($oid_result) {
                    $row = pg_fetch_row($oid_result);
                    $this->insert_id = intval($row[0]);
                }
            }
            
            return true;
        }
        
        public function get_result() {
            if (isset($this->result)) {
                return new ResultWrapper($this->result, 'pgsql');
            }
            return false;
        }
        
        public function close() {
            if (isset($this->result)) {
                pg_free_result($this->result);
            }
        }
    }
    
    class ResultWrapper {
        private $result;
        private $type;
        public $num_rows;
        
        public function __construct($result, $type) {
            $this->result = $result;
            $this->type = $type;
            $this->num_rows = pg_num_rows($result);
        }
        
        public function fetch_assoc() {
            return pg_fetch_assoc($this->result);
        }
        
        public function fetch_all($mode = PGSQL_ASSOC) {
            return pg_fetch_all($this->result);
        }
        
        public function free() {
            pg_free_result($this->result);
        }
    }
    
    $database = new DatabaseWrapper($pg_conn);
    
} else {
    // LOCALHOST / MYSQL
    $servername = getenv('DB_HOST') ?: "localhost";
    $username = getenv('DB_USERNAME') ?: "root";  
    $password = getenv('DB_PASSWORD') ?: ""; 
    $dbname = getenv('DB_NAME') ?: "edoc";
    $port = getenv('DB_PORT') ?: 3306;
    
    // Create MySQL connection
    $database = new mysqli($servername, $username, $password, $dbname, $port);
    
    // Check connection
    if ($database->connect_error) {
        $error_msg = "MySQL Connection Failed: " . $database->connect_error;
        error_log($error_msg);
        die("Database connection failed. Please check your configuration.");
    }
    
    // Set charset to UTF-8 to avoid encoding issues
    $database->set_charset("utf8mb4");
    
    // Add columnExists method to mysqli for compatibility
    if (!method_exists($database, 'columnExists')) {
        // Create anonymous class extending mysqli to add columnExists method
        $database = new class($servername, $username, $password, $dbname, $port) extends mysqli {
            public function columnExists($table, $column) {
                $result = $this->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
                return ($result && $result->num_rows > 0);
            }
        };
        $database->set_charset("utf8mb4");
    }
}
?>

