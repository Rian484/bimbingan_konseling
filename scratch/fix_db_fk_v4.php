<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// Helper to ignore errors
function q($db, $sql) {
    if (mysqli_query($db, $sql)) {
        echo "Success: $sql\n";
    } else {
        echo "Note: " . mysqli_error($db) . "\n";
    }
}

// 1. Drop existing FKs (ignore errors if not exists)
q($db, "ALTER TABLE jadwal_konseling DROP FOREIGN KEY jadwal_konseling_ibfk_2");
q($db, "ALTER TABLE jadwal_konseling DROP FOREIGN KEY jadwal_konseling_ibfk_3");

// 2. Modify columns to match unsigned int(10)
q($db, "ALTER TABLE jadwal_konseling MODIFY admin_id INT(10) UNSIGNED NULL DEFAULT NULL");
q($db, "ALTER TABLE jadwal_konseling MODIFY guru_id INT(10) UNSIGNED NULL DEFAULT NULL");

// 3. Add FKs back
q($db, "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_2 FOREIGN KEY (admin_id) REFERENCES admins (id) ON DELETE CASCADE");
q($db, "ALTER TABLE jadwal_konseling ADD CONSTRAINT jadwal_konseling_ibfk_3 FOREIGN KEY (guru_id) REFERENCES guru (id) ON DELETE CASCADE");

mysqli_close($db);
