<?php
    if(isset($_REQUEST['submit'])){
        $nama = $_REQUEST['nama'];
        $tahun_lulus = $_REQUEST['tahun_lulus'];
        $no_ijazah = $_REQUEST['no_ijazah'];
        $jurusan = $_REQUEST['jurusan'];
        $keterangan = $_REQUEST['keterangan'];
        $id_user = $_SESSION['id_user'];
        
        $ekstensi = array('jpg','png','jpeg','doc','docx','pdf');
        $file = $_FILES['file']['name'];
        $x = explode('.', $file);
        $eks = strtolower(end($x));
        $ukuran = $_FILES['file']['size'];
        $target_dir = "upload/alumni/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        if($file != ""){
            $rand = rand(1,10000);
            $nfile = $rand."-".$file;
            
            if(in_array($eks, $ekstensi) == true){
                if($ukuran < 2500000){
                    move_uploaded_file($_FILES['file']['tmp_name'], $target_dir.$nfile);
                    $query = mysqli_query($config, "INSERT INTO tbl_arsip_alumni(nama,tahun_lulus,no_ijazah,jurusan,file,keterangan,id_user)
                        VALUES('$nama','$tahun_lulus','$no_ijazah','$jurusan','$nfile','$keterangan','$id_user')");
                }
            }
        } else {
            $query = mysqli_query($config, "INSERT INTO tbl_arsip_alumni(nama,tahun_lulus,no_ijazah,jurusan,file,keterangan,id_user)
                VALUES('$nama','$tahun_lulus','$no_ijazah','$jurusan','','$keterangan','$id_user')");
        }
        
        if($query == true){
            $_SESSION['succAdd'] = 'SUKSES! Data alumni berhasil ditambahkan';
            header("Location: ./admin.php?page=tal");
            die();
        }
    }
?>

<div class="row">
    <div class="col s12">
        <nav class="secondary-nav">
            <div class="nav-wrapper blue-grey darken-1">
                <ul class="left">
                    <li class="waves-effect waves-light"><a href="?page=tal&act=add" class="judul"><i class="material-icons">people</i> Tambah Data Alumni</a></li>
                </ul>
            </div>
        </nav>
    </div>
</div>

<div class="row jarak-form">
    <form class="col s12" method="POST" action="?page=tal&act=add" enctype="multipart/form-data">
        <div class="row">
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">person</i>
                <input id="nama" type="text" name="nama" required>
                <label for="nama">Nama Alumni</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">date_range</i>
                <input id="tahun_lulus" type="number" name="tahun_lulus" min="2000" max="2100" required>
                <label for="tahun_lulus">Tahun Lulus</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">badge</i>
                <input id="no_ijazah" type="text" name="no_ijazah">
                <label for="no_ijazah">Nomor Ijazah</label>
            </div>
            <div class="input-field col s12 m6">
                <i class="material-icons prefix">school</i>
                <input id="jurusan" type="text" name="jurusan">
                <label for="jurusan">Jurusan</label>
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
                        <input class="file-path" type="text" placeholder="Upload file scan ijazah">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col s12 m6">
                <button type="submit" name="submit" class="btn-large blue waves-effect waves-light">SIMPAN <i class="material-icons">done</i></button>
            </div>
            <div class="col s12 m6">
                <a href="?page=tal" class="btn-large deep-orange waves-effect waves-light">BATAL <i class="material-icons">clear</i></a>
            </div>
        </div>
    </form>
</div>

