<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengetahuan - Chirexs 1.0</title>
    <script type="text/javascript">
    function Blank_TextField_Validator() {
        if (text_form.kode_penyakit.value == "") {
            alert("Pilih dulu penyakit!");
            text_form.kode_penyakit.focus();
            return (false);
        }
        if (text_form.kode_gejala.value == "") {
            alert("Pilih dulu gejala!");
            text_form.kode_gejala.focus();
            return (false);
        }
        if (text_form.mb.value == "") {
            alert("Isi dulu MB!");
            text_form.mb.focus();
            return (false);
        }
        if (text_form.md.value == "") {
            alert("Isi dulu MD!");
            text_form.md.focus();
            return (false);
        }
        return (true);
    }

    function Blank_TextField_Validator_Cari() {
        if (text_form.keyword.value == "") {
            alert("Isi dulu keyword pencarian!");
            text_form.keyword.focus();
            return (false);
        }
        return (true);
    }
    </script>
</head>
<body>
<?php
session_start();
if (!(isset($_SESSION['username']) && isset($_SESSION['password']))) {
    header('Location: index.php');
    exit();
}

include "config/fungsi_alert.php";
include "../../config/koneksi.php";

$aksi = "modul/pengetahuan/aksi_pengetahuan.php";
$act = isset($_GET['act']) ? $_GET['act'] : '';

