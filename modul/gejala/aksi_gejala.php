<?php
session_start();

// Periksa sesi
if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('Location: index.php');
    exit();
}

include "../../config/koneksi.php";

// Pastikan koneksi berhasil
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$module = isset($_GET['module']) ? $_GET['module'] : '';
$act = isset($_GET['act']) ? $_GET['act'] : '';

// Hapus gejala
if ($module == 'gejala' && $act == 'hapus') {
    if (isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        mysqli_query($conn, "DELETE FROM gejala WHERE kode_gejala='$id'");
    }
    header('Location: ../../index.php?module=' . $module);
}

// Input gejala
elseif ($module == 'gejala' && $act == 'input') {
    $nama_gejala = isset($_POST['nama_gejala']) ? mysqli_real_escape_string($conn, $_POST['nama_gejala']) : '';
    if (!empty($nama_gejala)) {
        mysqli_query($conn, "INSERT INTO gejala (nama_gejala) VALUES ('$nama_gejala')");
    }
    header('Location: ../../index.php?module=' . $module);
}

// Update gejala
elseif ($module == 'gejala' && $act == 'update') {
    $nama_gejala = isset($_POST['nama_gejala']) ? mysqli_real_escape_string($conn, $_POST['nama_gejala']) : '';
    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';
    if (!empty($nama_gejala) && !empty($id)) {
        mysqli_query($conn, "UPDATE gejala SET nama_gejala='$nama_gejala' WHERE kode_gejala='$id'");
    }
    header('Location: ../../index.php?module=' . $module);
}
?>
