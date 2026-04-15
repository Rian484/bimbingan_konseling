<?php

// Check current table structure
$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// 1. Add guru_id column to jadwal_konseling
$sql = "ALTER TABLE jadwal_konseling ADD COLUMN guru_id INT(11) NULL DEFAULT NULL AFTER admin_id";
if (mysqli_query($db, $sql)) {
    echo "Column guru_id added successfully.\n";
} else {
    echo "Error adding column: " . mysqli_error($db) . "\n";
}

// 2. Make admin_id nullable so it can be omitted when guru_id is used
$sql = "ALTER TABLE jadwal_konseling MODIFY admin_id INT(11) NULL DEFAULT NULL";
if (mysqli_query($db, $sql)) {
    echo "admin_id updated to nullable successfully.\n";
} else {
    echo "Error updating admin_id: " . mysqli_error($db) . "\n";
}

// 3. Optional: Add foreign key for guru_id
$sql = "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_3 FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE CASCADE";
if (mysqli_query($db, $sql)) {
    echo "Foreign key for guru_id added successfully.\n";
} else {
    echo "Error adding FK for guru_id: " . mysqli_error($db) . "\n";
}

mysqli_close($db);
