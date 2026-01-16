<?php
// Run this script from the project root: php scripts/add_columns.php
require __DIR__ . '/../inc/config.php';

$columns = [
    'college_name' => "VARCHAR(255) NOT NULL AFTER password_hash",
    'branch' => "VARCHAR(100) NOT NULL AFTER college_name",
    'document_path' => "VARCHAR(255) DEFAULT NULL AFTER branch",
];

foreach ($columns as $name => $definition) {
    $sql_check = "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'users' AND COLUMN_NAME = :col";
    $stmt = $pdo->prepare($sql_check);
    $stmt->execute(['db' => $db_name, 'col' => $name]);
    $exists = $stmt->fetchColumn() > 0;
    if ($exists) {
        echo "Column '$name' already exists\n";
        continue;
    }

    $alter = "ALTER TABLE users ADD COLUMN $name $definition";
    try {
        $pdo->exec($alter);
        echo "Added column '$name'\n";
    } catch (PDOException $e) {
        echo "Failed to add column '$name': " . $e->getMessage() . "\n";
    }
}

// Print current columns
echo "\nCurrent columns in 'users':\n";
$stmt = $pdo->prepare("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'users' ORDER BY ORDINAL_POSITION");
$stmt->execute(['db' => $db_name]);
$cols = $stmt->fetchAll();
foreach ($cols as $c) {
    echo "{$c['COLUMN_NAME']} | {$c['COLUMN_TYPE']} | {$c['IS_NULLABLE']}\n";
}

echo "\nDone.\n";
