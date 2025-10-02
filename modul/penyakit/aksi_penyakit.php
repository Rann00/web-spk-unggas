<?php
session_start();

if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('Location: index.php');
    exit();
} else {
    include "../../config/koneksi.php";

    $module = isset($_GET['module']) ? $_GET['module'] : '';
    $act = isset($_GET['act']) ? $_GET['act'] : '';

    // Hapus penyakit
    if ($module == 'penyakit' && $act == 'hapus') {
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        mysqli_query($conn, "DELETE FROM penyakit WHERE kode_penyakit='$id'");
        header('Location: ../../index.php?module=' . $module);
        exit();
    }

    // Input penyakit
    elseif ($module == 'penyakit' && $act == 'input') {
        $nama_penyakit = mysqli_real_escape_string($conn, $_POST['nama_penyakit']);
        $det_penyakit = mysqli_real_escape_string($conn, $_POST['det_penyakit']);
        $srn_penyakit = mysqli_real_escape_string($conn, $_POST['srn_penyakit']);

        $fileName = $_FILES['gambar']['name'];
        if ($fileName) {
            $targetDir = "../../gambar/penyakit/";
            $targetFile = $targetDir . basename($fileName);
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            
            // Cek apakah file gambar valid
            $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
            if (in_array($imageFileType, $allowedTypes) && move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                mysqli_query($conn, "INSERT INTO penyakit(nama_penyakit, det_penyakit, srn_penyakit, gambar) 
                                    VALUES('$nama_penyakit', '$det_penyakit', '$srn_penyakit', '$fileName')");
            } else {
                // Tangani kesalahan upload file
                echo "File upload gagal atau format file tidak diizinkan.";
                exit();
            }
        } else {
            mysqli_query($conn, "INSERT INTO penyakit(nama_penyakit, det_penyakit, srn_penyakit) 
                                VALUES('$nama_penyakit', '$det_penyakit', '$srn_penyakit')");
        }

        header('Location: ../../index.php?module=' . $module);
        exit();
    }

    // Update penyakit
    elseif ($module == 'penyakit' && $act == 'update') {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $nama_penyakit = mysqli_real_escape_string($conn, $_POST['nama_penyakit']);
        $det_penyakit = mysqli_real_escape_string($conn, $_POST['det_penyakit']);
        $srn_penyakit = mysqli_real_escape_string($conn, $_POST['srn_penyakit']);

        $fileName = $_FILES['gambar']['name'];
        if ($fileName) {
            $targetDir = "../../gambar/penyakit/";
            $targetFile = $targetDir . basename($fileName);
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            
            // Cek apakah file gambar valid
            $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
            if (in_array($imageFileType, $allowedTypes) && move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                mysqli_query($conn, "UPDATE penyakit SET
                                    nama_penyakit = '$nama_penyakit',
                                    det_penyakit = '$det_penyakit',
                                    srn_penyakit = '$srn_penyakit',
                                    gambar = '$fileName'
                                    WHERE kode_penyakit = '$id'");
            } else {
                // Tangani kesalahan upload file
                echo "File upload gagal atau format file tidak diizinkan.";
                exit();
            }
        } else {
            mysqli_query($conn, "UPDATE penyakit SET
                                nama_penyakit = '$nama_penyakit',
                                det_penyakit = '$det_penyakit',
                                srn_penyakit = '$srn_penyakit'
                                WHERE kode_penyakit = '$id'");
        }

        header('Location: ../../index.php?module=' . $module);
        exit();
    }
}
?>
