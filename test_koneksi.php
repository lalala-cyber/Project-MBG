<?php
include 'config/koneksi.php';
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi berhasil!";
}
if ($result = mysqli_query($conn, "SHOW TABLES")) {
    echo "\nTabel yang ada:\n";
    while ($row = mysqli_fetch_array($result)) {
        echo $row[0] . "\n";
    }
} else {
    echo "\nError query: " . mysqli_error($conn);
}
mysqli_close($conn);
?>

