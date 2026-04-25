<?php
    ob_start();
    // session_start() sudah dipanggil di pengasuh.php

    require_once 'include/config.php';
    require_once 'include/functions.php';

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

        // Cek apakah id_surat ada
        $id_surat = isset($_REQUEST['id_surat']) ? $_REQUEST['id_surat'] : '';
        
        //Ambil data surat jika id_surat ada
        $row = null;
        if(!empty($id_surat)){
            $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
            $row = mysqli_fetch_array($query);
        }
        
        //Proses ACC atau Tolak
        if(isset($_REQUEST['submit']) && !empty($id_surat)){
            $submit = $_REQUEST['submit'];
            $catatan = isset($_REQUEST['catatan']) ? $_REQUEST['catatan'] : '';
            
            // Mapping nilai submit ke status_acc
            if($submit == 'acc'){
                $status_acc = 2;
            } elseif($submit == 'tolak'){
                $status_acc = 3;
            } else {
                $_SESSION['errEmpty'] = 'ERROR! Pilih tindakan ACC atau Tolak!';
                echo '<script language="javascript">window.history.back();</script>';
                die();
            }
            
            $id_user = $_SESSION['id_user'];
            $query = mysqli_query($config, "UPDATE tbl_surat_masuk SET status_acc='$status_acc', tgl_acc=NOW(), catatan_pengasuh='$catatan' WHERE id_surat='$id_surat'");
            
            if($query){
                if($status_acc == 2){
                    $_SESSION['success'] = 'Surat berhasil di ACC!';
                } else {
                    $_SESSION['success'] = 'Surat ditolak/revisi!';
                }
                header("Location: ./pengasuh.php?page=riwayat");
                die();
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
                echo '<script language="javascript">window.history.back();</script>';
                die();
            }
        }
?>

<!-- ACC Surat START -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h4><i class="material-icons">verified</i> ACC / Respons Surat</h4>
                <a href="./pengasuh.php" class="btn waves-effect waves-light"><i class="material-icons">arrow_back</i> Kembali</a>
            </div>
        </div>
    </div>
</div>

<?php
    //Tampilkan pesan error/success
    if(isset($_SESSION['errEmpty'])){
        echo '<div id="alert-message" class="callout bottom z-depth-1 red lighten-4 red-text">'.$_SESSION['errEmpty'].'</div>';
        unset($_SESSION['errEmpty']);
    }
    if(isset($_SESSION['errQ'])){
        echo '<div id="alert-message" class="callout bottom z-depth-1 red lighten-4 red-text">'.$_SESSION['errQ'].'</div>';
        unset($_SESSION['errQ']);
    }
    if(isset($_SESSION['success'])){
        echo '<div id="alert-message" class="callout bottom z-depth-1 green lighten-4 green-text">'.$_SESSION['success'].'</div>';
        unset($_SESSION['success']);
    }
?>

<?php
    //Jika id_surat kosong, tampilkan daftar surat
    if(empty($id_surat)){
?>
        <!-- Daftar Surat Masuk START -->
        <div class="row">
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <h5><i class="material-icons">mail</i> Pilih Surat untuk Di-ACC</h5>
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
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE status_acc IN (0,1,2,3) ORDER BY id_surat DESC");
                                    if(mysqli_num_rows($query) > 0){
                                        $no = 1;
                                        while($row = mysqli_fetch_array($query)){
                                            //Tentukan badge status
                                            if($row['status_acc'] == 0){
                                                $status = '<span class="new badge blue" data-badge-caption="Baru"></span>';
                                            } elseif($row['status_acc'] == 1){
                                                $status = '<span class="new badge orange" data-badge-caption="Menunggu ACC"></span>';
                                            } elseif($row['status_acc'] == 2){
                                                $status = '<span class="new badge green" data-badge-caption="ACC"></span>';
                                            } else {
                                                $status = '<span class="new badge red" data-badge-caption="Ditolak"></span>';
                                            }
                                            
                                            echo '
                                                <tr>
                                                    <td>'.$no.'</td>
                                                    <td>'.$row['no_agenda'].'</td>
                                                    <td>'.$row['no_surat'].'</td>
                                                    <td>'.$row['asal_surat'].'</td>
                                                    <td>'.indoDate($row['tgl_surat']).'</td>
                                                    <td>'.substr($row['isi'], 0, 30).'...</td>
                                                    <td>'.$status.'</td>
                                                    <td><a href="?page=acc&id_surat='.$row['id_surat'].'" class="btn waves-effect waves-light blue"><i class="material-icons">visibility</i></a></td>
                                                </tr>
                                            ';
                                            $no++;
                                        }
                                    } else {
                                        echo '
                                            <tr>
                                                <td colspan="8"><center>Tidak ada surat masuk</center></td>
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
        <!-- Daftar Surat END -->

<?php
    } else {
        //Ambil data surat jika id_surat ada
        $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
        $row = mysqli_fetch_array($query);
        
        //Cek apakah data ditemukan
        if(!$row){
            echo '<div id="alert-message" class="callout bottom z-depth-1 red lighten-4 red-text">Surat tidak ditemukan!</div>';
        } else {
?>

<!-- Detail Surat START -->
<div class="row">
    <div class="col s12 m6">
        <div class="card">
            <div class="card-content">
                <h5>Detail Surat</h5>
                <table>
                    <tr>
                        <td width="35%"><strong>No. Agenda</strong></td>
                        <td width="5%">:</td>
                        <td><?php echo isset($row['no_agenda']) ? $row['no_agenda'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>No. Surat</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['no_surat']) ? $row['no_surat'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Asal Surat</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['asal_surat']) ? $row['asal_surat'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Surat</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['tgl_surat']) ? indoDate($row['tgl_surat']) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Diterima</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['tgl_diterima']) ? indoDate($row['tgl_diterima']) : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Kode Klasifikasi</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['kode']) ? $row['kode'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Indeks</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['indeks']) ? $row['indeks'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Perihal/Isi</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['isi']) ? $row['isi'] : '-'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td><?php echo isset($row['keterangan']) ? $row['keterangan'] : '-'; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Form ACC START -->
    <div class="col s12 m6">
        <div class="card">
            <div class="card-content">
                <h5>Form ACC / Respons</h5>
                <form method="post" action="?page=acc&id_surat=<?php echo $id_surat; ?>">
                    
                    <div class="row">
                        <div class="col s12">
                            <label for="catatan" style="font-size: 14px; color: #555;">Catatan / Masukan (Opsional)</label>
                            <textarea id="catatan" name="catatan" rows="4" style="width: 100%; border: 1px solid #ccc; border-radius: 4px; padding: 10px; font-family: inherit;"></textarea>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 20px;">
                        <div class="col s6">
                            <button type="submit" name="submit" value="acc" class="btn-large waves-effect waves-light green" style="width: 100%; margin-bottom: 10px;">
                                <i class="material-icons">check</i> ACC
                            </button>
                        </div>
                        <div class="col s6">
                            <button type="submit" name="submit" value="tolak" class="btn-large waves-effect waves-light red" style="width: 100%; margin-bottom: 10px;">
                                <i class="material-icons">close</i> TOLAK
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Form ACC END -->
</div>
<!-- Detail Surat END -->

<?php
        } // end cek row
    } // end else
?>

<?php
    } // end cek session admin
?>

