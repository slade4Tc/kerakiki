SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL UNIQUE,
  description TEXT,
  image VARCHAR(255),
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE candles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  description TEXT,
  short_description VARCHAR(255),
  category_id INT,
  scent_notes VARCHAR(255),
  materials VARCHAR(255),
  burn_time VARCHAR(100),
  size VARCHAR(100),
  featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  cover_image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_candles_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE candle_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  candle_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  sort_order INT DEFAULT 0,
  CONSTRAINT fk_candle_images_candle FOREIGN KEY (candle_id) REFERENCES candles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  slug VARCHAR(210) NOT NULL UNIQUE,
  excerpt VARCHAR(255),
  content LONGTEXT,
  cover_image VARCHAR(255),
  is_published TINYINT(1) DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
  id INT PRIMARY KEY,
  site_title VARCHAR(150) NOT NULL,
  site_tagline VARCHAR(255),
  contact_email VARCHAR(190),
  instagram_url VARCHAR(255),
  whatsapp_url VARCHAR(255),
  facebook_url VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_read TINYINT(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, password_hash)
VALUES ('admin', '$2y$12$VPTDUmGLka6T2HRiHBvlnucW4G71fRe435RLFnbvSqNA2hsP0wLsq');
-- Demo password for admin user is: admin123 (CHANGE IMMEDIATELY AFTER DEPLOYMENT).

INSERT INTO settings (id, site_title, site_tagline, contact_email, instagram_url, whatsapp_url, facebook_url)
VALUES (1, 'KerakiKi', 'Χειροποίητα κεριά σόγιας με boutique αισθητική', 'hello@kerakiki.gr', 'https://instagram.com/', 'https://wa.me/', 'https://facebook.com/');

INSERT INTO categories (name, slug, description, sort_order) VALUES
('Signature Collection', 'signature-collection', 'Κομψά αρώματα για καθημερινή πολυτέλεια.', 1),
('Seasonal Collection', 'seasonal-collection', 'Εποχιακές νότες με ζεστή ατμόσφαιρα.', 2),
('Botanical Collection', 'botanical-collection', 'Φυτικές και λουλουδάτες συνθέσεις.', 3);

INSERT INTO candles (title, slug, description, short_description, category_id, scent_notes, materials, burn_time, size, featured, is_active)
VALUES
('Amber Velvet', 'amber-velvet', 'Πλούσιο άρωμα amber με απαλές νότες βανίλιας.', 'Amber και βανίλια για cozy βραδιές.', 1, 'Amber, Vanilla, Musk', 'Soy wax, cotton wick, fragrance oils', '40 ώρες', '220g', 1, 1),
('Linen Breeze', 'linen-breeze', 'Καθαρή και φρέσκια αίσθηση λευκών υφασμάτων.', 'Fresh linen με νότες citrus.', 1, 'Linen, Citrus, White Tea', 'Soy wax, cotton wick', '35 ώρες', '200g', 1, 1),
('Winter Spice', 'winter-spice', 'Ζεστές πικάντικες νότες για χειμωνιάτικη θαλπωρή.', 'Κανέλα και γαρύφαλλο.', 2, 'Cinnamon, Clove, Orange zest', 'Soy wax, wooden wick', '45 ώρες', '240g', 0, 1);

INSERT INTO posts (title, slug, excerpt, content, is_published, published_at)
VALUES
('Πώς να φροντίζεις σωστά το κερί σου', 'pos-na-frontizeis-to-keri', 'Μικρές συμβουλές για πιο καθαρή και σταθερή καύση.', '<p>Κόβε το φιτίλι στα 5mm πριν από κάθε άναμμα για καλύτερη απόδοση.</p>', 1, NOW()),
('Οι νότες που δημιουργούν ατμόσφαιρα', 'oi-notes-pou-dimiourgoun-atmosfaira', 'Ανακάλυψε πώς συνδυάζονται top, heart και base notes.', '<p>Οι κορυφαίες νότες είναι η πρώτη εντύπωση, οι μεσαίες δίνουν σώμα και οι base δίνουν διάρκεια.</p>', 1, NOW());
