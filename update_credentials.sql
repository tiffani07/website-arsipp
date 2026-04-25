-- Update username and password for admin user
-- Username: smkmasrud
-- Password: 12345 (MD5 hash: 827ccb0eea8a706c4c34a16891f84e7b)

UPDATE tbl_user 
SET username = 'admin', 
    password = '827ccb0eea8a706c4c34a16891f84e7b' 
WHERE id_user = 1;
