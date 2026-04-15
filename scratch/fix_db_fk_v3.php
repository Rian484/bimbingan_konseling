<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// 1. Drop existing FKs if they exist (just in case)
mysqli_query($db, "ALTER TABLE jadwal_konseling DROP FOREIGN KEY jadwal_konseling_ibfk_2");
mysqli_query($db, "ALTER TABLE jadwal_konseling DROP FOREIGN KEY jadwal_konseling_ibfk_3");

// 2. Modify admin_id to match admins.id (int 10 unsigned)
$sql = "ALTER TABLE jadwal_konseling MODIFY admin_id INT(10) UNSIGNED NULL DEFAULT NULL";
if (mysqli_query($db, $sql)) {
    echo "admin_id updated to int(10) unsigned successfully.\n";
} else {
    echo "Error updating admin_id: " . mysqli_error($db) . "\n";
}

// 3. Modify guru_id to match guru.id (int 10 unsigned)
$sql = "ALTER TABLE jadwal_konseling MODIFY guru_id INT(10) UNSIGNED NULL DEFAULT NULL";
if (mysqli_query($db, $sql)) {
    echo "guru_id updated to int(10) unsigned successfully.\n";
} else {
    echo "Error updating guru_id: " . mysqli_error($db) . "\n";
}

// 4. Add back the FK for admin_id
$sql = "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_2 FOREIGN KEY (admin_id) REFERENCES admins (id) ON DELETE CASCADE";
if (mysqli_query($db, $sql)) {
    echo "Foreign key for admin_id restored successfully.\n";
} else {
    echo "Error restoring FK for admin_id: " . mysqli_error($db) . "\n";
}

// 5. Add FK for guru_id
$sql = "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_3 FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE CASCADE";
if (mysqli_query($db, $sql)) {
    echo "Foreign key for guru_id added successfully.\n";
} else {
    echo "Error adding FK for guru_id: " . mysqli_error($db) . "\n";
}

mysqli_close($db);
