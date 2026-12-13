-- Best Brains Academy — update Facebook Page URL only.
--
-- Use this file when the database has ALREADY been imported (tables exist
-- and the site is live) and you need to set or fix the Facebook link
-- without re-importing cpanel-import.sql.
--
-- FIX FOR "#1046 - No database selected":
--   Do NOT run this on phpMyAdmin's home "Server" SQL tab (route=/server/sql).
--   1. In phpMyAdmin, click your database name in the LEFT sidebar first
--      (the cPanel-prefixed name, e.g. cpaneluser_bba_school) so the top bar
--      shows "Database: <your_db_name>".
--   2. Then open the "SQL" tab (or "Import"), paste/upload this file, and click Go.
--   (Or uncomment the line below and replace with your exact cPanel DB name:)
--   USE cpaneluser_bba_school;
--
-- Easier alternative with no SQL: Admin -> Site Settings -> Facebook Page URL.

INSERT INTO settings (name, value)
VALUES ('facebook', 'https://www.facebook.com/BestBrainsAcademy')
ON DUPLICATE KEY UPDATE value = VALUES(value);

