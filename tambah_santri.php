<?php
    if(isset($_REQUEST['submit'])){
        $nama = $_REQUEST['nama'];
        $nik = $_REQUEST['nik'];
        $tempat_lahir = $_REQUEST['tempat_lahir'];
        $tgl_lahir = $_REQUEST['tgl_lahir'];
        $alamat = $_REQUEST['alamat'];
        $nama_ortu = $_REQUEST['nama_ortu'];
        $no_hp_ortu = $_REQUEST['no_hp_ortu'];
        $keterangan = $_REQUEST['keterangan'];
        $id_user = $_SESSION['id_user'];
        
        $ekstensi = array('jpg','png','jpeg','doc','docx','pdf');
        $file = $_FILES['file']['name'];
        $x = explode('.', $file);
        $eks = strtolower(end($x));
        $ukuran = $_FILES['file']['size'];
        $target_dir = "upload/santri/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        if($file != ""){
            $rand = rand(1,10000);
            $nfile = $rand."-".$file;
            
            if(in_array($eks, $ekstensi) == true){
                if($ukuran < 2500000){
                    move_uploaded_file($_FILES['file']['tmp_name'], $target_dir.$nfile);
                    $query = mysqli_query($config, "INSERT INTO tbl_arsip_santri(nama,nik,tempat_lahir,tgl_lahir,alamat,nama_ortu,no_hp_ortu,file,keterangan,id_user)
                        VALUES('$nama','$nik','$tempat_lahir','$tgl_lahir','$alamat','$nama_ortu','$no_hp_ortu','$nfile','$keterangan','$id_user')");
                }
            }
        } else {
            $query = mysqli_query($config, "INSERT INTO tbl_arsip_santri(nama,nik,tempat_lahir,tgl_lahir,alamat,nama_ortu,no_hp_ortu,file,keterangan,id_user)
                VALUES('$nama','$nik','$tempat_lahir','$tgl_lahir','$alamat','$nama_ortu','$no_hp_ortu','','$keterangan','$id_user')");
        }
        
        if($query == true){
            $_SESSION['succAdd'] = 'SUKSES! Data santri berhasil ditambahkan';
            header("Location: ./admin.php?page=tsa");
            die();
        }
    }
?>

<div class="row">
    <div class="col s12">
        <nav class="secondary-nav">
            <div class="nav-wrapper blue-grey darken-1">
                <ul class="left">
                    <li class="waves-effect waves-light"><a href="?page=tsa&act=add" class="judul"><i class="material-icons">child_care</i> Tambah Data Santri Baru</a></li>
                </ul>
            </div>
        </nav>
    </div>
</div>

<div class="row jarak-form">
    <form class="col s12" method="POST" action="?page=tsa&act=add" enctype="multipart/form-data">
        <div class="row">
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">person</i>
                <input id="nama" type="text" name="nama" required>
                <label for="nama">Nama Santri</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">badge</i>
                <input id="nik" type="text" name="nik">
                <label for="nik">NIK</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">place</i>
                <input id="tempat_lahir" type="text" name="tempat_lahir">
                <label for="tempat_lahir">Tempat Lahir</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">date_range</i>
                <input id="tgl_lahir" type="text" class="datepicker" name="tgl_lahir">
                <label for="tgl_lahir">Tanggal Lahir</label>
            </div>
            <div class="input-field col s12">
                <i class="material-icons prefix">home</i>
                <textarea id="alamat" class="materialize-textarea" name="alamat"></textarea>
                <label for="alamat">Alamat</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">people</i>
                <input id="nama_ortu" type="text" name="nama_ortu">
                <label for="nama_ortu">Nama Orang Tua</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">phone</i>
                <input id="no_hp_ortu" type="text" name="no_hp_ortu">
                <label for="no_hp_ortu">No. HP Orang Tua</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">note</i>
                <input id="keterangan" type="text" name="keterangan">
                <label for="keterangan">Keterangan</label>
            </div>
            <div class="input-field col s12 m6">
                <div class="file-field input-field">
                    <div class="btn light-green">
                        <span>File Scan</span>
                        <input type="file" name="file">
                    </div>
                    <div class="file-path-wrapper">
                        <input class="file-path" type="text" placeholder="Upload file scan formulir">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col s12 m6">
                <button type="submit" name="submit" class="btn-large blue waves-effect waves-light">SIMPAN <i class="material-icons">done</i></button>
            </div>
            <div class="col s12 m6">
                <a href="?page=tsa" class="btn-large deep-orange waves-effect waves-light">BATAL <i class="material-icons">clear</i></a>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var datepickers = document.querySelectorAll('.datepicker');
    M.Datepicker.init(datepickers, {
        format: 'yyyy-mm-dd',
        i18n: {
            months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
            monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            weekdays: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            weekdaysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']
        }
    });
});
</script>

