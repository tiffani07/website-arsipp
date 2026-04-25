<?php
    //cek session
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {

        if($_SESSION['admin'] != 1 AND $_SESSION['admin'] != 3){
            echo '<script language="javascript">
                    window.alert("ERROR! Anda tidak memiliki hak akses untuk membuka halaman ini");
                    window.location.href="./logout.php";
                  </script>';
        } else {
?>

<!-- Row Start -->
<div class="row">
    <!-- Secondary Nav START -->
    <div class="col s12">
        <div class="z-depth-1">
            <nav class="secondary-nav">
                <div class="nav-wrapper blue-grey darken-1">
                    <div class="col m7">
                        <ul class="left">
                            <li class="waves-effect waves-light hide-on-small-only"><a href="?page=galumni" class="judul"><i class="material-icons">people</i> Galeri Alumni</a></li>
                        </ul>
                    </div>
            </nav>
        </div>
    <!-- Secondary Nav END -->
</div>
<!-- Row END -->

<?php
    if(isset($_REQUEST['submit'])){
        $cari = mysqli_real_escape_string($config, $_REQUEST['cari']);
        echo '
        <div class="col s12" style="margin-top: -18px;">
            <div class="card blue lighten-5">
                <div class="card-content">
                <p class="description">Hasil pencarian untuk kata kunci <strong>"'.stripslashes($cari).'"</strong><span class="right"><a href="?page=galumni"><i class="material-icons md-36" style="color: #333;">clear</i></a></span></p>
                </div>
        </div>';
        
        $query = mysqli_query($config, "SELECT * FROM tbl_arsip_alumni WHERE nama LIKE '%$cari%' OR tahun_lulus LIKE '%$cari%' ORDER BY id_alumni DESC");
    } else {
        $query = mysqli_query($config, "SELECT * FROM tbl_arsip_alumni ORDER BY id_alumni DESC");
    }
?>

<!-- Row form Start -->
<div class="row jarak-form">
    <div class="col m12" id="colres">
        <?php
        if(mysqli_num_rows($query) > 0){
            echo '<div class="row">';
            $no = 1;
            while($row = mysqli_fetch_array($query)){
                echo '
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-image">';
                if(!empty($row['file'])){
                    $ext = pathinfo($row['file'], PATHINFO_EXTENSION);
                    if(in_array($ext, array('jpg','jpeg','png','gif'))){
                        echo '<img src="upload/alumni/'.$row['file'].'" style="height: 200px;">';
                    } else {
                        echo '<img src="asset/img/pdf.png" style="height: 200px;">';
                    }
                } else {
                    echo '<img src="asset/img/no-image.png" style="height: 200px;">';
                }
                echo '
                            <span class="card-title">'.$row['nama'].'</span>
                        </div>
                        <div class="card-content">
                            <p><strong>Tahun Lulus:</strong> '.$row['tahun_lulus'].'</p>
                            <p><strong>No. Ijazah:</strong> '.$row['no_ijazah'].'</p>
                            <p><strong>Jurusan:</strong> '.$row['jurusan'].'</p>
                        </div>
                        <div class="card-action">';
                if(!empty($row['file'])){
                    echo '<a href="upload/alumni/'.$row['file'].'" target="_blank" class="blue-text"><i class="material-icons">visibility</i> Lihat File</a>';
                }
                echo '
                        </div>
                </div>';
            }
            echo '</div>';
        } else {
            echo '<div class="card-panel yellow lighten-4"><p class="center"><i class="material-icons">info</i> <strong>Tidak ada data alumni</strong></p></div>';
        }
        ?>
    </div>
<!-- Row form END -->

<?php
        }
    }
?>