switch ($act) {
    // Tampil pengetahuan
    default:
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        $limit = 15;

        $tampil = mysqli_query($conn, "SELECT * FROM basis_pengetahuan ORDER BY kode_pengetahuan");
        $baris = mysqli_num_rows($tampil);

        echo "<form method='POST' action='?module=pengetahuan' name='text_form' onsubmit='return Blank_TextField_Validator_Cari()'>
              <br><br>
              <table class='table table-bordered'>
              <tr>
                  <td>
                      <input class='btn bg-olive margin' type='button' name='tambah' value='Tambah Basis Pengetahuan' onclick=\"window.location.href='pengetahuan/tambahpengetahuan';\">
                      <input type='text' name='keyword' style='margin-left: 10px;' placeholder='Ketik dan tekan cari...' class='form-control' value='" . htmlspecialchars($_POST['keyword']) . "' />
                      <input class='btn bg-olive margin' type='submit' value='   Cari   ' name='Go'>
                  </td>
              </tr>
              </table>
              </form>";

        if (isset($_POST['Go'])) {
            $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
            $numrows = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM basis_pengetahuan b JOIN penyakit p ON b.kode_penyakit=p.kode_penyakit WHERE p.nama_penyakit LIKE '%$keyword%'"));

            if ($numrows > 0) {
                echo "<div class='alert alert-success alert-dismissible'>
                      <h4><i class='icon fa fa-check'></i> Sukses!</h4>
                      Pengetahuan yang anda cari ditemukan.
                      </div>";
                
                $i = 1;
                echo "<table class='table table-bordered' style='overflow-x:auto' cellpadding='0' cellspacing='0'>
                      <thead>
                          <tr>
                              <th>No</th>
                              <th>Penyakit</th>
                              <th>Gejala</th>
                              <th>MB</th>
                              <th>MD</th>
                              <th width='21%'>Aksi</th>
                          </tr>
                      </thead>
                      <tbody>";

                $hasil = mysqli_query($conn, "SELECT * FROM basis_pengetahuan b JOIN penyakit p ON b.kode_penyakit=p.kode_penyakit WHERE p.nama_penyakit LIKE '%$keyword%'");
                $no = 1;
                $counter = 1;

                while ($r = mysqli_fetch_array($hasil)) {
                    $warna = ($counter % 2 == 0) ? "dark" : "light";
                    $sql = mysqli_query($conn, "SELECT * FROM gejala WHERE kode_gejala = '$r[kode_gejala]'");
                    $rgejala = mysqli_fetch_array($sql);
                    echo "<tr class='$warna'>
                          <td align='center'>$no</td>
                          <td>$r[nama_penyakit]</td>
                          <td>$rgejala[nama_gejala]</td>
                          <td align='center'>$r[mb]</td>
                          <td align='center'>$r[md]</td>
                          <td align='center'>
                              <a type='button' class='btn btn-success margin' href='pengetahuan/editpengetahuan/$r[kode_pengetahuan]'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah</a> &nbsp;
                              <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya?', '$aksi?module=pengetahuan&act=hapus&id=$r[kode_pengetahuan]', '', '', '', 'u', 'n', 'Self', 'Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
                          </td>
                          </tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";

            } else {
                echo "<div class='alert alert-danger alert-dismissible'>
                      <h4><i class='icon fa fa-ban'></i> Gagal!</h4>
                      Maaf, Pengetahuan yang anda cari tidak ditemukan. Silahkan inputkan dengan benar dan cari kembali.
                      </div>";
            }
        } else {
            if ($baris > 0) {
                echo "<table class='table table-bordered' style='overflow-x:auto' cellpadding='0' cellspacing='0'>
                      <thead>
                          <tr>
                              <th>No</th>
                              <th>Penyakit</th>
                              <th>Gejala</th>
                              <th>MB</th>
                              <th>MD</th>
                              <th width='21%'>Aksi</th>
                          </tr>
                      </thead>
                      <tbody>";

                $hasil = mysqli_query($conn, "SELECT * FROM basis_pengetahuan ORDER BY kode_pengetahuan LIMIT $offset, $limit");
                $no = 1 + $offset;
                $counter = 1;

                while ($r = mysqli_fetch_array($hasil)) {
                    $warna = ($counter % 2 == 0) ? "dark" : "light";
                    $sql = mysqli_query($conn, "SELECT * FROM gejala WHERE kode_gejala = '$r[kode_gejala]'");
                    $rgejala = mysqli_fetch_array($sql);
                    $sql2 = mysqli_query($conn, "SELECT * FROM penyakit WHERE kode_penyakit = '$r[kode_penyakit]'");
                    $rpenyakit = mysqli_fetch_array($sql2);

                    echo "<tr class='$warna'>
                          <td align='center'>$no</td>
                          <td>$rpenyakit[nama_penyakit]</td>
                          <td>$rgejala[nama_gejala]</td>
                          <td align='center'>$r[mb]</td>
                          <td align='center'>$r[md]</td>
                          <td align='center'>
                              <a type='button' class='btn btn-success margin' href='pengetahuan/editpengetahuan/$r[kode_pengetahuan]'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah</a> &nbsp;
                              <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya?', '$aksi?module=pengetahuan&act=hapus&id=$r[kode_pengetahuan]', '', '', '', 'u', 'n', 'Self', 'Self')\" onMouseOver=\"self.status=''; return true\" onMouseOut=\"self.status=''; return true\"><i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
                          </td>
                          </tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";

                if ($baris > $limit) {
                    $prev = $offset - $limit;
                    $next = $offset + $limit;

                    echo "<div class='pagination'>
                          <ul class='pagination'>";
                    if ($prev >= 0) {
                        echo "<li><a href='?module=pengetahuan&offset=$prev'>« Prev</a></li>";
                    }
                    echo "<li><a href='#'>$offset</a></li>";
                    if ($next < $baris) {
                        echo "<li><a href='?module=pengetahuan&offset=$next'>Next »</a></li>";
                    }
                    echo "</ul></div>";
                }
            } else {
                echo "<div class='alert alert-danger alert-dismissible'>
                      <h4><i class='icon fa fa-ban'></i> Gagal!</h4>
                      Data Pengetahuan belum ada.
                      </div>";
            }
        }
        break;

    // Form tambah pengetahuan
    case "tambahpengetahuan":
        echo "<form method='POST' action='$aksi?module=pengetahuan&act=input' name='text_form' onsubmit='return Blank_TextField_Validator()'>
              <br><br>
              <table class='table table-bordered'>
              <tr>
                  <td>Kode Penyakit</td>
                  <td><select name='kode_penyakit' class='form-control' style='width: 400px;'><option value=''>- Pilih Penyakit -</option>";

        $tampil = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit");
        while ($r = mysqli_fetch_array($tampil)) {
            echo "<option value='$r[kode_penyakit]'>$r[nama_penyakit]</option>";
        }

        echo "</select></td></tr>
              <tr>
                  <td>Kode Gejala</td>
                  <td><select name='kode_gejala' class='form-control' style='width: 400px;'><option value=''>- Pilih Gejala -</option>";

        $tampil = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");
        while ($r = mysqli_fetch_array($tampil)) {
            echo "<option value='$r[kode_gejala]'>$r[nama_gejala]</option>";
        }

        echo "</select></td></tr>
              <tr>
                  <td>MB</td>
                  <td><input type='text' name='mb' class='form-control' style='width: 400px;' /></td></tr>
              <tr>
                  <td>MD</td>
                  <td><input type='text' name='md' class='form-control' style='width: 400px;' /></td></tr>
              <tr>
                  <td colspan='2'><input class='btn bg-olive margin' type='submit' value='Simpan'><input type='button' class='btn btn-danger margin' value='Batal' onclick=\"window.location.href='?module=pengetahuan'\"></td>
              </tr>
              </table>
              </form>";
        break;

    // Form edit pengetahuan
    case "editpengetahuan":
        $edit = mysqli_query($conn, "SELECT * FROM basis_pengetahuan WHERE kode_pengetahuan='$_GET[id]'");
        $r = mysqli_fetch_array($edit);

        echo "<form method='POST' action='$aksi?module=pengetahuan&act=update' name='text_form' onsubmit='return Blank_TextField_Validator()'>
              <input type='hidden' name='id' value='$r[kode_pengetahuan]'>
              <br><br>
              <table class='table table-bordered'>
              <tr>
                  <td>Kode Penyakit</td>
                  <td><select name='kode_penyakit' class='form-control' style='width: 400px;'><option value=''>- Pilih Penyakit -</option>";

        $tampil = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit");
        while ($penyakit = mysqli_fetch_array($tampil)) {
            $selected = ($r['kode_penyakit'] == $penyakit['kode_penyakit']) ? 'selected' : '';
            echo "<option value='$penyakit[kode_penyakit]' $selected>$penyakit[nama_penyakit]</option>";
        }

        echo "</select></td></tr>
              <tr>
                  <td>Kode Gejala</td>
                  <td><select name='kode_gejala' class='form-control' style='width: 400px;'><option value=''>- Pilih Gejala -</option>";

        $tampil = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala");
        while ($gejala = mysqli_fetch_array($tampil)) {
            $selected = ($r['kode_gejala'] == $gejala['kode_gejala']) ? 'selected' : '';
            echo "<option value='$gejala[kode_gejala]' $selected>$gejala[nama_gejala]</option>";
        }

        echo "</select></td></tr>
              <tr>
                  <td>MB</td>
                  <td><input type='text' name='mb' class='form-control' style='width: 400px;' value='$r[mb]' /></td></tr>
              <tr>
                  <td>MD</td>
                  <td><input type='text' name='md' class='form-control' style='width: 400px;' value='$r[md]' /></td></tr>
              <tr>
                  <td colspan='2'><input class='btn bg-olive margin' type='submit' value='Update'><input type='button' class='btn btn-danger margin' value='Batal' onclick=\"window.location.href='?module=pengetahuan'\"></td>
              </tr>
              </table>
              </form>";
        break;
}
?>
</body>
</html>
