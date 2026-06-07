<?php
/**
 * Debug Connection - For Heroku Troubleshooting
 * Access this file to see connection details and errors
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Heroku Connection Debug</h1>";

echo "<h2>Environment Variables:</h2>";
echo "<pre>";
echo "DATABASE_URL exists: " . (getenv('DATABASE_URL') ? 'YES ✅' : 'NO ❌') . "\n";

if (getenv('DATABASE_URL')) {
    $db = parse_url(getenv('DATABASE_URL'));
    echo "\nDatabase Info:\n";
    echo "- Host: " . ($db['host'] ?? 'N/A') . "\n";
    echo "- Port: " . ($db['port'] ?? 'N/A') . "\n";
    echo "- Database: " . (isset($db['path']) ? ltrim($db['path'], '/') : 'N/A') . "\n";
    echo "- User: " . ($db['user'] ?? 'N/A') . "\n";
    echo "- Password: " . (isset($db['pass']) ? '***' . substr($db['pass'], -4) : 'N/A') . "\n";
}

echo "\nPHP Extensions:\n";
echo "- pgsql: " . (extension_loaded('pgsql') ? 'YES ✅' : 'NO ❌') . "\n";
echo "- mysqli: " . (extension_loaded('mysqli') ? 'YES ✅' : 'NO ❌') . "\n";
echo "</pre>";

echo "<h2>Connection Test:</h2>";
echo "<pre>";

try {
    include('connection.php');
    echo "✅ Connection file loaded successfully\n";
    
    if ($database) {
        echo "✅ Database object created\n";
        
        // Test query
        $result = $database->query("SELECT version()");
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "✅ Query executed successfully\n";
            echo "Database version: " . ($row['version'] ?? 'Unknown') . "\n";
        } else {
            echo "❌ Query failed\n";
        }
    } else {
        echo "❌ Database object not created\n";
    }
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString();
}

echo "</pre>";

echo "<h2>Table Check:</h2>";
echo "<pre>";

try {
    $tables_query = "SELECT tablename FROM pg_tables WHERE schemaname = 'public'";
    $result = $database->query($tables_query);
    
    if ($result && $result->num_rows > 0) {
        echo "Tables found:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- " . $row['tablename'] . "\n";
        }
    } else {
        echo "❌ No tables found or query failed\n";
    }
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

echo "</pre>";

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>If DATABASE_URL is missing: Add PostgreSQL addon in Heroku</li>";
echo "<li>If pgsql extension is missing: Check Heroku buildpack</li>";
echo "<li>If no tables found: Import edoc_postgresql.sql to database</li>";
echo "<li>If connection works: Delete this file for security</li>";
echo "</ol>";
?>
