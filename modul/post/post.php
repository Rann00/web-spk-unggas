<title>Post - Chirexs 1.0</title>
<script type="text/javascript">
function Blank_TextField_Validator() {
    if (document.text_form.nama_post.value == "") {
        alert("Nama Post tidak boleh kosong !");
        document.text_form.nama_post.focus();
        return false;
    }
    return true;
}

function Blank_TextField_Validator_Cari() {
    if (document.text_form.keyword.value == "") {
        alert("Isi dulu keyword pencarian !");
        document.text_form.keyword.focus();
        return false;
    }
    return true;
}
</script>
<?php
include "config/fungsi_alert.php";
$aksi = "modul/post/aksi_post.php";
$act = isset($_GET['act']) ? mysqli_real_escape_string($conn, $_GET['act']) : '';
$module = 'post';

switch ($act) {
    // Tampil post
    default:
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $limit = 15;
        
        $tampil = mysqli_query($conn, "SELECT * FROM post ORDER BY kode_post");
        echo "<form method='POST' action='?module=$module' name='text_form' onsubmit='return Blank_TextField_Validator_Cari()'>
          <br><br><table class='table table-bordered'>
          <tr>
            <td>
              <input class='btn bg-olive margin' type='button' name='tambah' value='Tambah Post' onclick=\"window.location.href='post/tambahpost';\">
              <input type='text' name='keyword' style='margin-left: 10px;' placeholder='Ketik dan tekan cari...' class='form-control' value='" . htmlspecialchars($_POST['keyword'] ?? '') . "' />
              <input class='btn bg-olive margin' type='submit' value='   Cari   ' name='Go'>
            </td>
          </tr>
          </table></form>";

        $baris = mysqli_num_rows($tampil);
        if (isset($_POST['Go'])) {
            $keyword = mysqli_real_escape_string($conn, $_POST['keyword']);
            $numrows = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM post WHERE nama_post LIKE '%$keyword%'"));
            if ($numrows > 0) {
                echo "<div class='alert alert-success alert-dismissible'>
                    <h4><i class='icon fa fa-check'></i> Sukses!</h4>
                    Post yang anda cari di temukan.
                </div>";

                $i = 1;
                echo "<table class='table table-bordered' style='overflow-x:auto' cellpadding='0' cellspacing='0'>
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Post</th>
                      <th>Detail Post</th>
                      <th>Saran Post</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>";

                $hasil = mysqli_query($conn, "SELECT * FROM post WHERE nama_post LIKE '%$keyword%'");
                $no = 1;
                $counter = 1;
                while ($r = mysqli_fetch_array($hasil)) {
                    $warna = ($counter % 2 == 0) ? "dark" : "light";
                    echo "<tr class='$warna'>
                        <td align='center'>$no</td>
                        <td>" . htmlspecialchars($r['nama_post']) . "</td>
                        <td>" . htmlspecialchars($r['det_post']) . "</td>
                        <td>" . htmlspecialchars($r['srn_post']) . "</td>
                        <td align='center'>
                            <a type='button' class='btn btn-success margin' href='post/editpost/{$r['kode_post']}'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah </a> &nbsp;
                            <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?', '$aksi?module=$module&act=hapus&id={$r['kode_post']}', '', '', '', 'u', 'n', 'Self', 'Self')\">
                            <i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
                        </td></tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";
            } else {
                echo "<div class='alert alert-danger alert-dismissible'>
                    <h4><i class='icon fa fa-ban'></i> Gagal!</h4>
                    Maaf, Post yang anda cari tidak ditemukan, silahkan inputkan dengan benar dan cari kembali.
                </div>";
            }
        } else {
            if ($baris > 0) {
                echo "<table class='table table-bordered' style='overflow-x:auto' cellpadding='0' cellspacing='0'>
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Post</th>
                      <th>Detail Post</th>
                      <th>Saran Post</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>";

                $hasil = mysqli_query($conn, "SELECT * FROM post ORDER BY kode_post LIMIT $offset, $limit");
                $no = 1 + $offset;
                $counter = 1;
                while ($r = mysqli_fetch_array($hasil)) {
                    $warna = ($counter % 2 == 0) ? "dark" : "light";
                    if (strlen($r['det_post']) > 150) {
                        $r['det_post'] = substr($r['det_post'], 0, 140) . '...';
                    }
                    if (strlen($r['srn_post']) > 150) {
                        $r['srn_post'] = substr($r['srn_post'], 0, 140) . '...';
                    }
                    echo "<tr class='$warna'>
                        <td align='center'>$no</td>
                        <td>" . htmlspecialchars($r['nama_post']) . "</td>
                        <td>" . htmlspecialchars($r['det_post']) . "</td>
                        <td>" . htmlspecialchars($r['srn_post']) . "</td>
                        <td align='center'>
                            <a type='button' class='btn btn-success margin' href='post/editpost/{$r['kode_post']}'><i class='fa fa-pencil-square-o' aria-hidden='true'></i> Ubah </a> &nbsp;
                            <a type='button' class='btn btn-danger margin' href=\"JavaScript: confirmIt('Anda yakin akan menghapusnya ?', '$aksi?module=$module&act=hapus&id={$r['kode_post']}', '', '', '', 'u', 'n', 'Self', 'Self')\">
                            <i class='fa fa-trash-o' aria-hidden='true'></i> Hapus</a>
                        </td></tr>";
                    $no++;
                    $counter++;
                }
                echo "</tbody></table>";

                // Pagination
                echo "<div class='paging'>";
                if ($offset != 0) {
                    $prevoffset = $offset - $limit;
                    echo "<span class='prevnext'><a href='index.php?module=$module&offset=$prevoffset'>Back</a></span>";
                } else {
                    echo "<span class='disabled'>Back</span>";
                }

                $halaman = intval($baris / $limit);
                if ($baris % $limit) {
                    $halaman++;
                }
                for ($i = 1; $i <= $halaman; $i++) {
                    $newoffset = $limit * ($i - 1);
                    if ($offset != $newoffset) {
                        echo "<a href='index.php?module=$module&offset=$newoffset'>$i</a>";
                    } else {
                        echo "<span class='current'>$i</span>";
                    }
                }

                if (!(($offset / $limit) + 1 == $halaman) && $halaman != 1) {
                    $newoffset = $offset + $limit;
                    echo "<span class='prevnext'><a href='index.php?module=$module&offset=$newoffset'>Next</a></span>";
                } else {
                    echo "<span class='disabled'>Next</span>";
                }

                echo "</div>";
            } else {
                echo "<br><b>Data Kosong !</b>";
            }
        }
        break;

    case "tambahpost":
        echo "<form name='text_form' method='POST' action='$aksi?module=$module&act=input' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>
          <br><br><table class='table table-bordered'>
          <tr><td width='120'>Nama Post</td><td><input autocomplete='off' type='text' placeholder='Masukkan post baru...' class='form-control' name='nama_post' size='30'></td></tr>
          <tr><td width='120'>Detail Post</td><td><textarea id='editor1' rows='4' cols='50' class='form-control' name='det_post' placeholder='Masukkan detail post baru...'></textarea></td></tr>
          <tr><td width='120'>Saran Post</td><td><textarea id='editor2' rows='4' cols='50' class='form-control' name='srn_post' placeholder='Masukkan saran post baru...'></textarea></td></tr>
          <tr><td width='120'>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input type='file' class='form-control' name='gambar' required /></td></tr>
          <tr><td></td><td><input class='btn btn-success' type='submit' name='submit' value='Simpan' >
          <input class='btn btn-danger' type='button' name='batal' value='Batal' onclick=\"window.location.href='?module=$module';\"></td></tr>
          </table></form>";
        break;

    case "editpost":
        $id = mysqli_real_escape_string($conn, $_GET['id']);
        $edit = mysqli_query($conn, "SELECT * FROM post WHERE kode_post='$id'");
        $r = mysqli_fetch_array($edit);
        $gambar = $r['gambar'] ? 'gambar/' . htmlspecialchars($r['gambar']) : 'gambar/noimage.png';

        echo "<form name='text_form' method='POST' action='$aksi?module=$module&act=update' onsubmit='return Blank_TextField_Validator()' enctype='multipart/form-data'>
          <input type='hidden' name='id' value='$r[kode_post]'>
          <br><br><table class='table table-bordered'>
          <tr><td width='120'>Nama Post</td><td><input autocomplete='off' type='text' class='form-control' name='nama_post' size='30' value='" . htmlspecialchars($r['nama_post']) . "'></td></tr>
          <tr><td width='120'>Detail Post</td><td><textarea id='editor1' rows='4' cols='50' class='form-control' name='det_post'>" . htmlspecialchars($r['det_post']) . "</textarea></td></tr>
          <tr><td width='120'>Saran Post</td><td><textarea id='editor2' rows='4' cols='50' class='form-control' name='srn_post'>" . htmlspecialchars($r['srn_post']) . "</textarea></td></tr>
          <tr><td width='120'>Gambar Post</td><td>Upload Gambar (Ukuran Maks = 1 MB) : <input id='upload' type='file' class='form-control' name='gambar' /></td></tr>
          <tr><td></td><td><img id='preview' src='$gambar' width='200'></td></tr>
          <tr><td></td><td><input class='btn btn-success' type='submit' name='submit' value='Simpan' >
          <input class='btn btn-danger' type='button' name='batal' value='Batal' onclick=\"window.location.href='?module=$module';\"></td></tr>
          </table></form>";
        break;
}
?>

<script>
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#preview').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

$("#upload").change(function () {
    readURL(this);
});

$(function () {
    CKEDITOR.replace('editor1');
    CKEDITOR.replace('editor2');
});
</script>
