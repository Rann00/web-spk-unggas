<title>Ubah Password - Chirexs 1.0</title>
<?php
session_start();
if (isset($_SESSION['username']) && isset($_SESSION['password']) && $_SESSION['username'] != "" && $_SESSION['password'] != "") {
    switch ($_GET['act']) {
        default:
            echo "<form method='post' action='?module=password&act=updatepassword'>
                <table class='table table-bordered'>
                <br><tr><td width=220>Masukkan password lama</td><td><input class='form-control' autocomplete='off' placeholder='Ketik password lama...' type='password' name='oldPass' /></td></tr>
                <br><tr><td>Masukkan password baru</td><td><input class='form-control' autocomplete='off' placeholder='Ketik password baru...' type='password' name='newPass1' /></td></tr>
                <br><tr><td>Masukkan kembali password baru</td><td><input class='form-control' autocomplete='off' placeholder='Ulangi password baru...' type='password' name='newPass2' /></td></tr>
                <tr><td></td><td>
                <input class='btn btn-success' type=submit name=submit title='Simpan' alt='Simpan' value='Simpan' />
                <input type='hidden' name='pass' value='" . htmlspecialchars($_SESSION['password'], ENT_QUOTES, 'UTF-8') . "'>
                <input type='hidden' name='nama' value='" . htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') . "'></td></tr>
                </table>        
                </form>";
            break;

        case "updatepassword":
            include "config/koneksi.php";
            $user = mysqli_real_escape_string($conn, $_POST['nama']);
            $passwordlama = mysqli_real_escape_string($conn, $_POST['oldPass']);
            $passwordbaru1 = mysqli_real_escape_string($conn, $_POST['newPass1']);
            $passwordbaru2 = mysqli_real_escape_string($conn, $_POST['newPass2']);

            // Validasi input
            if (empty($passwordlama) || empty($passwordbaru1) || empty($passwordbaru2)) {
                echo "<h2><a href='#'></a></h2> Semua bidang harus diisi";
                break;
            }

            $query = "SELECT * FROM admin WHERE username = '$user'";
            $hasil = mysqli_query($conn, $query);
            $data = mysqli_fetch_array($hasil);

            if ($data && $data['password'] == md5($passwordlama)) {
                if ($passwordbaru1 == $passwordbaru2) {
                    $passwordbaruenkrip = md5($passwordbaru1);
                    $query = "UPDATE admin SET password = '$passwordbaruenkrip' WHERE username = '$user'";
                    $hasil = mysqli_query($conn, $query);

                    if ($hasil) {
                        echo "<h2><a href='#'></a></h2>Password berhasil diubah";
                    } else {
                        echo "<h2><a href='#'></a></h2>Terjadi kesalahan saat mengubah password";
                    }
                } else {
                    echo "<h2><a href='#'></a></h2>Password baru Anda tidak sama";
                }
            } else {
                echo "<h2><a href='#'></a></h2>Password lama Anda salah";
            }
            break;
    }
} else {
    echo "<h2><a href='#'>Akses Ditolak</a></h2>
    <br>
    <strong>Anda harus login untuk dapat mengakses menu ini!</strong><br><br>
    <input type=button value='   Klik Disini   ' onclick=location.href='./'><br><br><br><br>";
}
?>
