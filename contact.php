<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Επικοινωνία';
$subject = $_GET['subject'] ?? 'Επικοινωνία από KerakiKi';
$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $error = 'Συμπλήρωσε σωστά όλα τα πεδία.';
    } else {
        $mailSent = false;
        $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
        $to = setting('contact_email', 'info@example.com');
        if (function_exists('mail')) {
            $mailSent = @mail($to, $subject, "Όνομα: {$name}\nEmail: {$email}\n\n{$message}", $headers);
        }
        $stmt = db()->prepare('INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)');
        $stmt->execute(compact('name', 'email', 'message'));
        $success = $mailSent ? 'Το μήνυμά σου στάλθηκε επιτυχώς.' : 'Το μήνυμα καταχωρήθηκε. Θα επικοινωνήσουμε σύντομα.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="section container contact-layout">
    <div>
        <h1>Επικοινωνία</h1>
        <p>Στείλε μας μήνυμα για διαθεσιμότητα ή custom δημιουργία.</p>
        <p><a href="<?= e(setting('instagram_url', '#')) ?>" target="_blank">Instagram</a></p>
        <p><a href="<?= e(setting('whatsapp_url', '#')) ?>" target="_blank">WhatsApp</a></p>
        <p><a href="mailto:<?= e(setting('contact_email', 'info@example.com')) ?>">Email</a></p>
    </div>
    <form method="post" class="contact-form">
        <?php if ($success): ?><p class="success"><?= e($success) ?></p><?php endif; ?>
        <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
        <label>Όνομα<input type="text" name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Μήνυμα<textarea name="message" rows="6" required><?= e($subject) ?></textarea></label>
        <button class="btn" type="submit">Αποστολή</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php';
