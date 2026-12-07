<?php
$pageTitle = 'Contact | Chisomo Reuben Nkhata';
$pageDesc  = 'Contact Chisomo Reuben Nkhata in Lilongwe, Malawi by WhatsApp, email or the message form.';
$current   = 'contact';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/mailer.php';
$topics = ['MC and Events','Journalism and Media','Engineering and Construction','Mongola General Suppliers (quote)','Community and GBV Advocacy','Political engagement','Something else'];
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
$errors = []; $sent = false;
$name = ''; $contact = ''; $topic = $topics[0]; $msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $topic = $_POST['topic'] ?? '';
    $msg   = trim($_POST['msg'] ?? '');
    $contact = trim($_POST['contact'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { $errors[] = 'Your session expired. Please try again.'; }
    if (!empty($_POST['website'])) { $errors[] = 'Spam detected.'; }            // honeypot field
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) { $errors[] = 'Please enter your name (2 to 100 characters).'; }
    if (!in_array($topic, $topics, true)) { $errors[] = 'Please choose a topic from the list.'; }
    if (mb_strlen($msg) < 5 || mb_strlen($msg) > 2000) { $errors[] = 'Please write a message (5 to 2000 characters).'; }

    if (mb_strlen($contact) < 6 || mb_strlen($contact) > 100) { $errors[] = 'Please give a phone number or email so Chisomo can reply.'; }

    if (!$errors) {
        try {
            $st = db()->prepare('INSERT INTO messages (name, topic, contact, message, ip_address) VALUES (?, ?, ?, ?, ?)');
            $st->execute([$name, $topic, $contact, $msg, $_SERVER['REMOTE_ADDR'] ?? null]);
            $sent = true;
            notify_owner($name, $topic, $contact, $msg);   // email; failure does not affect the visitor
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        } catch (Throwable $e) {
            error_log('Contact DB error: ' . $e->getMessage());
            $errors[] = 'Sorry, your message could not be saved. Please use WhatsApp instead.';
        }
    }
}
$waText = 'Hello Chisomo, my name is ' . $name . '. I am writing about: ' . $topic . ".\n\n" . $msg;
require __DIR__ . '/includes/header.php';
?>

<main id="main">

  <section class="page-head">
    <div class="wrap">
      <p class="crumbs"><a href="index.php">Home</a> / Contact</p>
      <h1>Contact</h1>
      <p class="lead">Tell Chisomo about your event, project or enquiry and he will get back to you.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap contact-grid">
      <div>
        <?php if ($sent): ?>
          <div class="panel tint" role="status">
            <h3>Thank you, <?= h($name) ?>.</h3>
            <p>Your message has been received. For a faster reply you can also send it on WhatsApp.</p>
            <p style="margin-top:16px"><a class="btn btn-primary" href="https://wa.me/265881189504?text=<?= rawurlencode($waText) ?>" target="_blank" rel="noopener">Also send on WhatsApp</a></p>
          </div>
        <?php else: ?>
          <?php if ($errors): ?>
            <div class="panel" role="alert" style="border-left:4px solid #b3261e;margin:0 0 24px">
              <ul style="margin:0;padding-left:20px"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>
          <form class="form" id="contact-form" method="post" action="contact.php">
            <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
            <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="field"><label for="name">Your name</label><input id="name" name="name" type="text" autocomplete="name" required maxlength="100" value="<?= h($name) ?>"></div>
            <div class="field"><label for="contact">Phone or email (so Chisomo can reply)</label><input id="contact" name="contact" type="text" required maxlength="100" value="<?= h($contact) ?>"></div>
            <div class="field"><label for="topic">What is this about?</label>
              <select id="topic" name="topic">
                <?php foreach ($topics as $t): ?><option<?= $t === $topic ? ' selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="field"><label for="msg">Message</label><textarea id="msg" name="msg" required maxlength="2000" placeholder="Tell us the date, place and what you need."><?= h($msg) ?></textarea></div>
            <button class="btn btn-primary" type="submit">Send message</button>
            <p class="form-note">Your message is saved and Chisomo will reply. You can also use WhatsApp on the right.</p>
          </form>
        <?php endif; ?>
      </div>
      <div class="details">
        <div class="detail"><strong>WhatsApp</strong><a href="https://wa.me/265881189504">+265 881 189 504</a><br><a href="https://wa.me/265998366470">+265 998 366 470</a></div>
        <div class="detail"><strong>Email</strong><a href="mailto:nkhatachisomo22@gmail.com">nkhatachisomo22@gmail.com</a></div>
        <div class="detail"><strong>Location</strong>Lilongwe, Malawi<br>Available nationwide</div>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
