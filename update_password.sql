-- Update password user admin
UPDATE tbl_user SET password = MD5('12345') WHERE username = 'admin';
