<?php
/**
 * Database Connection Test
 * File untuk test koneksi database dan troubleshooting
 */

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'permintaan_lab';

echo "<h2>🔍 Database Connection Test</h2>";
echo "<hr>";

// Test 1: Check if MySQL extension is loaded
echo "<h3>1. PHP MySQL Extension Check</h3>";
if (extension_loaded('mysqli')) {
    echo "✅ <span style='color: green;'>MySQLi extension is loaded</span><br>";
} else {
    echo "❌ <span style='color: red;'>MySQLi extension is NOT loaded</span><br>";
    echo "<strong>Solution:</strong> Enable mysqli extension in php.ini<br>";
}

// Test 2: Try to connect to MySQL server (without database)
echo "<h3>2. MySQL Server Connection Test</h3>";
try {
    $test_conn = new mysqli($db_host, $db_username, $db_password);
    if ($test_conn->connect_error) {
        throw new Exception($test_conn->connect_error);
    }
    echo "✅ <span style='color: green;'>Successfully connected to MySQL server</span><br>";
    echo "Server info: " . $test_conn->server_info . "<br>";
    
    // Test 3: Check if database exists
    echo "<h3>3. Database Existence Check</h3>";
    $db_check = $test_conn->query("SHOW DATABASES LIKE '$db_name'");
    if ($db_check && $db_check->num_rows > 0) {
        echo "✅ <span style='color: green;'>Database '$db_name' exists</span><br>";
        
        // Test 4: Connect to specific database
        echo "<h3>4. Database Connection Test</h3>";
        $test_conn->select_db($db_name);
        if ($test_conn->error) {
            echo "❌ <span style='color: red;'>Cannot select database: " . $test_conn->error . "</span><br>";
        } else {
            echo "✅ <span style='color: green;'>Successfully connected to database '$db_name'</span><br>";
            
            // Test 5: Check tables
            echo "<h3>5. Tables Check</h3>";
            $tables_result = $test_conn->query("SHOW TABLES");
            if ($tables_result && $tables_result->num_rows > 0) {
                echo "✅ <span style='color: green;'>Found " . $tables_result->num_rows . " table(s):</span><br>";
                echo "<ul>";
                while ($row = $tables_result->fetch_array()) {
                    echo "<li>" . $row[0] . "</li>";
                }
                echo "</ul>";
                
                // Test 6: Check permintaan_lab table structure
                echo "<h3>6. Main Table Structure Check</h3>";
                $structure_result = $test_conn->query("DESCRIBE permintaan_lab");
                if ($structure_result) {
                    echo "✅ <span style='color: green;'>Table 'permintaan_lab' structure:</span><br>";
                    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
                    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                    while ($row = $structure_result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['Field'] . "</td>";
                        echo "<td>" . $row['Type'] . "</td>";
                        echo "<td>" . $row['Null'] . "</td>";
                        echo "<td>" . $row['Key'] . "</td>";
                        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "❌ <span style='color: red;'>Table 'permintaan_lab' not found or error: " . $test_conn->error . "</span><br>";
                }
                
                // Test 7: Count records
                echo "<h3>7. Data Count Check</h3>";
                $count_result = $test_conn->query("SELECT COUNT(*) as total FROM permintaan_lab");
                if ($count_result) {
                    $count = $count_result->fetch_assoc()['total'];
                    echo "✅ <span style='color: green;'>Total records in permintaan_lab: $count</span><br>";
                } else {
                    echo "❌ <span style='color: red;'>Cannot count records: " . $test_conn->error . "</span><br>";
                }
                
            } else {
                echo "❌ <span style='color: red;'>No tables found in database</span><br>";
                echo "<strong>Solution:</strong> Import database.sql file<br>";
            }
        }
        
    } else {
        echo "❌ <span style='color: red;'>Database '$db_name' does NOT exist</span><br>";
        echo "<strong>Solution:</strong> Create database and import database.sql<br>";
        
        // Offer to create database
        echo "<h3>🔧 Auto-fix: Create Database</h3>";
        echo "<form method='post' style='margin: 10px 0;'>";
        echo "<button type='submit' name='create_db' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Create Database '$db_name'</button>";
        echo "</form>";
        
        if (isset($_POST['create_db'])) {
            if ($test_conn->query("CREATE DATABASE $db_name")) {
                echo "✅ <span style='color: green;'>Database '$db_name' created successfully!</span><br>";
                echo "<strong>Next step:</strong> Import database.sql file<br>";
            } else {
                echo "❌ <span style='color: red;'>Failed to create database: " . $test_conn->error . "</span><br>";
            }
        }
    }
    
    $test_conn->close();
    
} catch (Exception $e) {
    echo "❌ <span style='color: red;'>Cannot connect to MySQL server</span><br>";
    echo "<strong>Error:</strong> " . $e->getMessage() . "<br>";
    echo "<h3>🔧 Troubleshooting Steps:</h3>";
    echo "<ol>";
    echo "<li><strong>Check XAMPP:</strong> Make sure XAMPP is running and MySQL service is started</li>";
    echo "<li><strong>Check Port:</strong> Default MySQL port is 3306, make sure it's not blocked</li>";
    echo "<li><strong>Check Configuration:</strong> Verify database credentials in config/conn.php</li>";
    echo "<li><strong>Restart Services:</strong> Try restarting XAMPP MySQL service</li>";
    echo "<li><strong>Check Firewall:</strong> Make sure Windows Firewall is not blocking MySQL</li>";
    echo "</ol>";
}

// Additional system info
echo "<h3>8. System Information</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Operating System: " . php_uname() . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";

echo "<hr>";
echo "<h3>🔗 Quick Actions</h3>";
echo "<a href='home.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Back to Home</a>";
echo "<a href='test_database.php' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Refresh Test</a>";

if (file_exists('database.sql')) {
    echo "<a href='import_database.php' style='background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Import Database</a>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f8f9fa;
}
h2, h3 {
    color: #333;
}
table {
    background: white;
}
th {
    background: #007bff;
    color: white;
    padding: 8px;
}
td {
    padding: 8px;
}
</style>
