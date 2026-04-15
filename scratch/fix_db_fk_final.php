<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// Set types correctly to match the parent tables
mysqli_query($db, "ALTER TABLE jadwal_konseling MODIFY admin_id INT(10) UNSIGNED NULL DEFAULT NULL");
mysqli_query($db, "ALTER TABLE jadwal_konseling MODIFY guru_id INT(10) UNSIGNED NULL DEFAULT NULL");

echo "Data types updated.\n";

// Add FKs
$sql2 = "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_2 FOREIGN KEY (admin_id) REFERENCES admins (id) ON DELETE CASCADE";
if (mysqli_query($db, $sql2)) {
    echo "FK for admin_id added.\n";
} else {
    echo "FK for admin_id error: " . mysqli_error($db) . "\n";
}

$sql3 = "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_3 FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE CASCADE";
if (mysqli_query($db, $sql3)) {
    echo "FK for guru_id added.\n";
} else {
    echo "FK for guru_id error: " . mysqli_error($db) . "\n";
}

mysqli_close($db);
