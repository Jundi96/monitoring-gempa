<?php
$conn = mysqli_connect("localhost", "root", "", "db_gempa");

if (!$conn) {
    die("Koneksi gagal");
}

// CEK apakah data dikirim via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['ax'], $_POST['ay'], $_POST['az'], $_POST['total'], $_POST['status'])) {

        $ax     = $_POST['ax'];
        $ay     = $_POST['ay'];
        $az     = $_POST['az'];
        $total  = $_POST['total'];
        $status = $_POST['status'];

        $query = "INSERT INTO data_gempa (ax, ay, az, total, status)
                  VALUES ('$ax','$ay','$az','$total','$status')";

        if (mysqli_query($conn, $query)) {
            echo "OK";
        } else {
            echo "Gagal Simpan";
        }

    } else {
        echo "Data tidak lengkap";
    }

} else {
    echo "Akses ditolak!";
}

mysqli_close($conn);
?> 
