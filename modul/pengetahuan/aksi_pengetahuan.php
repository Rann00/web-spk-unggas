<?php
session_start();
include "../../config/koneksi.php";

if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('Location: ../../index.php');
    exit();
} else {
    $module = isset($_GET['module']) ? $_GET['module'] : '';
    $act = isset($_GET['act']) ? $_GET['act'] : '';

    // Hapus pengetahuan
    if ($module == 'pengetahuan' && $act == 'hapus') {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        mysqli_query($conn, "DELETE FROM basis_pengetahuan WHERE kode_pengetahuan='$id'");
        header('Location: ../../index.php?module=' . $module);
        exit();
    }

    // Input pengetahuan
    elseif ($module == 'pengetahuan' && $act == 'input') {
        $kode_penyakit = mysqli_real_escape_string($conn, $_POST['kode_penyakit']);
        $kode_gejala = mysqli_real_escape_string($conn, $_POST['kode_gejala']);
        $mb = mysqli_real_escape_string($conn, $_POST['mb']);
        $md = mysqli_real_escape_string($conn, $_POST['md']);

        mysqli_query($conn, "INSERT INTO basis_pengetahuan (kode_penyakit, kode_gejala, mb, md) VALUES ('$kode_penyakit', '$kode_gejala', '$mb', '$md')");
        header('Location: ../../index.php?module=' . $module);
        exit();
    }

    // Update pengetahuan
    elseif ($module == 'pengetahuan' && $act == 'update') {
        $kode_penyakit = mysqli_real_escape_string($conn, $_POST['kode_penyakit']);
        $kode_gejala = mysqli_real_escape_string($conn, $_POST['kode_gejala']);
        $mb = mysqli_real_escape_string($conn, $_POST['mb']);
        $md = mysqli_real_escape_string($conn, $_POST['md']);
        $id = mysqli_real_escape_string($conn, $_POST['id']);

        mysqli_query($conn, "UPDATE basis_pengetahuan SET
            kode_penyakit = '$kode_penyakit',
            kode_gejala = '$kode_gejala',
            mb = '$mb',
            md = '$md'
            WHERE kode_pengetahuan = '$id'");
        header('Location: ../../index.php?module=' . $module);
        exit();
    }
}
?>
