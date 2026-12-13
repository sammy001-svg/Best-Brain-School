-- Best Brains Academy — update contact phone numbers only.
--
-- Use this file when the database has ALREADY been imported (tables exist
-- and the site is live) and you only need to change the two phone numbers.
-- Do NOT import cpanel-import.sql again in that case: its INSERT lines will
-- fail on the existing settings rows and duplicate the admin/news/gallery data.
--
-- HOW TO RUN ON CPANEL:
--   1. Open phpMyAdmin and click your database in the left sidebar
--      (the cPanel-prefixed name, e.g. cpaneluser_bba_school).
--   2. Open the "SQL" tab, paste the two statements below, and press Go.
--
-- The same thing can be done with no SQL at all via Admin -> Site Settings.

UPDATE settings SET value = '0770199708' WHERE name = 'phone1';
UPDATE settings SET value = '0770211673' WHERE name = 'phone2';

-- If either row does not exist yet (older database), add it instead:
-- INSERT INTO settings (name, value) VALUES ('phone1', '0770199708'), ('phone2', '0770211673');
