<?php
/**
 * Database Import Tool
 * Tool untuk import database.sql secara otomatis
 */

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'permintaan_lab';

echo "<h2>📥 Database Import Tool</h2>";
echo "<hr>";

if (isset($_POST['import_db'])) {
    echo "<h3>🔄 Importing Database...</h3>";
    
    try {
        // Connect to MySQL server
        $conn = new mysqli($db_host, $db_username, $db_password);
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Create database if not exists
        echo "1. Creating database '$db_name'...<br>";
        $conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
        $conn->select_db($db_name);
        echo "✅ Database ready<br><br>";
        
        // Read SQL file
        if (!file_exists('database.sql')) {
            throw new Exception("database.sql file not found!");
        }
        
        echo "2. Reading database.sql file...<br>";
        $sql_content = file_get_contents('database.sql');
        if (!$sql_content) {
            throw new Exception("Cannot read database.sql file!");
        }
        echo "✅ SQL file loaded<br><br>";
        
        // Split SQL statements
        echo "3. Executing SQL statements...<br>";
        $sql_statements = explode(';', $sql_content);
        $executed = 0;
        $errors = 0;
        
        foreach ($sql_statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement)) {
                if ($conn->query($statement)) {
                    $executed++;
                    echo "✅ Statement executed successfully<br>";
                } else {
                    $errors++;
                    echo "❌ Error: " . $conn->error . "<br>";
                }
            }
        }
        
        echo "<br><strong>Import Summary:</strong><br>";
        echo "✅ Executed: $executed statements<br>";
        if ($errors > 0) {
            echo "❌ Errors: $errors statements<br>";
        }
        
        // Verify import
        echo "<br>4. Verifying import...<br>";
        $tables_result = $conn->query("SHOW TABLES");
        if ($tables_result && $tables_result->num_rows > 0) {
            echo "✅ Found " . $tables_result->num_rows . " table(s):<br>";
            echo "<ul>";
            while ($row = $tables_result->fetch_array()) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
            
            // Check main table
            $count_result = $conn->query("SELECT COUNT(*) as total FROM permintaan_lab");
            if ($count_result) {
                $count = $count_result->fetch_assoc()['total'];
                echo "✅ Records in permintaan_lab: $count<br>";
            }
            
            echo "<br><h3>🎉 Database Import Completed Successfully!</h3>";
            echo "<a href='test_database.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Test Connection</a>";
            echo "<a href='home.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Home</a>";
            
        } else {
            echo "❌ No tables found after import<br>";
        }
        
        $conn->close();
        
    } catch (Exception $e) {
        echo "❌ <span style='color: red;'>Import failed: " . $e->getMessage() . "</span><br>";
    }
    
} else {
    // Show import form
    echo "<h3>📋 Import Instructions</h3>";
    echo "<p>This tool will import the database.sql file and set up the database structure.</p>";
    
    // Check if SQL file exists
    if (file_exists('database.sql')) {
        echo "✅ <span style='color: green;'>database.sql file found</span><br>";
        
        // Show file info
        $file_size = filesize('database.sql');
        $file_date = date('Y-m-d H:i:s', filemtime('database.sql'));
        echo "<strong>File size:</strong> " . number_format($file_size) . " bytes<br>";
        echo "<strong>Last modified:</strong> $file_date<br><br>";
        
        echo "<h3>⚠️ Warning</h3>";
        echo "<p style='color: orange;'>This will overwrite existing data in the database. Make sure you have a backup if needed.</p>";
        
        echo "<form method='post'>";
        echo "<button type='submit' name='import_db' style='background: #dc3545; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>Import Database</button>";
        echo "</form>";
        
    } else {
        echo "❌ <span style='color: red;'>database.sql file not found</span><br>";
        echo "<p>Please make sure the database.sql file is in the same directory as this script.</p>";
        
        echo "<h3>🔧 Manual Steps:</h3>";
        echo "<ol>";
        echo "<li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>";
        echo "<li>Create a new database named 'permintaan_lab'</li>";
        echo "<li>Import the database.sql file</li>";
        echo "<li>Test the connection using the test tool</li>";
        echo "</ol>";
    }
    
    echo "<hr>";
    echo "<h3>🔗 Quick Actions</h3>";
    echo "<a href='test_database.php' style='background: #17a2b8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>Test Database</a>";
    echo "<a href='home.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Back to Home</a>";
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
p {
    line-height: 1.6;
}
ul, ol {
    line-height: 1.8;
}
</style>
