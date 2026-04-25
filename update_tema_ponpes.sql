-- Update data sekolah ke Pondok Pesantren Annuqayah Latee II
-- Silakan import file ini ke database PHPMyAdmin

UPDATE tbl_instansi SET 
    institusi = 'Pondok Pesantren Annuqayah',
    nama = 'Pondok Pesantren Annuqayah Latee II',
    status = 'Terakreditasi',
    alamat = 'Guluk-Guluk, Sumenep, Jawa Timur',
    kepsek = 'Ustadz...',
    nip = '-',
    website = 'https://annuqayah.ac.id',
    email = 'info@annuqayah.ac.id',
    logo = 'logo_ponpes.png'
WHERE id_instansi = 1;
