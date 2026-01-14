<?php
$pdo = new PDO("mysql:host=127.0.0.1;dbname=miniSiakad", "root", "");

// Check if password_changed_at exists
$stmt = $pdo->query("DESCRIBE users");
$columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (in_array('password_changed_at', $columns)) {
    echo "✓ password_changed_at column EXISTS\n";
} else {
    echo "❌ password_changed_at column MISSING\n";
}
?>
