<?php
// Step 1: Set connection info
$host = 'localhost';    // Your database host
$db   = 'suchi';        // Your database name
$user = 'root';         // Your MySQL username
$pass = '';             // Your MySQL password (empty by default in XAMPP)
$charset = 'utf8mb4';   // Character set for Unicode

// Step 2: Create connection string
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Step 3: Set options for security
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Show detailed error if connection fails
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Fetch data as associative arrays
    PDO::ATTR_EMULATE_PREPARES => false,  // Use real prepared statements
];

// Step 4: Try connecting
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}
?>
