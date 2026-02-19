# KerakiKi Deployment (InfinityFree)

1. Δημιούργησε MySQL database από το InfinityFree control panel.
2. Άνοιξε phpMyAdmin και κάνε import το `database/schema.sql`.
3. Αν έχεις ήδη παλιά tables, διέγραψέ τες και κάνε ξανά import ώστε να περάσουν σωστά τα `utf8mb4` collations.
4. Ενημέρωσε το `includes/config.php` με host, db name, username, password.
5. Βεβαιώσου ότι ο φάκελος `uploads/` είναι writable (permissions 755/775 ανάλογα με hosting).
6. Άλλαξε άμεσα το demo admin password (`admin` / `admin123`) μέσω νέου hash στη βάση ή από custom script.
7. Αν θέλεις pretty URLs, κράτησε το root `.htaccess` (Apache rewrite). Σε InfinityFree λειτουργεί με Apache rules.
8. Έλεγξε ότι το `uploads/.htaccess` αποτρέπει εκτέλεση PHP για ασφάλεια.
