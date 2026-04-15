<?php

$db = mysqli_connect('localhost', 'root', '', 'bimbingan_konseling');
if (!$db) die("Connection failed: " . mysqli_connect_error());

function showSchema($db, $table) {
    echo "Schema for $table:\n";
    $res = mysqli_query($db, "SHOW CREATE TABLE $table");
    $row = mysqli_fetch_array($res);
    echo $row[1] . "\n\n";
}

showSchema($db, 'admins');
showSchema($db, 'guru');
showSchema($db, 'jadwal_konseling');

mysqli_close($db);
