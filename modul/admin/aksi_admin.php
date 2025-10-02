<?php

session_start();
if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('location:index.php');
    exit();
} else {
    include "../../config/koneksi.php";

    $module = isset($_GET['module']) ? mysqli_real_escape_string($conn, $_GET['module']) : '';
    $act = isset($_GET['act']) ? mysqli_real_escape_string($conn, $_GET['act']) : '';

    // Hapus admin
    if ($module == 'admin' && $act == 'hapus') {
        $id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
        $query = "DELETE FROM admin WHERE username='$id'";
        if (mysqli_query($conn, $query)) {
            header('location:../../index.php?module=' . $module);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Input admin
    elseif ($module == 'admin' && $act == 'input') {
        $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
        $nama_lengkap = isset($_POST['nama_lengkap']) ? mysqli_real_escape_string($conn, $_POST['nama_lengkap']) : '';
        $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';
        $pass = md5($password);
        $query = "INSERT INTO admin (username, password, nama_lengkap) VALUES ('$username', '$pass', '$nama_lengkap')";
        if (mysqli_query($conn, $query)) {
            header('location:../../index.php?module=' . $module);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

    // Update admin
    elseif ($module == 'admin' && $act == 'update') {
        $username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
        $nama_lengkap = isset($_POST['nama_lengkap']) ? mysqli_real_escape_string($conn, $_POST['nama_lengkap']) : '';
        $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';
        $query = "UPDATE admin SET username='$username', nama_lengkap='$nama_lengkap' WHERE username='$id'";
        if (mysqli_query($conn, $query)) {
            header('location:../../index.php?module=' . $module);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
