<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// Add category column to chats table
$sql = "ALTER TABLE chats ADD COLUMN category VARCHAR(50) NULL DEFAULT NULL AFTER message";
if (mysqli_query($db, $sql)) {
    echo "Column category added successfully to chats table.\n";
} else {
    echo "Error adding category column: " . mysqli_error($db) . "\n";
}

mysqli_close($db);
