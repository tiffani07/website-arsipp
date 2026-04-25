
UPDATE tbl_user SET password = MD5('12345') WHERE username = 'admin';

-- Update password Pengasuh (username: pengasuh, password: abcde)
UPDATE tbl_user SET password = MD5('abcde') WHERE username = 'pengasuh';

-- Verifikasi hasil update
SELECT id_user, username, nama, admin, password FROM tbl_user;
