<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

// 1. Drop the existing foreign key constraint
$sql = "ALTER TABLE jadwal_konseling DROP FOREIGN KEY jadwal_konseling_ibfk_2";
if (mysqli_query($db, $sql)) {
    echo "Foreign key constraint dropped successfully.\n";
} else {
    echo "Error dropping FK: " . mysqli_error($db) . " (Might have been dropped already)\n";
}

// 2. Make admin_id nullable
$sql = "ALTER TABLE jadwal_konseling MODIFY admin_id INT(11) NULL DEFAULT NULL";
if (mysqli_query($db, $sql)) {
    echo "admin_id updated to nullable successfully.\n";
} else {
    echo "Error updating admin_id: " . mysqli_error($db) . "\n";
}

// 3. Add guru_id column (if it doesn't exist)
$sql = "SHOW COLUMNS FROM jadwal_konseling LIKE 'guru_id'";
$res = mysqli_query($db, $sql);
if (mysqli_num_rows($res) == 0) {
    $sql = "ALTER TABLE jadwal_konseling ADD COLUMN guru_id INT(11) NULL DEFAULT NULL AFTER admin_id";
    if (mysqli_query($db, $sql)) {
        echo "Column guru_id added successfully.\n";
    } else {
        echo "Error adding guru_id: " . mysqli_error($db) . "\n";
    }
} else {
    echo "Column guru_id already exists.\n";
}

// 4. Add back the FK for admin_id (now nullable)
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
