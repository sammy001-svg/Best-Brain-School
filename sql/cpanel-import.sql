-- Best Brains Academy — cPanel / phpMyAdmin full starter import
--
-- Includes the schema, default admin login, site settings, and starter news
-- articles & gallery photos (use sql/schema.sql if you only want the tables,
-- admin login and settings without starter news/gallery rows).
--
-- STEPS:
--   1. In cPanel, open "MySQL Databases" and create the database and a user,
--      then add that user to the database with ALL PRIVILEGES. cPanel prefixes
--      both names, e.g. cpaneluser_bba_school / cpaneluser_bba.
--   2. Put those values in includes/db-config.php on the server.
--   3. Open phpMyAdmin, click the new database in the left sidebar FIRST, then
--      use the Import tab to load this file into it.
--
-- Already imported once and only need to change the phone numbers?
-- Run sql/update-phones.sql instead -- re-importing this file would duplicate
-- the news and gallery rows.

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  body TEXT NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  published_at DATE NOT NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gallery (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(200) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  parent_name VARCHAR(100) NOT NULL,
  child_name VARCHAR(100) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  grade VARCHAR(60) NOT NULL,
  message TEXT,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
  name VARCHAR(50) PRIMARY KEY,
  value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin login: username "admin", password "bba@2026"
-- CHANGE THIS PASSWORD IMMEDIATELY after your first login (Admin → Change Password).
INSERT IGNORE INTO admins (username, password_hash, full_name) VALUES
('admin', '$2y$10$9p21NiTiWMu33GTt7WYXmOquRu5z4LrbMnn82g.INiRCJzHKrXB8C', 'Site Administrator');

-- Contact details — further changes can be made via Admin → Site Settings.
INSERT IGNORE INTO settings (name, value) VALUES
('phone1',    '0770199708'),
('phone2',    '0770211673'),
('email',     'info@bestbrainsacademy.org'),
('address',   'Monrovia, Republic of Liberia'),
('hours',     'Mon – Fri: 7:30 AM – 3:30 PM'),
('facebook',  'https://www.facebook.com/BestBrainsAcademy'),
('twitter',   '#'),
('instagram', '#'),
('youtube',   '#');

-- Sample news posts and gallery photos so the site isn't empty on first
-- launch. Delete or edit these later from the admin portal.
INSERT INTO news (title, body, image, published_at) VALUES
('BBA Celebrates Its Graduation Ceremony',
'Best Brains Academy proudly honoured its graduating class in a colourful commencement ceremony held on our Monrovia campus. Parents, friends and well-wishers filled the hall to celebrate our seniors as they received their diplomas.\n\nThe ceremony featured stirring performances by the BBA marching band, speeches from student leaders, and the presentation of awards to outstanding graduates who exemplified our ideals of academic excellence, character and servant leadership.\n\nSpeaking at the ceremony, the school leadership charged the graduates to carry the BBA spirit into the world: to think critically, to serve their communities, and to be part of the transformation of Liberia.\n\nWe congratulate every member of the graduating class and their families. Once a Best Brain, always a Best Brain — we cannot wait to see the impact you will make on your world.',
'assets/img/img-11.jpeg', '2026-07-10'),
('Kindergarten Graduates Shine in Purple',
'Our youngest learners crossed their first academic milestone in caps and gowns as families gathered to celebrate the Kindergarten Class graduation ceremony at Best Brains Academy.\n\nDressed proudly in the school''s purple and white, the little graduates recited verses, sang songs and received their certificates to loud cheers from parents and teachers alike.\n\nAt BBA, the journey from Kindergarten to Grade 12 is one continuous story of growth. This ceremony marks the very first chapter — and we are honoured that so many families have trusted us with it.\n\nCongratulations to our KG graduates! We look forward to welcoming you into Grade 1 in the new academic year.',
'assets/img/img-18.jpeg', '2026-07-02'),
('Enrollment Open for the New Academic Year',
'Admissions are now open at Best Brains Academy for the new academic year, from Kindergarten to Senior High School.\n\nBBA offers a Biblical-oriented education in partnership with curriculum of schools in the UK and the United States of America — nurturing students for academic excellence, great character and a passion to serve their country.\n\nPlaces are limited in every grade. Parents are encouraged to visit the administrative office early to obtain an application form, or to begin with an enquiry through our Admissions page.\n\nBring your child''s birth certificate, two passport-size photographs, and their most recent report card (for transfer students). Our admissions team will guide you through the placement assessment and registration.',
'assets/img/img-13.jpeg', '2026-06-20'),
('BBA Marching Band Thrills at School Ceremony',
'The famous BBA marching band delivered another outstanding performance at this term''s school ceremony, showcasing the discipline and musical talent of our students.\n\nFrom the youngest drummers to the senior drum majors, the band displayed the coordination and pride that have made it a highlight of every school event and a favourite at community celebrations across Monrovia.\n\nAuditions for new band members open at the start of every academic year — every student with a heart for music is welcome to try out.',
'assets/img/img-02.jpeg', '2026-06-05'),
('BBA Teams Ready for Inter-School Competitions',
'Our sports teams have been training hard and are ready to represent Best Brains Academy with pride, discipline and team spirit in the upcoming inter-school competitions.\n\nFrom football to kickball and athletics, BBA athletes carry our values onto the field: team work, respect for others and self-confidence.\n\nCome out and cheer for the purple and white! Fixtures will be announced on the notice board and this website.',
'assets/img/img-20.jpeg', '2026-05-22'),
('Reading Culture Grows in the BBA Library',
'Weekly library sessions continue to nurture a love for learning across all grades at Best Brains Academy, supporting our ideal of critical and independent thinking.\n\nFrom picture books for our KG pupils to WASSCE revision texts for our seniors, the BBA library has a shelf for every learner — and our reading competitions and book clubs keep the pages turning.\n\nParents are encouraged to ask their children about the books they are reading each week and to make reading part of life at home too.',
'assets/img/img-03.jpeg', '2026-05-08');

INSERT INTO gallery (image, caption, sort_order) VALUES
('assets/img/img-02.jpeg', 'The BBA Marching Band', 1),
('assets/img/img-03.jpeg', 'Inside Our Library', 2),
('assets/img/img-04.jpeg', 'School Events', 3),
('assets/img/img-05.jpeg', 'Ceremony Address', 4),
('assets/img/img-06.jpeg', 'Graduation Ceremony', 5),
('assets/img/img-07.jpeg', 'Graduation Ceremony', 6),
('assets/img/img-08.jpeg', 'School Gathering', 7),
('assets/img/img-09.jpeg', 'Award Presentation', 8),
('assets/img/img-10.jpeg', 'School Ceremony', 9),
('assets/img/img-11.jpeg', 'Diploma Presentation', 10),
('assets/img/img-12.jpeg', 'Campus Life', 11),
('assets/img/img-13.jpeg', 'Our Students', 12),
('assets/img/img-14.jpeg', 'School Activities', 13),
('assets/img/img-15.jpeg', 'Senior Class — School Spirit', 14),
('assets/img/img-16.jpeg', 'Campus Moments', 15),
('assets/img/img-17.jpeg', 'Campus Moments', 16),
('assets/img/img-18.jpeg', 'Kindergarten Graduation', 17),
('assets/img/img-19.jpeg', 'School Celebration', 18),
('assets/img/img-20.jpeg', 'Sports & Athletics', 19),
('assets/img/img-21.jpeg', 'School Events', 20),
('assets/img/img-22.jpeg', 'Student Leadership', 21),
('assets/img/img-23.jpeg', 'School Gathering', 22),
('assets/img/img-24.jpeg', 'Campus Events', 23),
('assets/img/img-25.jpeg', 'Band Performance', 24);
