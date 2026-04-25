-- Tabel Arsip Alumni
CREATE TABLE `tbl_arsip_alumni` (
  `id_alumni` int(10) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `tahun_lulus` year(4) NOT NULL,
  `no_ijazah` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `file` varchar(250) DEFAULT NULL,
  `keterangan` varchar(250) DEFAULT NULL,
  `tgl_input` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_user` tinyint(2) NOT NULL,
  PRIMARY KEY (`id_alumni`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Tabel Arsip Santri Baru
CREATE TABLE `tbl_arsip_santri` (
  `id_santri` int(10) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nama_ortu` varchar(100) DEFAULT NULL,
  `no_hp_ortu` varchar(20) DEFAULT NULL,
  `file` varchar(250) DEFAULT NULL,
  `keterangan` varchar(250) DEFAULT NULL,
  `tgl_input` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_user` tinyint(2) NOT NULL,
  PRIMARY KEY (`id_santri`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

