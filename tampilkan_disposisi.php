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
?>

<!-- Row Start -->
<div class="row">
    <!-- Secondary Nav START -->
    <div class="col s12">
        <div class="z-depth-1">
            <nav class="secondary-nav">
                <div class="nav-wrapper blue-grey darken-1">
                    <div class="col m12">
                        <ul class="left">
                            <li class="waves-effect waves-light hide-on-small-only"><a href="#" class="judul"><i class="material-icons">description</i> Data Disposisi</a></li>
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
                <h4><i class="material-icons">description</i> Data Disposisi</h4>
                <table class="responsive-table striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Agenda</th>
                            <th>No. Surat</th>
                            <th>Asal Surat</th>
                            <th>Tgl. Surat</th>
                            <th>Perihal</th>
                            <th>Status</th>
                            <th>Tgl. Respon</th>
                            <th>Catatan Pengasuh</th>
                            <th>Cetak</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = mysqli_query($config, "
                                SELECT 
                                    sm.id_surat,
                                    sm.no_agenda,
                                    sm.no_surat,
                                    sm.asal_surat,
                                    sm.tgl_surat,
                                    sm.isi,
                                    sm.status_acc,
                                    sm.tgl_acc,
                                    sm.catatan_pengasuh,
                                    (SELECT COUNT(*) FROM tbl_disposisi WHERE id_surat = sm.id_surat) as jml_disposisi
                                FROM tbl_surat_masuk sm
                                WHERE sm.status_acc IN (1,2,3)
                                ORDER BY sm.id_surat DESC
                            ");
                            
                            if(mysqli_num_rows($query) > 0){
                                $no = 1;
                                while($row = mysqli_fetch_array($query)){
                                    // Status ACC dengan warna text
                                    if($row['status_acc'] == 1){
                                        $status = '<span style="color: #ff9800; font-weight: bold;">Menunggu</span>';
                                    } elseif($row['status_acc'] == 2){
                                        $status = '<span style="color: #4caf50; font-weight: bold;">ACC</span>';
                                    } else {
                                        $status = '<span style="color: #f44336; font-weight: bold;">Ditolak</span>';
                                    }
                                    
                                    // Tanggal
                                    $tgl_surat = !empty($row['tgl_surat']) ? date('d-m-Y', strtotime($row['tgl_surat'])) : '-';
                                    $tgl_acc = !empty($row['tgl_acc']) ? date('d-m-Y H:i', strtotime($row['tgl_acc'])) : '-';
                                    
                                    echo '
                                        <tr>
                                            <td>'.$no.'</td>
                                            <td>'.$row['no_agenda'].'</td>
                                            <td>'.$row['no_surat'].'</td>
                                            <td>'.$row['asal_surat'].'</td>
                                            <td>'.$tgl_surat.'</td>
                                            <td>'.substr($row['isi'], 0, 30).'...</td>
                                            <td>'.$status.'</td>
                                            <td>'.$tgl_acc.'</td>
                                            <td>'.($row['catatan_pengasuh'] ? $row['catatan_pengasuh'] : '-').'</td>
                                            <td><a href="cetak_disposisi_new.php?id_surat='.$row['id_surat'].'" target="_blank" class="btn small waves-effect waves-light red"><i class="material-icons">print</i></a></td>
                                        </tr>
                                    ';
                                    $no++;
                                }
                            } else {
                                echo '
                                    <tr>
                                        <td colspan="10"><center>Tidak ada surat yang dikirim ke pengasuh</center></td>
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

