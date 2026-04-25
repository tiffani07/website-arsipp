<?php
    //cek session
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {
    
        require_once 'include/config.php';
        require_once 'include/functions.php';

        if(isset($_REQUEST['submit'])){

            $id_surat = $_REQUEST['id_surat'];
            $id_user = $_SESSION['id_user'];

            //Update status_acc menjadi 1 (Menunggu ACC)
            $query = mysqli_query($config, "UPDATE tbl_surat_masuk SET status_acc='1' WHERE id_surat='$id_surat'");

            if($query){
                $_SESSION['succKirim'] = 'Surat berhasil dikirim ke Pengasuh untuk di ACC!';
                header("Location: ./admin.php?page=tsm");
                die();
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
                echo '<script language="javascript">window.history.back();</script>';
            }

        } else {
            $id_surat = $_REQUEST['id_surat'];
            $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE id_surat='$id_surat'");
            $row = mysqli_fetch_array($query);
?>

<!-- Row Start -->
<div class="row">
    <div class="col s12">
        <div class="card">
            <div class="card-content">
                <h4><i class="material-icons">send</i> Kirim ke Pengasuh</h4>
                <p>Anda akan mengirim surat berikut ke Pengasuh untuk di ACC:</p>
                
                <table>
                    <tr>
                        <td width="30%"><strong>No. Agenda</strong></td>
                        <td>: <?php echo $row['no_agenda']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>No. Surat</strong></td>
                        <td>: <?php echo $row['no_surat']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Asal Surat</strong></td>
                        <td>: <?php echo $row['asal_surat']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Perihal</strong></td>
                        <td>: <?php echo $row['isi']; ?></td>
                    </tr>
                </table>
                
                <br>
                
                <form method="post" action="?page=kirim&id_surat=<?php echo $id_surat; ?>">
                    <button type="submit" name="submit" class="btn-large waves-effect waves-light green">
                        <i class="material-icons">send</i> KIRIM KE PENGASUH
                    </button>
                    <a href="./admin.php?page=tsm" class="btn-large waves-effect waves-light red">
                        <i class="material-icons">close</i> BATAL
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
        }
    }
?>
