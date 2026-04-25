<?php
    //cek session
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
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
                            <li class="waves-effect waves-light hide-on-small-only"><a href="?page=notif" class="judul"><i class="material-icons">notifications</i> Notifikasi Respon Pengasuh</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Secondary Nav END -->
</div>
<!-- Row END -->

<div class="row jarak-form">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h4><i class="material-icons">notifications</i> Notifikasi Respon Pengasuh</h4>
                <table class="responsive-table striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Surat</th>
                            <th>Asal Surat</th>
                            <th>Tgl. ACC</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query_notif = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE status_acc IN (2,3) ORDER BY tgl_acc DESC");
                            if(mysqli_num_rows($query_notif) > 0){
                                $no = 1;
                                while($row_notif = mysqli_fetch_array($query_notif)){
                                    if($row_notif['status_acc'] == 2){
                                        $status = '<span class="new badge green" data-badge-caption="ACC"></span>';
                                    } else {
                                        $status = '<span class="new badge red" data-badge-caption="Ditolak"></span>';
                                    }
                                    echo '
                                        <tr>
                                            <td>'.$no.'</td>
                                            <td>'.$row_notif['no_surat'].'</td>
                                            <td>'.$row_notif['asal_surat'].'</td>
                                            <td>'.$row_notif['tgl_acc'].'</td>
                                            <td>'.$status.'</td>
                                            <td>'.($row_notif['catatan_pengasuh'] ? $row_notif['catatan_pengasuh'] : '-').'</td>
                                        </tr>
                                    ';
                                    $no++;
                                }
                            } else {
                                echo '
                                    <tr>
                                        <td colspan="6"><center>Tidak ada respon dari Pengasuh</center></td>
                                    </tr>
                                ';
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
    }
?>

