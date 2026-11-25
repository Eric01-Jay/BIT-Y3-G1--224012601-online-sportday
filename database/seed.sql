USE sports_day;

INSERT INTO users (username, email, password_hash, role) VALUES
 ('admin',     'admin@sportsday.test',     '$2y$10$kog4igdAVZjKcgM79tQP7u7nwsGrVsy9u.3HgccXLng97CKGEB6Q.', 'admin'),
 ('organizer', 'organizer@sportsday.test', '$2y$10$0x4wLIUfm989MuvyvujUiOgtqzw06tiboRdhux1Wbjnvzv9h.F1rO', 'organizer'),
 ('student',   'student@sportsday.test',   '$2y$10$VkPRpgk6XTn1y8iICbgf8e2EivAg2gZtko6WwgXtEBW8ps8dT0uOu', 'student');

INSERT INTO schools (name, location, contact_email) VALUES
 ('Green Hills Academy',  'Kigali',  'sports@greenhills.test'),
 ('Lycee de Kigali',      'Kigali',  'games@lyceekigali.test'),
 ('Groupe Scolaire Butare','Huye',   'pe@butare.test');

INSERT INTO events (school_id, title, event_date, venue) VALUES
 (1, 'Green Hills Inter-House Sports Day', '2026-12-05', 'Green Hills Main Field'),
 (2, 'Lycee de Kigali Athletics Meet',     '2026-12-12', 'Amahoro Annex Track'),
 (3, 'Butare Annual Sports Gala',          '2027-01-16', 'Huye Stadium Practice Pitch'),
 (1, 'Junior Relay Challenge',             '2026-11-28', 'Green Hills Main Field');

INSERT INTO registrations (event_id, student_name, class_name, race_category, status) VALUES
 (1, 'Uwase Alice',     'S3A', '100m',      'Confirmed'),
 (1, 'Mugisha Bob',     'S2B', '200m',      'Pending'),
 (1, 'Ineza Claire',    'S4C', 'Long Jump', 'Confirmed'),
 (2, 'Habimana David',  'S5A', '400m',      'Pending'),
 (2, 'Uwase Alice',     'S3A', 'Relay',     'Cancelled'),
 (3, 'Keza Diane',      'S1A', '800m',      'Confirmed'),
 (4, 'Nshuti Eric',     'P6B', 'Relay',     'Pending'),
 (4, 'Teta Grace',      'P5A', '100m',      'Confirmed');
