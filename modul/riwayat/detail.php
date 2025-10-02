<title>Detail Riwayat - Chirexs 1.0</title>
<?php
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $arcolor = array('#ffffff', '#cc66ff', '#019AFF', '#00CBFD', '#00FEFE', '#A4F804', '#FFFC00', '#FDCD01', '#FD9A01', '#FB6700');
    date_default_timezone_set("Asia/Jakarta");
    $inptanggal = date('Y-m-d H:i:s');

    $arbobot = array('0', '1', '0.8', '0.6', '0.4', '-0.2', '-0.4', '-0.6', '-0.8', '-1');
    $argejala = array();

    // Pastikan input POST 'kondisi' ada dan bukan kosong
    if (isset($_POST['kondisi']) && is_array($_POST['kondisi'])) {
        foreach ($_POST['kondisi'] as $kondisi) {
            $arkondisi = explode("_", $kondisi);
            if (strlen($kondisi) > 1 && isset($arkondisi[0], $arkondisi[1])) {
                $argejala[$arkondisi[0]] = $arkondisi[1];
            }
        }
    }

    // Gunakan prepared statements untuk keamanan
    $stmt = $conn->prepare("SELECT * FROM kondisi ORDER BY id+0");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($rkondisi = $result->fetch_assoc()) {
        $arkondisitext[$rkondisi['id']] = htmlspecialchars($rkondisi['kondisi']);
    }

    $stmt = $conn->prepare("SELECT * FROM penyakit ORDER BY kode_penyakit+0");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($rpkt = $result->fetch_assoc()) {
        $arpkt[$rpkt['kode_penyakit']] = htmlspecialchars($rpkt['nama_penyakit']);
        $ardpkt[$rpkt['kode_penyakit']] = htmlspecialchars($rpkt['det_penyakit']);
        $arspkt[$rpkt['kode_penyakit']] = htmlspecialchars($rpkt['srn_penyakit']);
        $argpkt[$rpkt['kode_penyakit']] = htmlspecialchars($rpkt['gambar']);
    }

    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM hasil WHERE id_hasil = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($rhasil = $result->fetch_assoc()) {
        $arpenyakit = unserialize($rhasil['penyakit']);
        $argejala = unserialize($rhasil['gejala']);
    }

    $np1 = 0;
    foreach ($arpenyakit as $key1 => $value1) {
        $np1++;
        $idpkt1[$np1] = $key1;
        $vlpkt1[$np1] = $value1;
    }

    echo "<div class='content'>
        <h2 class='text text-primary'>Hasil Diagnosis &nbsp;&nbsp;<button id='print' onClick='window.print();' data-toggle='tooltip' data-placement='right' title='Klik tombol ini untuk mencetak hasil diagnosa'><i class='fa fa-print'></i> Cetak</button></h2>
        <hr><table class='table table-bordered table-striped diagnosa'> 
        <thead>
            <tr>
                <th width='8%'>No</th>
                <th width='10%'>Kode</th>
                <th>Gejala yang dialami (keluhan)</th>
                <th width='20%'>Pilihan</th>
            </tr>
        </thead>
        <tbody>";

    $ig = 0;
    foreach ($argejala as $key => $value) {
        $kondisi = $value;
        $ig++;
        $gejala = $key;
        $stmt = $conn->prepare("SELECT * FROM gejala WHERE kode_gejala = ?");
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        $r4 = $result->fetch_assoc();
        echo '<tr><td>' . $ig . '</td>';
        echo '<td>G' . str_pad(htmlspecialchars($r4['kode_gejala']), 3, '0', STR_PAD_LEFT) . '</td>';
        echo '<td><span class="hasil text text-primary">' . htmlspecialchars($r4['nama_gejala']) . '</span></td>';
        echo '<td><span class="kondisipilih" style="color:' . htmlspecialchars($arcolor[$kondisi]) . '">' . htmlspecialchars($arkondisitext[$kondisi]) . '</span></td></tr>';
    }

    $np = 0;
    foreach ($arpenyakit as $key => $value) {
        $np++;
        $idpkt[$np] = $key;
        $nmpkt[$np] = $arpkt[$key];
        $vlpkt[$np] = $value;
    }

    if (isset($argpkt[$idpkt[1]])) {
        $gambar = 'gambar/penyakit/' . htmlspecialchars($argpkt[$idpkt[1]]);
    } else {
        $gambar = 'gambar/noimage.png';
    }

    echo "</tbody></table>
    <div class='well well-small'>
        <img class='card-img-top img-bordered-sm' style='float:right; margin-left:15px;' src='" . htmlspecialchars($gambar) . "' height='200'>
        <h3>Hasil Diagnosa</h3>
        <div class='callout callout-default'>
            Jenis penyakit yang diderita adalah <b><h3 class='text text-success'>" . htmlspecialchars($nmpkt[1]) . "</b> / " . round($vlpkt[1], 2) . " % (" . round($vlpkt[1], 2) . ")<br></h3>
        </div>
    </div>
    <div class='box box-info box-solid'>
        <div class='box-header with-border'>
            <h3 class='box-title'>Detail</h3>
        </div>
        <div class='box-body'>
            <h4>" . htmlspecialchars($ardpkt[$idpkt[1]]) . "</h4>
        </div>
    </div>
    <div class='box box-warning box-solid'>
        <div class='box-header with-border'>
            <h3 class='box-title'>Saran</h3>
        </div>
        <div class='box-body'>
            <h4>" . htmlspecialchars($arspkt[$idpkt[1]]) . "</h4>
        </div>
    </div>
    <div class='box box-danger box-solid'>
        <div class='box-header with-border'>
            <h3 class='box-title'>Kemungkinan lain:</h3>
        </div>
        <div class='box-body'>";

    for ($ipl = 2; $ipl < count($idpkt); $ipl++) {
        echo "<h4><i class='fa fa-caret-square-o-right'></i> " . htmlspecialchars($nmpkt[$ipl]) . "</b> / " . round($vlpkt[$ipl], 2) . " % (" . round($vlpkt[$ipl], 2) . ")<br></h4>";
    }

    echo "</div></div></div>";
}
?>
