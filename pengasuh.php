<?php
    ob_start();
    //cek session
    session_start();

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

        //Include config dan functions untuk koneksi database
        require_once 'include/config.php';
        require_once 'include/functions.php';
        $config = conn($host, $username, $password, $database);
?>

<!--

Name        : Aplikasi Sederhana Manajemen Surat Menyurat dengan Fitur Pengasuh
Version     : v1.1.0
Description : Aplikasi untuk mencatat data surat masuk dan keluar secara digital dengan fitur ACC Pengasuh.
Date        : 2016

-->
<!doctype html>
<html lang="en">

<!-- Include Head START -->
<?php include('include/head.php'); ?>
<!-- Include Head END -->

<!-- Body START -->
<body class="bg">

<!-- Header START -->
<header>

<!-- Include Navigation START -->
<?php include('include/menu_pengasuh.php'); ?>
<!-- Include Navigation END -->

</header>
<!-- Header END -->

<!-- Main START -->
<main>

    <!-- container START -->
    <div class="container">

    <?php
        if(isset($_REQUEST['page'])){
            $page = $_REQUEST['page'];
            switch ($page) {
                case 'acc':
                    include "acc_surat.php";
                    break;
                case 'riwayat':
                    include "riwayat_acc.php";
                    break;
            }
        } else {
    ?>
        <!-- Row START -->
        <div class="row">

            <!-- Include Header Instansi START -->
            <?php include('include/header_instansi.php'); ?>
            <!-- Include Header Instansi END -->

            <!-- Welcome Message START -->
            <div class="col s12">
                <div class="card">
                    <div class="card-content">
                        <h4>Selamat Datang, <?php echo $_SESSION['nama']; ?></h4>
                        <p class="description">Anda login sebagai <strong>Pengasuh</strong>. 
                        Klik kotak di bawah untuk melihat dan menyetujui (ACC) surat masuk.</p>
                    </div>
                </div>
            </div>
            <!-- Welcome Message END -->

            <?php
                //Menghitung jumlah surat masuk baru (belum di ACC)
                $count_baru = mysqli_num_rows(mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE status_acc IN (0,1)"));

                //Menghitung jumlah surat masuk ACC
                $count_setuju = mysqli_num_rows(mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE status_acc = 2"));

                //Menghitung jumlah surat masuk ditolak/revisi
                $count_tolak = mysqli_num_rows(mysqli_query($config, "SELECT * FROM tbl_surat_masuk WHERE status_acc = 3"));
            ?>

            <!-- Kotak 3 Warna - Clickable START -->
            <div class="col s12 m4">
                <a href="?page=acc" style="text-decoration: none;">
                    <div class="card hoverable" style="border-radius: 15px; cursor: pointer; transition: transform 0.3s; position: relative;">
                        <div class="card-content blue darken-3" style="border-radius: 15px; padding: 20px;">
                            <?php if($count_baru > 0){ ?>
                            <span class="new badge red" data-badge-caption="NEW" style="position: absolute; top: 10px; right: 10px;"></span>
                            <?php } ?>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <span class="card-title white-text" style="font-size: 14px;">Surat Masuk Baru</span>
                                    <?php echo '<h3 class="white-text" style="margin: 10px 0;">'.$count_baru.'</h3>'; ?>
                                </div>
                                <i class="material-icons md-48 white-text">mail</i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col s12 m4">
                <a href="?page=acc" style="text-decoration: none;">
                    <div class="card hoverable" style="border-radius: 15px; cursor: pointer; transition: transform 0.3s;">
                        <div class="card-content green darken-2" style="border-radius: 15px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <span class="card-title white-text" style="font-size: 14px;">ACC / Disetujui</span>
                                    <?php echo '<h3 class="white-text" style="margin: 10px 0;">'.$count_setuju.'</h3>'; ?>
                                </div>
                                <i class="material-icons md-48 white-text">check_circle</i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col s12 m4">
                <a href="?page=acc" style="text-decoration: none;">
                    <div class="card hoverable" style="border-radius: 15px; cursor: pointer; transition: transform 0.3s;">
                        <div class="card-content red darken-2" style="border-radius: 15px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <span class="card-title white-text" style="font-size: 14px;">Ditolak / Revisi</span>
                                    <?php echo '<h3 class="white-text" style="margin: 10px 0;">'.$count_tolak.'</h3>'; ?>
                                </div>
                                <i class="material-icons md-48 white-text">cancel</i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Kotak 3 Warna - Clickable END -->

        </div>
        <!-- Row END -->
    <?php
        }
    ?>
    </div>
    <!-- container END -->

</main>
<!-- Main END -->

</body>
<!-- Body END -->

</html>

<?php
    }
?>

