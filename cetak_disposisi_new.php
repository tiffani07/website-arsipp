<?php
    //cek session - jika belum ada session, baru start
    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }

    //Include config dan functions
    require_once 'include/config.php';
    require_once 'include/functions.php';
    
    //Koneksi database
    $config = conn($host, $username, $password, $database);

    //cek session login
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {
        
        $id_surat = isset($_REQUEST['id_surat']) ? $_REQUEST['id_surat'] : '';
        
        if(empty($id_surat)){
            echo '<script language="javascript">window.location.href="./admin.php?page=disp";</script>';
            die();
        }
        
        //Ambil data surat masuk
        $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
        $row = mysqli_fetch_array($query);
        
        //Ambil data disposisi
        $query_disp = mysqli_query($config, "SELECT * FROM tbl_disposisi WHERE id_surat='$id_surat'");
        
        //Ambil data instansi untuk kop surat
        $query_instansi = mysqli_query($config, "SELECT * FROM tbl_instansi LIMIT 1");
        $instansi = mysqli_fetch_array($query_instansi);
        
        //Fungsi bulan Indonesia
        function bulanIndonesia($bulan) {
            $namaBulan = array(
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            );
            return $namaBulan[$bulan];
        }
        
        //Fungsi bulan Romawi
        function bulanRomawi($bulan) {
            $romawi = array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII');
            return $romawi[(int)$bulan - 1];
        }
        
        //Format tanggal Indonesia
        $tgl_surat = !empty($row['tgl_surat']) ? $row['tgl_surat'] : '';
        $tgl_diterima = !empty($row['tgl_diterima']) ? $row['tgl_diterima'] : '';
        $tgl_acc = !empty($row['tgl_acc']) ? $row['tgl_acc'] : '';
        
        if($tgl_surat) {
            $ex_surat = explode('-', $tgl_surat);
            $tgl_surat_indo = $ex_surat[2] . ' ' . bulanIndonesia($ex_surat[1]) . ' ' . $ex_surat[0];
        } else {
            $tgl_surat_indo = '-';
        }
        
        if($tgl_diterima) {
            $ex_diterima = explode('-', $tgl_diterima);
            $tgl_diterima_indo = $ex_diterima[2] . ' ' . bulanIndonesia($ex_diterima[1]) . ' ' . $ex_diterima[0];
        } else {
            $tgl_diterima_indo = '-';
        }
        
        if($tgl_acc) {
            $ex_acc = explode('-', date('Y-m-d', strtotime($tgl_acc)));
            $jam_acc = date('H:i', strtotime($tgl_acc));
            $tgl_acc_indo = $ex_acc[2] . ' ' . bulanIndonesia($ex_acc[1]) . ' ' . $ex_acc[0] . ' ' . $jam_acc;
        } else {
            $tgl_acc_indo = '-';
        }
        
        // Status
        if($row['status_acc'] == 1){
            $status_respon = 'MENUNGGU RESPON';
        } elseif($row['status_acc'] == 2){
            $status_respon = 'DISETUJUI (ACC)';
        } elseif($row['status_acc'] == 3){
            $status_respon = 'DITOLAK';
        } else {
            $status_respon = 'BELUM DIKIRIM';
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cetak Disposisi - <?php echo $row['no_surat']; ?></title>
    <style>
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
            .page-break { page-break-after: always; }
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            margin: 20px;
        }
        .kop-surat {
            text-align: left;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .kop-surat img {
            height: 70px;
            float: right;
            margin-left: 15px;
        }
        .kop-surat .alamat {
            font-size: 13pt;
        }
        .judul {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 20px 0;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 3px;
            vertical-align: top;
        }
        .info-table .label {
            width: 160px;
        }
        
        /* Status Respon - sebelum kotak */
        .status-box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
            background: #f9f9f9;
        }
        .status-box table td {
            padding: 2px 5px;
        }
        
        /* Kotak Disposisi */
        .disposisi-box {
            border: 1px solid #000;
            min-height: 120px;
            padding: 15px;
            margin-bottom: 30px;
        }
        
        .ttd-box {
            width: 100%;
            margin-top: 40px;
        }
        .ttd-box td {
            text-align: center;
            padding: 20px;
        }
        .btn-back {
            background: #1976d2;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Tombol Kembali (tidak muncul saat print) -->
<div class="no-print">
    <a href="?page=disp" class="btn-back" onclick="window.print(); return false;">🖨️ Print</a>
    <a href="?page=disp" class="btn-back" style="background: #666;">← Kembali</a>
</div>

<!-- Kop Surat -->
<div class="kop-surat">
    <table style="width: 100%;">
        <tr>
            <td style="width: 80px; vertical-align: top;">
                <?php if(!empty($instansi['logo'])){ ?>
                    <img src="./upload/<?php echo $instansi['logo']; ?>" alt="Logo" style="height: 90px;">
                <?php } else { ?>
                    <img src="./asset/img/logo.png" alt="Logo" style="height: 90px;">
                <?php } ?>
            </td>
            <td style="vertical-align: top; text-align: left;">
                <div class="alamat">
                    <strong><span style="color: #1a237e; font-size: 14pt;">PONDOK PESANTREN</span></strong><br>
                    <strong><span style="color: #1a237e; font-size: 14pt;">ANNUQAYAH LATEE II</span></strong><br>
                    <span style="color: #1a237e; font-size: 12pt;">Sekretariat: Jl. Toko Abadi Jaya Pondok Pesantren Annuqayah Latee II Guluk-Guluk Sumenep 69463</span><br>
                    <span style="color: #1a237e; font-size: 12pt;">E_mail: eldejaya@gmail.com. Hp.085232583082/085336577854</span>
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- Judul -->
<div class="judul">LEMBAR MEMO/NOTA DISPOSISI</div>

<!-- Info Surat -->
<table class="info-table">
    <tr>
        <td class="label">No. Agenda</td>
        <td>: <?php 
            // Format: no_agenda/Pngrs./P2AL II/BulanRomawi/Tahun
            $no_agenda = $row['no_agenda'];
            $bulan_romawi = '';
            $tahun = '';
            if(!empty($row['tgl_surat'])){
                $ex_tgl = explode('-', $row['tgl_surat']);
                $bulan_romawi = bulanRomawi($ex_tgl[1]);
                $tahun = $ex_tgl[0];
            }
            echo $no_agenda . '/Pngrs./P2AL II/' . $bulan_romawi . '/' . $tahun;
        ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Respon</td>
        <td>: <?php echo $tgl_acc_indo; ?></td>
    </tr>
    <tr>
        <td colspan="2"><br></td>
    </tr>
    <tr>
        <td class="label">Dari (Pengirim)</td>
        <td>: <?php echo $row['asal_surat']; ?></td>
    </tr>
    <tr>
        <td class="label">Tertanggal</td>
        <td>: <?php echo $tgl_surat_indo; ?></td>
    </tr>
    <tr>
        <td class="label">Nomor</td>
        <td>: <?php echo $row['no_surat']; ?></td>
    </tr>
    <tr>
        <td class="label">Perihal</td>
        <td>: <?php echo $row['isi']; ?></td>
    </tr>
</table>

<!-- Hapus Status Respon box -->

<!-- Disposisi -->
<div class="disposisi-box">
    <strong>Memo/Nota Disposisi Dewan Pengasuh:</strong>
    <br>
    <?php
    if(mysqli_num_rows($query_disp) > 0){
        while($disp = mysqli_fetch_array($query_disp)){
            echo '<strong>Tujuan:</strong> '.$disp['tujuan'].'<br>';
            echo '<strong>Isi:</strong> '.$disp['isi_disposisi'].'<br>';
            echo '<strong>Sifat:</strong> '.$disp['sifat'].' | <strong>Batas Waktu:</strong> '.$disp['batas_waktu'].'<br>';
            if(!empty($disp['catatan'])){
                echo '<strong>Catatan:</strong> '.$disp['catatan'].'<br>';
            }
            if(!empty($disp['jarak'])){
                echo '<strong>Jarak:</strong> '.$disp['jarak'].'<br>';
            }
            echo '<hr>';
        }
    }
    ?>
    <br>
    <strong>Status:</strong> 
    <?php 
    if($row['status_acc'] == 2){
        echo '<span style="color: green; font-weight: bold;">DISETUJUI (ACC)</span>';
    } elseif($row['status_acc'] == 3){
        echo '<span style="color: red; font-weight: bold;">DITOLAK</span>';
    } elseif($row['status_acc'] == 1){
        echo '<span style="color: orange; font-weight: bold;">MENUNGGU RESPON</span>';
    } else {
        echo '<span style="color: gray;">BELUM DIKIRIM</span>';
    }
    ?>
    <br>
    <strong>Catatan Pengasuh:</strong> <?php echo !empty($row['catatan_pengasuh']) ? $row['catatan_pengasuh'] : '-'; ?>
</div>

<!-- Tanda Tangan -->
<table class="ttd-box">
    <tr>
        <td style="width: 100%; text-align: center;">
            <p>Guluk-Guluk, <?php echo date('d').' '.bulanIndonesia(date('m')).' '.date('Y'); ?></p>
            <p>Dewan Pengasuh</p>
            <br><br>
            <p>_________________________</p>
        </td>
    </tr>
</table>

</body>
</html>

<?php
    }
?>
