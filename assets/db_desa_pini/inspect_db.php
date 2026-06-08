<?php
require 'koneksi.php';
$res = mysqli_query($conn, 'SHOW TABLES');
while ($row = mysqli_fetch_row($res)) {
    echo '<h3>TABLE: ' . htmlspecialchars($row[0]) . '</h3>';
    echo '<pre>';
    $cols = mysqli_query($conn, 'SHOW COLUMNS FROM `' . $row[0] . '`');
    while ($c = mysqli_fetch_assoc($cols)) {
        echo htmlspecialchars($c['Field']) . ' | ' . htmlspecialchars($c['Type']) . PHP_EOL;
    }
    echo '</pre>';
}
