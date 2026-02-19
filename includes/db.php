<?php
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Fallback for local/demo environments when MySQL is not configured yet.
            $pdo = new PDO('sqlite::memory:', null, null, $options);
            seed_sqlite_demo($pdo);
        }
    }

    return $pdo;
}

function seed_sqlite_demo(PDO $pdo): void
{
    $pdo->exec('CREATE TABLE settings (id INTEGER PRIMARY KEY, site_title TEXT, site_tagline TEXT, contact_email TEXT, instagram_url TEXT, whatsapp_url TEXT, facebook_url TEXT)');
    $pdo->exec('CREATE TABLE categories (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, slug TEXT, description TEXT, image TEXT, sort_order INTEGER DEFAULT 0, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE candles (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, slug TEXT, description TEXT, short_description TEXT, category_id INTEGER, scent_notes TEXT, materials TEXT, burn_time TEXT, size TEXT, featured INTEGER DEFAULT 0, is_active INTEGER DEFAULT 1, cover_image TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE candle_images (id INTEGER PRIMARY KEY AUTOINCREMENT, candle_id INTEGER, image_path TEXT, sort_order INTEGER DEFAULT 0)');
    $pdo->exec('CREATE TABLE posts (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT, slug TEXT, excerpt TEXT, content TEXT, cover_image TEXT, is_published INTEGER DEFAULT 1, published_at TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT, password_hash TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    $pdo->exec('CREATE TABLE contact_messages (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT, message TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP, is_read INTEGER DEFAULT 0)');

    $pdo->exec("INSERT INTO settings VALUES (1, 'KerakiKi', 'Χειροποίητα κεριά σόγιας με boutique αισθητική', 'hello@kerakiki.gr', 'https://instagram.com/', 'https://wa.me/', 'https://facebook.com/')");
    $pdo->exec("INSERT INTO users (username, password_hash) VALUES ('admin', '" . password_hash('admin123', PASSWORD_DEFAULT) . "')");
    $pdo->exec("INSERT INTO categories (name, slug, description, sort_order) VALUES
      ('Signature Collection','signature-collection','Κομψά αρώματα για καθημερινή πολυτέλεια.',1),
      ('Seasonal Collection','seasonal-collection','Εποχιακή συλλογή.',2),
      ('Botanical Collection','botanical-collection','Φυτικές νότες και ανθικά αρώματα.',3)");
    $pdo->exec("INSERT INTO candles (title, slug, description, short_description, category_id, scent_notes, materials, burn_time, size, featured, is_active, cover_image) VALUES
      ('Amber Velvet','amber-velvet','Πλούσιο άρωμα amber με βανίλια.','Amber και βανίλια για cozy βραδιές.',1,'Amber, Vanilla','Soy wax, cotton wick','40 ώρες','220g',1,1,''),
      ('Linen Breeze','linen-breeze','Καθαρή φρέσκια αίσθηση.','Fresh linen με νότες citrus.',1,'Linen, Citrus','Soy wax, cotton wick','35 ώρες','200g',1,1,''),
      ('Winter Spice','winter-spice','Ζεστή πικάντικη ατμόσφαιρα.','Κανέλα και γαρύφαλλο.',2,'Cinnamon, Clove','Soy wax, wooden wick','45 ώρες','240g',0,1,'')");
    $pdo->exec("INSERT INTO posts (title, slug, excerpt, content, is_published, published_at) VALUES
      ('Πώς να φροντίζεις σωστά το κερί σου','pos-na-frontizeis-to-keri','Συμβουλές για καθαρή καύση.','<p>Κόβε το φιτίλι στα 5mm πριν από κάθε άναμμα.</p>',1,datetime('now')),
      ('Οι νότες που δημιουργούν ατμόσφαιρα','oi-notes-pou-dimiourgoun-atmosfaira','Top, heart και base notes.','<p>Οι base νότες δίνουν διάρκεια και βάθος.</p>',1,datetime('now'))");
}
