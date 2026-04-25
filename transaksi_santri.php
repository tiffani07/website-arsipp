<?php
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {
        if(isset($_REQUEST['act'])){
            $act = $_REQUEST['act'];
            if($act == 'add'){
                include "tambah_santri.php";
            } elseif($act == 'del'){
                $id_santri = $_REQUEST['id_santri'];
                $query = mysqli_query($config, "SELECT file FROM tbl_arsip_santri WHERE id_santri = '$id_santri'");
                if(mysqli_num_rows($query) > 0){
                    $row = mysqli_fetch_array($query);
                    if(!empty($row['file']) && file_exists("upload/santri/".$row['file'])){
                        unlink("upload/santri/".$row['file']);
                    }
                }
                $query = mysqli_query($config, "DELETE FROM tbl_arsip_santri WHERE id_santri = '$id_santri'");
                if($query == true){
                    $_SESSION['succDel'] = 'SUKSES! Data santri berhasil dihapus';
                    header("Location: ./admin.php?page=tsa");
                    die();
                }
            } elseif($act == 'download'){
                $id_santri = $_REQUEST['id_santri'];
                $query = mysqli_query($config, "SELECT file FROM tbl_arsip_santri WHERE id_santri = '$id_santri'");
                $row = mysqli_fetch_array($query);
                $file = "upload/santri/".$row['file'];
                if(file_exists($file)){
                    header('Content-Description: File Transfer');
                    header('Content-Type: application/octet-stream');
                    header('Content-Disposition: attachment; filename="'.basename($row['file']).'"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file));
                    readfile($file);
                    exit;
                }
            }
        } else {
            $limit = 10;
            $pg = @$_GET['pg'];
            if(empty($pg)){
                $curr = 0;
                $pg = 1;
            } else {
                $curr = ($pg - 1) * $limit;
            }
?>

<div class="row">
    <div class="col s12">
        <div class="z-depth-1">
            <nav class="secondary-nav">
                <div class="nav-wrapper blue-grey darken-1">
                    <div class="col m7">
                        <ul class="left">
                            <li class="waves-effect waves-light hide-on-small-only"><a href="?page=tsa" class="judul"><i class="material-icons">child_care</i> Arsip Santri Baru</a></li>
                            <li class="waves-effect waves-light">
                                <a href="?page=tsa&act=add"><i class="material-icons md-24">add_circle</i> Tambah Data</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col m5 hide-on-med-and-down">
                        <form method="post" action="?page=tsa">
                            <div class="input-field round-in-box">
                                <input id="search" type="search" name="cari" placeholder="Ketik dan tekan enter..." required>
                                <label for="search"><i class="material-icons md-dark">search</i></label>
                                <input type="submit" name="submit" class="hidden">
                            </div>
                        </form>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>

<?php
    if(isset($_SESSION['succAdd'])){
        echo '<div id="alert-message" class="row">
                <div class="col m12">
                    <div class="card green lighten-5">
                        <div class="card-content notif">
                            <span class="card-title green-text"><i class="material-icons md-36">done</i> '.$_SESSION['succAdd'].'</span>
                        </div>
                    </div>
                </div>
            </div>';
        unset($_SESSION['succAdd']);
    }
    if(isset($_SESSION['succDel'])){
        echo '<div id="alert-message" class="row">
                <div class="col m12">
                    <div class="card green lighten-5">
                        <div class="card-content notif">
                            <span class="card-title green-text"><i class="material-icons md-36">done</i> '.$_SESSION['succDel'].'</span>
                        </div>
                    </div>
                </div>
            </div>';
        unset($_SESSION['succDel']);
    }
?>

<div class="row jarak-form">

<?php
    if(isset($_REQUEST['submit'])){
        $cari = mysqli_real_escape_string($config, $_REQUEST['cari']);
        echo '<div class="col s12" style="margin-top: -18px;">
            <div class="card blue lighten-5">
                <div class="card-content">
                <p class="description">Hasil pencarian: <strong>'.stripslashes($cari).'</strong> <span class="right"><a href="?page=tsa"><i class="material-icons">clear</i></a></span></p>
                </div>
            </div>
        </div>
        <div class="col m12" id="colres">
        <table class="bordered" id="tbl">
            <thead class="blue lighten-4">
                <tr>
                    <th>No.</th>
                    <th>Nama Santri</th>
                    <th>NIK</th>
                    <th>Tgl Lahir</th>
                    <th>No. HP Ortu</th>
                    <th>File Scan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>';
            $query = mysqli_query($config, "SELECT * FROM tbl_arsip_santri WHERE nama LIKE '%$cari%' OR nik LIKE '%$cari%' OR nama_ortu LIKE '%$cari%' ORDER BY id_santri DESC LIMIT 15");
            if(mysqli_num_rows($query) > 0){
                $no = 1;
                while($row = mysqli_fetch_array($query)){
                    echo '<tr>
                        <td>'.$no.'</td>
                        <td>'.$row['nama'].'</td>
                        <td>'.($row['nik'] ? $row['nik'] : '-').'</td>
                        <td>'.($row['tgl_lahir'] ? $row['tgl_lahir'] : '-').'</td>
                        <td>'.($row['no_hp_ortu'] ? $row['no_hp_ortu'] : '-').'</td>
                        <td>';
                    if(!empty($row['file'])){
                        echo '<a href="?page=tsa&act=download&id_santri='.$row['id_santri'].'" class="btn small green"><i class="material-icons">download</i></a>';
                    } else {
                        echo '<em>Tidak ada</em>';
                    }
                    echo '</td>
                        <td>
                            <a class="btn small deep-orange" href="?page=tsa&act=del&id_santri='.$row['id_santri'].'"><i class="material-icons">delete</i></a>
                        </td>
                    </tr>';
                    $no++;
                }
            } else {
                echo '<tr><td colspan="7"><center><p>Tidak ada data</p></center></td></tr>';
            }
            echo '</tbody></table><br/><br/></div></div>';
    } else {
        echo '<div class="col m12" id="colres">
            <table class="bordered" id="tbl">
                <thead class="blue lighten-4">
                    <tr>
                        <th>No.</th>
                        <th>Nama Santri</th>
                        <th>NIK</th>
                        <th>Tgl Lahir</th>
                        <th>No. HP Ortu</th>
                        <th>File Scan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>';
        $query = mysqli_query($config, "SELECT * FROM tbl_arsip_santri ORDER BY id_santri DESC LIMIT $curr, $limit");
        if(mysqli_num_rows($query) > 0){
            $no = 1;
            while($row = mysqli_fetch_array($query)){
                echo '<tr>
                    <td>'.$no.'</td>
                    <td>'.$row['nama'].'</td>
                    <td>'.($row['nik'] ? $row['nik'] : '-').'</td>
                    <td>'.($row['tgl_lahir'] ? $row['tgl_lahir'] : '-').'</td>
                    <td>'.($row['no_hp_ortu'] ? $row['no_hp_ortu'] : '-').'</td>
                    <td>';
                if(!empty($row['file'])){
                    echo '<a href="?page=tsa&act=download&id_santri='.$row['id_santri'].'" class="btn small green"><i class="material-icons">download</i></a>';
                } else {
                    echo '<em>Tidak ada</em>';
                }
                echo '</td>
                    <td>
                        <a class="btn small deep-orange" href="?page=tsa&act=del&id_santri='.$row['id_santri'].'"><i class="material-icons">delete</i></a>
                    </td>
                </tr>';
                $no++;
            }
        } else {
            echo '<tr><td colspan="7"><center><p>Tidak ada data. <u><a href="?page=tsa&act=add">Tambah data</a></u></p></center></td></tr>';
        }
        echo '</tbody></table></div></div>';
        $query = mysqli_query($config, "SELECT * FROM tbl_arsip_santri");
        $cdata = mysqli_num_rows($query);
        $cpg = ceil($cdata/$limit);
        if($cdata > $limit){
            echo '<br/><ul class="pagination">';
            if($pg > 1){
                $prev = $pg - 1;
                echo '<li><a href="?page=tsa&pg=1"><i class="material-icons">first_page</i></a></li>
                      <li><a href="?page=tsa&pg='.$prev.'"><i class="material-icons">chevron_left</i></a></li>';
            } else {
                echo '<li class="disabled"><a href="#"><i class="material-icons">first_page</i></a></li>
                      <li class="disabled"><a href="#"><i class="material-icons">chevron_left</i></a></li>';
            }
            for ($i = 1; $i <= $cpg; $i++) {
                if ((($i >= $pg - 3) && ($i <= $pg + 3)) || ($i == 1) || ($i == $cpg)) {
                    if ($i == $pg) echo '<li class="active"><a href="?page=tsa&pg='.$i.'"> '.$i.' </a></li>';
                    else echo '<li class="waves-effect"><a href="?page=tsa&pg='.$i.'"> '.$i.' </a></li>';
                }
            }
            if($pg < $cpg){
                $next = $pg + 1;
                echo '<li><a href="?page=tsa&pg='.$next.'"><i class="material-icons">chevron_right</i></a></li>
                      <li><a href="?page=tsa&pg='.$cpg.'"><i class="material-icons">last_page</i></a></li>';
            } else {
                echo '<li class="disabled"><a href="#"><i class="material-icons">chevron_right</i></a></li>
                      <li class="disabled"><a href="#"><i class="material-icons">last_page</i></a></li>';
            }
            echo '</ul>';
        }
    }
        }
    }
?>
