<?php
    //cek session
    if(empty($_SESSION['admin'])){
        $_SESSION['err'] = '<center>Anda harus login terlebih dahulu!</center>';
        header("Location: ./");
        die();
    } else {
        //cek level admin
        if($_SESSION['admin'] != 1 AND $_SESSION['admin'] != 2){
            echo '<script language="javascript">
                alert("Anda tidak memiliki akses ke halaman ini!");
                window.location.href="./";
                </script>';
            die();
        }

        //paging
        $limit = 5;
        $pg = isset($_GET['pg']) ? $_GET['pg'] : "";
        if(empty($pg)){
            $offset = 0;
            $pg = 1;
        } else {
            $offset = ($pg - 1) * $limit;
        }

        $query = mysqli_query($config, "SELECT * FROM tbl_surat_masuk ORDER BY id_surat DESC LIMIT $offset, $limit");
        $q_klas = mysqli_query($config, "SELECT * FROM tbl_klasifikasi ORDER BY kode ASC");
        $q_instansi = mysqli_query($config, "SELECT * FROM tbl_instansi LIMIT 1");
        $row_klas = mysqli_fetch_array($q_klas);
        $row_instansi = mysqli_fetch_array($q_instansi);

        //hitung jumlah surat masuk
        $rsm = mysqli_query($config, "SELECT id_surat FROM tbl_surat_masuk");
        $jml_surat_masuk = mysqli_num_rows($rsm);

        //hitung jumlah disposisi
        $rd = mysqli_query($config, "SELECT id_disposisi FROM tbl_disposisi");
        $jml_disposisi = mysqli_num_rows($rd);

        //hitung jumlah surat keluar
        $rsk = mysqli_query($config, "SELECT id_surat FROM tbl_surat_keluar");
        $jml_surat_keluar = mysqli_num_rows($rsk);

        //hitung jumlah user
        $ru = mysqli_query($config, "SELECT id_user FROM tbl_user");
        $jml_user = mysqli_num_rows($ru);

        //hitung jumlah disposisi baru (belum di-acc)
        $rdb = mysqli_query($config, "SELECT id_surat FROM tbl_surat_masuk WHERE status_acc=1");
        $jml_disposisi_baru = mysqli_num_rows($rdb);

        if(isset($_REQUEST['a'])){
            $a = $_REQUEST['a'];
        } else {
            $a = "dash";
        }

        if(isset($_REQUEST['act'])){
            $act = $_REQUEST['act'];
        } else {
            $act = "";
        }

        //Delete file referencia
        if(isset($_REQUEST['del_ref'])){
            $del_ref = $_REQUEST['del_ref'];
            if($del_ref == "del"){
                unlink("./file/$file");
            }
        }

        //Delete user
        if(isset($_REQUEST['del_usr'])){
            $del_usr = $_REQUEST['del_usr'];
            $q = mysqli_query($config, "SELECT foto FROM tbl_user WHERE id_user='$del_usr'");
            list($foto) = mysqli_fetch_array($q);
            if(!empty($foto)){
                unlink("./upload/user/$foto");
            }
            $query = mysqli_query($config, "DELETE FROM tbl_user WHERE id_user='$del_usr'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data user berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=usr";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete klasifikasi
        if(isset($_REQUEST['del_klas'])){
            $del_klas = $_REQUEST['del_klas'];
            $query = mysqli_query($config, "DELETE FROM tbl_klasifikasi WHERE id_klasifikasi='$del_klas'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data klasifikasi berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=klf";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete disposisi
        if(isset($_REQUEST['del_disp'])){
            $del_disp = $_REQUEST['del_disp'];
            $query = mysqli_query($config, "DELETE FROM tbl_disposisi WHERE id_disposisi='$del_disp'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data disposisi berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=disp";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete alumni
        if(isset($_REQUEST['del_alumni'])){
            $del_alumni = $_REQUEST['del_alumni'];
            $q = mysqli_query($config, "SELECT foto FROM tbl_alumni WHERE id_alumni='$del_alumni'");
            list($foto) = mysqli_fetch_array($q);
            if(!empty($foto)){
                unlink("./upload/alumni/$foto");
            }
            $query = mysqli_query($config, "DELETE FROM tbl_alumni WHERE id_alumni='$del_alumni'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data alumni berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=tal";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete alumni
        if(isset($_REQUEST['del_santri'])){
            $del_santri = $_REQUEST['del_santri'];
            $q = mysqli_query($config, "SELECT foto FROM tbl_santri WHERE id_santri='$del_santri'");
            list($foto) = mysqli_fetch_array($q);
            if(!empty($foto)){
                unlink("./upload/santri/$foto");
            }
            $query = mysqli_query($config, "DELETE FROM tbl_santri WHERE id_santri='$del_santri'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data pengurus berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=tsn";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete galeri
        if(isset($_REQUEST['del_galeri'])){
            $del_galeri = $_REQUEST['del_galeri'];
            $query = mysqli_query($config, "DELETE FROM tbl_galeri WHERE id_galeri='$del_galeri'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data galeri berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=glr";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete galeri
        if(isset($_REQUEST['del_galeri_alumni'])){
            $del_galeri = $_REQUEST['del_galeri_alumni'];
            $query = mysqli_query($config, "DELETE FROM tbl_galeri_alumni WHERE id_galeri='$del_galeri'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data galeri berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=gla";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //delete disposisi
        if(isset($_REQUEST['del'])){
            $del = $_REQUEST['del'];
            $query = mysqli_query($config, "DELETE FROM tbl_disposisi WHERE id_disposisi='$del'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data disposisi berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=disp";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete disposisi
        if(isset($_REQUEST['del_disp'])){
            $del_disp = $_REQUEST['del_disp'];
            $query = mysqli_query($config, "DELETE FROM tbl_disposisi WHERE id_disposisi='$del_disp'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data disposisi berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=disp";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete Referensi
        if(isset($_REQUEST['del_ref'])){
            $del_ref = $_REQUEST['del_ref'];
            $query = mysqli_query($config, "DELETE FROM tbl_referensi WHERE id_ref='$del_ref'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data referensi berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=ref";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete galeri SK
        if(isset($_REQUEST['del_gsk'])){
            $del_gsk = $_REQUEST['del_gsk'];
            $query = mysqli_query($config, "DELETE FROM tbl_galeri WHERE id_galeri='$del_gsk'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data galeri berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=gsk";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }

        //Delete galeri SM
        if(isset($_REQUEST['del_gsm'])){
            $del_gsm = $_REQUEST['del_gsm'];
            $query = mysqli_query($config, "DELETE FROM tbl_galeri WHERE id_galeri='$del_gsm'");
            if($query){
                $_SESSION['succDel'] = 'SUKSES! Data galeri berhasil dihapus';
                echo '<script language="javascript">
                        window.location.href="./admin.php?page=gsm";
                      </script>';
            } else {
                $_SESSION['errQ'] = 'ERROR! Ada masalah dengan query';
            }
        }
?>

    <!-- Header START -->
    <header>
        <!-- Header Image & Title START -->
        <div class="parallax-container">
            <div class="section no-pad-bot">
                <div class="container">
                    <div class="row" style="margin-top: 150px; margin-bottom: 50px;">
                        <div class="col s6 m4 l4">
                            <?php
                                if(!empty($row_instansi['logo'])){
                                    echo '<img src="./upload/'.$row_instansi['logo'].'" class="logo">';
                                } else {
                                    echo '<img src="./asset/img/logo.png" class="logo">';
                                }
                            ?>
                        </div>
                        <div class="col s6 m8 l8">
                            <h3 class="ams white-text"><?php echo $row_instansi['institusi']; ?></h3>
                            <h5 class="ins white-text"><?php echo $row_instansi['nama']; ?></h5>
                            <p class="almt white-text"><?php echo $row_instansi['alamat']; ?></p>
                        </div>
                </div>
            <div class="parallax"><img src="./asset/img/background.jpg"></div>
        <!-- Header Image & Title END -->

        <!-- Secondary Nav START -->
        <div class="row">
            <nav class="secondary-nav">
                <div class="nav-wrapper blue-grey darken-1">
                    <ul class="left">
                        <li><a href="?a=dash" class="ams2">Aplikasi Manajemen Surat</a></li>
                    </ul>
                    <ul class="right hide-on-med-and-down">
                        <li><a href="?a=dash"><i class="material-icons">dashboard</i> Dashboard</a></li>
                        <li><a href="?a=sm"><i class="material-icons">mail</i> Surat Masuk</a></li>
                        <li><a href="?a=sk"><i class="material-icons">send</i> Surat Keluar</a></li>
                        <li><a href="?a=dis"><i class="material-icons">assignment</i> Disposisi</a></li>
                        <li><a href="?a=klf"><i class="material-icons">class</i> Klasifikasi</a></li>
                        <li><a href="?a=usr"><i class="material-icons">people</i> User</a></li>
                        <li><a href="?a=ref"><i class="material-icons">book</i> Referensi</a></li>
                        <li><a href="logout.php"><i class="material-icons">exit_to_app</i> Keluar</a></li>
                    </ul>
                    <a href="#" data-activates="slide-out" class="button-collapse"><i class="material-icons">menu</i></a>
                </div>
            </nav>
        </div>
        <!-- Secondary Nav END -->
    </header>
    <!-- Header END -->

    <!-- Body START -->
    <body>

        <!-- Side Nav START -->
        <ul id="slide-out" class="side-nav">
            <li><div class="user-view">
                <div class="background">
                    <img src="asset/img/background.jpg">
                </div>
                <a href="#!user"><img class="circle" src="asset/img/logo.png"></a>
                <a href="#!name"><span class="white-text name"><?php echo $row_instansi['nama']; ?></span></a>
                <a href="#!email"><span class="white-text email"><?php echo $row_instansi['email']; ?></span></a>
            </div></li>
            <li><a href="?a=dash"><i class="material-icons">dashboard</i> Dashboard</a></li>
            <li><a href="?a=sm"><i class="material-icons">mail</i> Surat Masuk</a></li>
            <li><a href="?a=sk"><i class="material-icons">send</i> Surat Keluar</a></li>
            <li><a href="?a=dis"><i class="material-icons">assignment</i> Disposisi</a></li>
            <li><a href="?a=klf"><i class="material-icons">class</i> Klasifikasi</a></li>
            <li><a href="?a=usr"><i class="material-icons">people</i> User</a></li>
            <li><a href="?a=ref"><i class="material-icons">book</i> Referensi</a></li>
            <li><a href="logout.php"><i class="material-icons">exit_to_app</i> Keluar</a></li>
        </ul>
        <!-- Side Nav END -->

        <!-- Main Content START -->
        <div class="container">
            <!-- Row Dashboard START -->
            <?php
                if(isset($_SESSION['errQ'])){
                    $errQ = $_SESSION['errQ'];
                    echo '<div id="alert-message" class="row">
                            <div class="col m12">
                                <div class="card red lighten-5">
                                    <div class="card-content notif">
                                        <span class="card-title red-text"><i class="material-icons md-36">clear</i> '.$errQ.'</span>
                                    </div>
                            </div>';
                    unset($_SESSION['errQ']);
                }
                if(isset($_SESSION['succDel'])){
                    $succDel = $_SESSION['succDel'];
                    echo '<div id="alert-message" class="row">
                            <div class="col m12">
                                <div class="card green lighten-5">
                                    <div class="card-content notif">
                                        <span class="card-title green-text"><i class="material-icons md-36">done</i> '.$succDel.'</span>
                                    </div>
                            </div>';
                    unset($_SESSION['succDel']);
                }
            ?>
            <div class="row jarak">
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-content">
                            <span class="card-title">Surat Masuk</span>
                            <div class="center">
                                <i class="material-icons md-36">mail</i>
                            </div>
                            <div class="center">
                                <h4><?php echo $jml_surat_masuk; ?></h4>
                            </div>
                        <div class="card-action">
                            <a href="?a=sm">Lihat Detail</a>
                        </div>
                </div>
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-content">
                            <span class="card-title">Surat Keluar</span>
                            <div class="center">
                                <i class="material-icons md-36">send</i>
                            </div>
                            <div class="center">
                                <h4><?php echo $jml_surat_keluar; ?></h4>
                            </div>
                        <div class="card-action">
                            <a href="?a=sk">Lihat Detail</a>
                        </div>
                </div>
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-content">
                            <span class="card-title">DISPOSISI</span>
                            <div class="center">
                                <i class="material-icons md-36">assignment</i>
                            </div>
                            <div class="center">
                                <h4><?php echo $jml_disposisi; ?></h4>
                            </div>
                        <div class="card-action">
                            <a href="?a=dis">Lihat Detail</a>
                        </div>
                </div>
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-content">
                            <span class="card-title">Klasifikasi</span>
                            <div class="center">
                                <i class="material-icons md-36">class</i>
                            </div>
                            <div class="center">
                                <h4><?php echo mysqli_num_rows($q_klas); ?></h4>
                            </div>
                        <div class="card-action">
                            <a href="?a=klf">Lihat Detail</a>
                        </div>
                </div>
                <div class="col s12 m4">
                    <div class="card small">
                        <div class="card-content">
                            <span class="card-title">User</span>
                            <div class="center">
                                <i class="material-icons md-36">people</i>
                            </div>
                            <div class="center">
                                <h4><?php echo $jml_user; ?></h4>
                            </div>
                        <div class="card-action">
                            <a href="?a=usr">Lihat Detail</a>
                        </div>
                </div>
            <!-- Row Dashboard END -->

            <?php
                if(isset($_GET['a'])){
                    $a = $_GET['a'];
                    if($a == "dash"){
                        include "admin.php";
                    } elseif($a == "sm"){
                        include "transaksi_surat_masuk.php";
                    } elseif($a == "sk"){
                        include "transaksi_surat_keluar.php";
                    } elseif($a == "tsm"){
                        include "tambah_surat_masuk.php";
                    } elseif($a == "tsk"){
                        include "tambah_surat_keluar.php";
                    } elseif($a == "esm"){
                        include "edit_surat_masuk.php";
                    } elseif($a == "esk"){
                        include "edit_surat_keluar.php";
                    } elseif($a == "hsm"){
                        include "hapus_surat_masuk.php";
                    } elseif($a == "hsk"){
                        include "hapus_surat_keluar.php";
                    } elseif($a == "dis"){
                        include "disposisi.php";
                    } elseif($a == "disp"){
                        include "tampilkan_disposisi.php";
                    } elseif($a == "addisp"){
                        include "tambah_disposisi.php";
                    } elseif($a == "edisp"){
                        include "edit_disposisi.php";
                    } elseif($a == "hdisp"){
                        include "hapus_disposisi.php";
                    } elseif($a == "klf"){
                        include "referensi.php";
                    } elseif($a == "addklas"){
                        include "tambah_klasifikasi.php";
                    } elseif($a == "editklas"){
                        include "edit_klasifikasi.php";
                    } elseif($a == "delklas"){
                        include "hapus_klasifikasi.php";
                    } elseif($a == "usr"){
                        include "user.php";
                    } elseif($a == "addusr"){
                        include "tambah_user.php";
                    } elseif($a == "editusr"){
                        include "edit_tipe_user.php";
                    } elseif($a == "delusr"){
                        include "hapus_user.php";
                    } elseif($a == "ref"){
                        include "referensi.php";
                    } elseif($a == "addref"){
                        include "upload_referensi.php";
                    } elseif($a == "delref"){
                        include "hapus_referensi.php";
                    } elseif($a == "galeri"){
                        include "galeri.php";
                    } elseif($a == "gsk"){
                        include "galeri_sk.php";
                    } elseif($a == "gsm"){
                        include "galeri_sm.php";
                    } elseif($a == "gla"){
                        include "galeri_alumni.php";
                    } elseif($a == "tsn"){
                        include "transaksi_santri.php";
                    } elseif($a == "tal"){
                        include "transaksi_alumni.php";
                    } elseif($a == "tsa"){
                        include "tambah_santri.php";
                    } elseif($a == "tal"){
                        include "tambah_alumni.php";
                    } elseif($a == "pengaturan"){
                        include "pengaturan.php";
                    } else {
                        echo '<div class="row">
                                <div class="col s12">
                                    <div class="card horizontal">
                                        <div class="card-stacked">
                                            <div class="card-content">
                                                <h5 class="center">Halaman tidak ditemukan</h5>
                                            </div>
                                    </div>
                              </div>';
                    }
                }
            ?>

        </div>
        <!-- Main Content END -->

    </body>
    <!-- Body END -->

<?php
    }
?>
