<?php
    ob_start();
    session_start();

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

        $id_surat = $_REQUEST['id_surat'];
        
        //Proses ACC atau Tolak
        if(isset($_REQUEST['submit'])){
            $status_acc = $_REQUEST['status_acc'];
            $catatan = $_REQUEST['catatan'];
            
            if($status_acc == "" || $catatan == ""){
                $_SESSION['errEmpty'] = 'ERROR! Form wajib diisi!';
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
                header("Location: ./pengasuh.php");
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
    //Ambil data surat
    $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
    $row = mysqli_fetch_array($query);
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
                        <td><?php echo $row['no_agenda']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>No. Surat</strong></td>
                        <td>:</td>
                        <td><?php echo $row['no_surat']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Asal Surat</strong></td>
                        <td>:</td>
                        <td><?php echo $row['asal_surat']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Surat</strong></td>
                        <td>:</td>
                        <td><?php echo indoDate($row['tgl_surat']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Diterima</strong></td>
                        <td>:</td>
                        <td><?php echo indoDate($row['tgl_diterima']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Kode Klasifikasi</strong></td>
                        <td>:</td>
                        <td><?php echo $row['kode']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Indeks</strong></td>
                        <td>:</td>
                        <td><?php echo $row['indeks']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Perihal/Isi</strong></td>
                        <td>:</td>
                        <td><?php echo $row['isi']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>:</td>
                        <td><?php echo $row['keterangan']; ?></td>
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
                        <div class="input-field col s12">
                            <select name="status_acc" id="status_acc" required>
                                <option value="">-- Pilih Tindakan --</option>
                                <option value="2">ACC / Setuju</option>
                                <option value="3">Tolak / Revisi</option>
                            </select>
                            <label for="status_acc">Tindakan</label>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="input-field col s12">
                            <i class="material-icons prefix md-prefix">note</i>
                            <textarea id="catatan" name="catatan" class="materialize-textarea" required></textarea>
                            <label for="catatan">Catatan / Masukan</label>
                            <small class="grey-text">Berikan catatan atau alasan ACC/Tolak</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col s12">
                            <button type="submit" name="submit" class="btn-large waves-effect waves-light green" style="width: 100%; margin-bottom: 10px;">
                                <i class="material-icons">send</i> KIRIM RESPONS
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
    }
?>
