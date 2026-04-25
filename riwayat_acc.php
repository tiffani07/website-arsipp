<?php
    ob_start();
    // session_start() sudah dipanggil di pengasuh.php

    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {
        //Cek apakah bukan pengasuh
        if($_SESSION['admin'] != 3){
            echo '<script language="javascript">
                alert("Anda tidak memiliki akses ke halaman ini!");
                window.location.href="./admin.php";
                </script>';
            die();
        }
?>

<!-- Riwayat ACC START -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h4><i class="material-icons">history</i> Riwayat ACC Surat</h4>
                <a href="./pengasuh.php" class="btn waves-effect waves-light"><i class="material-icons">arrow_back</i> Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Search START -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h5>Cari Riwayat</h5>
                <form method="get" action="">
                    <input type="hidden" name="page" value="riwayat">
                    <div class="row">
                        <div class="input-field col s12 m4">
                            <select name="status" class="browser-default">
                                <option value="">-- Semua Status --</option>
                                <option value="2">ACC / Disetujui</option>
                                <option value="3">Ditolak / Revisi</option>
                            </select>
                        </div>
                        <div class="input-field col s12 m4">
                            <input type="text" name="cari" placeholder="Cari berdasarkan no. surat atau asal surat">
                        </div>
                        <div class="input-field col s12 m4">
                            <button type="submit" class="btn waves-effect waves-light"><i class="material-icons">search</i> CARI</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Filter & Search END -->

<!-- Tabel Riwayat START -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <table class="responsive-table striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Agenda</th>
                            <th>No. Surat</th>
                            <th>Asal Surat</th>
                            <th>Tgl. Surat</th>
                            <th>Tgl. ACC</th>
                            <th>Status</th>
                            <th>Catatan Pengasuh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $status_filter = isset($_GET['status']) ? $_GET['status'] : "";
                            $cari = isset($_GET['cari']) ? $_GET['cari'] : "";
                            
                            $where = "WHERE status_acc IN (2,3)";
                            if($status_filter != ""){
                                $where .= " AND status_acc = '$status_filter'";
                            }
                            if($cari != ""){
                                $where .= " AND (no_surat LIKE '%$cari%' OR asal_surat LIKE '%$cari%')";
                            }
                            
                            $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk $where ORDER BY tgl_acc DESC");
                            if(mysqli_num_rows($query) > 0){
                                $no = 1;
                                while($row = mysqli_fetch_array($query)){
                                    $status = $row['status_acc'] == 2 ? 
                                        '<span style="color: green; font-weight: bold;">ACC</span>' : 
                                        '<span style="color: red; font-weight: bold;">Ditolak</span>';
                                    
                                    echo '
                                        <tr>
                                            <td>'.$no.'</td>
                                            <td>'.$row['no_agenda'].'</td>
                                            <td>'.$row['no_surat'].'</td>
                                            <td>'.$row['asal_surat'].'</td>
                                            <td>'.indoDate($row['tgl_surat']).'</td>
                                            <td>'.indoDate($row['tgl_acc']).'</td>
                                            <td>'.$status.'</td>
                                            <td>'.($row['catatan_pengasuh'] ? $row['catatan_pengasuh'] : '-').'</td>
                                            <td><a href="?page=acc&id_surat='.$row['id_surat'].'" class="btn waves-effect waves-light blue"><i class="material-icons">visibility</i> Lihat Detail</a></td>
                                        </tr>
                                    ';
                                    $no++;
                                }
                            } else {
                                echo '
                                    <tr>
                                        <td colspan="9"><center>Tidak ada riwayat ACC</center></td>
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
<!-- Tabel Riwayat END -->

<?php
    }
?>
