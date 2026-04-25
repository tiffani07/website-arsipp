-- Add jarak column to tbl_disposisi
-- This migration adds jarak (distance) field to the disposisi table

ALTER TABLE tbl_disposisi ADD COLUMN jarak VARCHAR(100) DEFAULT NULL AFTER catatan;

