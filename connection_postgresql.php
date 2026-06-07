<?php
/**
 * PostgreSQL Database Connection for Heroku
 * Use this file instead of connection.php when using PostgreSQL
 */

// Load environment variables from .env file if it exists (for local development)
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

// Heroku PostgreSQL connection
// Heroku provides DATABASE_URL in format: postgres://user:pass@host:port/dbname
$database_url = getenv('DATABASE_URL');

if ($database_url) {
    // Parse Heroku DATABASE_URL
    $db = parse_url($database_url);
    
    $host = $db['host'];
    $port = $db['port'];
    $dbname = ltrim($db['path'], '/');
    $username = $db['user'];
    $password = $db['pass'];
} else {
    // Fallback to individual environment variables or defaults
    $host = getenv('DB_HOST') ?: "localhost";
    $port = getenv('DB_PORT') ?: 5432;
    $dbname = getenv('DB_NAME') ?: "edoc";
    $username = getenv('DB_USERNAME') ?: "postgres";
    $password = getenv('DB_PASSWORD') ?: "";
}

// Create PostgreSQL connection string
$conn_string = "host=$host port=$port dbname=$dbname user=$username password=$password sslmode=require";

// Connect to PostgreSQL
$database = pg_connect($conn_string);

// Check connection
if (!$database) {
    $error_msg = "PostgreSQL Connection Failed: " . pg_last_error();
    error_log($error_msg);
    die("Database connection failed. Please check your configuration.");
}

// Set charset to UTF-8
pg_set_client_encoding($database, 'UTF8');

/**
 * Helper function to convert mysqli queries to pg queries
 * This creates a wrapper class to maintain compatibility with existing code
 */
class PostgreSQLWrapper {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    // Execute query and return result
    public function query($sql) {
        // Convert MySQL syntax to PostgreSQL if needed
        $sql = $this->convertSyntax($sql);
        
        $result = pg_query($this->conn, $sql);
        
        if (!$result) {
            error_log("Query failed: " . pg_last_error($this->conn));
            return false;
        }
        
        return new PostgreSQLResult($result);
    }
    
    // Convert MySQL syntax to PostgreSQL
    private function convertSyntax($sql) {
        // Convert LIMIT syntax if needed
        // MySQL: LIMIT offset, count → PostgreSQL: LIMIT count OFFSET offset
        
        // Escape string
        return $sql;
    }
    
    // Escape string for PostgreSQL
    public function real_escape_string($string) {
        return pg_escape_string($this->conn, $string);
    }
    
    // Get connection error
    public function connect_error() {
        return pg_last_error($this->conn);
    }
    
    // Set charset (already done in connection, but kept for compatibility)
    public function set_charset($charset) {
        if ($charset === 'utf8mb4' || $charset === 'utf8') {
            pg_set_client_encoding($this->conn, 'UTF8');
        }
        return true;
    }
}

class PostgreSQLResult {
    private $result;
    public $num_rows;
    
    public function __construct($pg_result) {
        $this->result = $pg_result;
        $this->num_rows = pg_num_rows($pg_result);
    }
    
    // Fetch associative array
    public function fetch_assoc() {
        return pg_fetch_assoc($this->result);
    }
    
    // Fetch all results
    public function fetch_all($mode = PGSQL_ASSOC) {
        return pg_fetch_all($this->result);
    }
    
    // Free result
    public function free() {
        pg_free_result($this->result);
    }
}

// Wrap the connection for compatibility with existing mysqli code
$database = new PostgreSQLWrapper($database);
?>
