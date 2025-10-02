<?php
session_start();
include "../../config/koneksi.php";

// Menghindari SQL Injection dan XSS dengan validasi dan sanitasi input
$module = isset($_GET['module']) ? mysqli_real_escape_string($conn, $_GET['module']) : '';
$act = isset($_GET['act']) ? mysqli_real_escape_string($conn, $_GET['act']) : '';

// Hapus post
if ($module == 'post' && $act == 'hapus') {
    $id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
    if ($id) {
        mysqli_query($conn, "DELETE FROM post WHERE kode_post='$id'");
    }
    header('Location: ../../index.php?module=' . $module);
    exit();
}

// Input post
elseif ($module == 'post' && $act == 'input') {
    $nama_post = isset($_POST['nama_post']) ? mysqli_real_escape_string($conn, $_POST['nama_post']) : '';
    $det_post = isset($_POST['det_post']) ? mysqli_real_escape_string($conn, $_POST['det_post']) : '';
    $srn_post = isset($_POST['srn_post']) ? mysqli_real_escape_string($conn, $_POST['srn_post']) : '';

    $fileName = $_FILES['gambar']['name'];
    $fileTmpName = $_FILES['gambar']['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($fileExt, $allowedExtensions)) {
        $newFileName = uniqid() . '.' . $fileExt;
        if (move_uploaded_file($fileTmpName, "../../gambar/" . $newFileName)) {
            mysqli_query($conn, "INSERT INTO post (nama_post, det_post, srn_post, gambar) 
                                 VALUES ('$nama_post', '$det_post', '$srn_post', '$newFileName')");
        }
    }

    header("Location: ../../index.php?module=" . $module);
    exit();
}

// Update post
elseif ($module == 'post' && $act == 'update') {
    $nama_post = isset($_POST['nama_post']) ? mysqli_real_escape_string($conn, $_POST['nama_post']) : '';
    $det_post = isset($_POST['det_post']) ? mysqli_real_escape_string($conn, $_POST['det_post']) : '';
    $srn_post = isset($_POST['srn_post']) ? mysqli_real_escape_string($conn, $_POST['srn_post']) : '';
    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';

    $fileName = $_FILES['gambar']['name'];
    $fileTmpName = $_FILES['gambar']['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if ($fileName) {
        if (in_array($fileExt, $allowedExtensions)) {
            $newFileName = uniqid() . '.' . $fileExt;
            if (move_uploaded_file($fileTmpName, "../../gambar/" . $newFileName)) {
                mysqli_query($conn, "UPDATE post SET
                    nama_post = '$nama_post',
                    det_post = '$det_post',
                    srn_post = '$srn_post',
                    gambar = '$newFileName'
                    WHERE kode_post = '$id'");
            }
        }
    } else {
        mysqli_query($conn, "UPDATE post SET
            nama_post = '$nama_post',
            det_post = '$det_post',
            srn_post = '$srn_post'
            WHERE kode_post = '$id'");
    }

    header('Location: ../../index.php?module=' . $module);
    exit();
}
?>
