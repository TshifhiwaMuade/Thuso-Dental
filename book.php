<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/booking.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));

clear_old_limits();

$today = new DateTimeImmutable('today');
$errors = [];
$problem = '';
// A draft shows the form without mailboxes, so the practice can look it over.
$closed = !practice('draft') && !booking_mailboxes();
$booking = read_booking(['treatment' => $_GET['for'] ?? '', 'time' => 'any', 'visit_for' => 'me', 'contact' => 'call']);

if (!$closed && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking = read_booking($_POST);
    $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';
    $fingerprint = hash_hmac('sha256', serialize($booking), $_SESSION['token']);
    if (!hash_equals($_SESSION['token'], $token)) {
        $problem = 'We couldn’t check this form, so nothing was sent. Please press the button again. If this keeps happening, allow cookies for this site.';
    } elseif (($_POST['website'] ?? '') !== '') {
        // Only a bot fills in the hidden field.
        $problem = 'We couldn’t send your request. Please contact the practice.';
    } elseif (($_SESSION['sent'] ?? '') === $fingerprint) {
        // A double click or going back: this is the request that was last sent.
        $_SESSION['contact'] = $booking['contact'];
        $_SESSION['treatment'] = $booking['treatment'];
        header('Location: book.php?sent=1', true, 303);
        exit;
    } elseif (!($errors = booking_errors($booking, $today))) {
        if (!too_many_requests($_SERVER['REMOTE_ADDR'] ?? '') && send_booking($booking)) {
            $_SESSION['sent'] = $fingerprint;
            $_SESSION['contact'] = $booking['contact'];
            $_SESSION['treatment'] = $booking['treatment'];
            header('Location: book.php?sent=1', true, 303);
            exit;
        }
        $problem = 'We couldn’t send your request, and the practice hasn’t received it. Please contact us directly.';
    }
}

$sent = isset($_GET['sent'], $_SESSION['contact']);

$error = fn (string $key): string => isset($errors[$key])
    ? '<p class="error" id="' . $key . '-error">' . e($errors[$key]) . '</p>' : '';
$invalid = function (string $key, string $help = '') use ($errors): string {
    $ids = trim((isset($errors[$key]) ? "$key-error " : '') . $help);
    return (isset($errors[$key]) ? ' aria-invalid="true"' : '') . ($ids === '' ? '' : " aria-describedby=\"$ids\"");
};
$options = function (string $key, array $choices) use ($booking): string {
    $html = '';
    foreach ($choices as $value => $label) {
        $checked = $booking[$key] === $value ? ' checked' : '';
        $html .= "<label class=\"choice\"><input type=\"radio\" id=\"$key-$value\" name=\"$key\" value=\"$value\"$checked required><span>" . e($label) . '</span></label>';
    }
    return $html;
};

$title = $sent ? 'Request sent: ' . practice('name')
    : ($errors || $problem ? 'Problem: ' : '') . 'Book a visit to ' . practice('name');
$description = 'Request a time for scaling, teeth whitening, dentures, fillings, crowns, bridges or braces.';
require __DIR__ . '/inc/header.php';
?>
<?php if ($sent): ?>
<div class="page-head">
  <div class="wrap">
    <h1>Request sent</h1>
  </div>
</div>
<div class="section">
  <div class="wrap">
    <p>Your request is on its way to us. We’ll reach you by <?= ['call' => 'phone', 'whatsapp' => 'WhatsApp', 'email' => 'email'][$_SESSION['contact']] ?><?= shows(practice('reply_time')) ? ' within ' . field(practice('reply_time')) : '' ?> to agree on a time. Your visit isn’t booked until then.</p>
<?php if (shows(practice('phone'))): ?>
    <p>To change it, or if you haven’t heard from us before the day you asked for, call <?= phone_link() ?>.</p>
<?php endif ?>
<?php $slug = $_SESSION['treatment'] ?? ''; ?>
    <p><a href="treatments.php<?= isset(treatments('booked')[$slug]) ? '#' . e($slug) : '' ?>">How to prepare for your visit</a></p>
  </div>
</div>
<?php else: ?>
<div class="page-head">
  <div class="wrap">
    <h1>Book an appointment</h1>
    <p>For a check-up, toothache or anything else, just walk in.<?= $closed ? '' : ' Book here if you’d like a set time for one of these longer treatments. You can walk in for those too, but you may have to wait.' ?></p>
  </div>
</div>
<div class="section">
  <div class="wrap<?= $closed ? '' : ' booking-layout' ?>">
<?php if ($closed): ?>
    <p>Online booking isn’t available right now. Please call us<?= shows(practice('phone')) ? ' on ' . phone_link() : '' ?> or walk in during opening hours.</p>
<?php else: ?>
    <form class="booking" method="post" action="book.php">
<?php if ($errors || $problem): ?>
      <div class="problem" role="alert" tabindex="-1" autofocus>
        <p><strong><?= e($problem ?: 'Please check the form. Nothing has been sent yet.') ?></strong></p>
<?php if ($errors): ?>
        <ul>
<?php
// Each link goes to the field's first control.
$first = [
    'treatment' => 'treatment-' . array_key_first(treatments('booked')),
    'time'      => 'time-' . array_key_first(TIMES_OF_DAY),
    'visit_for' => 'visit_for-' . array_key_first(VISIT_FOR),
    'contact'   => 'contact-' . array_key_first(CONTACT_BY),
];
foreach ($errors as $key => $message): ?>
          <li><a href="#<?= e($first[$key] ?? $key) ?>"><?= e($message) ?></a></li>
<?php endforeach ?>
        </ul>
<?php endif ?>
<?php if ($problem && shows(practice('phone'))): ?>
        <p>Call <?= phone_link() ?></p>
<?php endif ?>
      </div>
<?php endif ?>
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <div class="trap" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>

      <fieldset class="pick" role="radiogroup" aria-labelledby="treatment-label"<?= $invalid('treatment') ?>>
        <legend id="treatment-label">What do you need?</legend>
        <?= $error('treatment') ?>
<?php foreach (treatments('booked') as $slug => $treatment): ?>
        <label class="option"><input type="radio" id="treatment-<?= e($slug) ?>" name="treatment" value="<?= e($slug) ?>"<?= $booking['treatment'] === $slug ? ' checked' : '' ?> required><strong><?= e($treatment['name']) ?></strong><span><?= e($treatment['line']) ?></span></label>
<?php endforeach ?>
      </fieldset>

      <fieldset>
        <legend>When suits you?</legend>
        <label class="label" for="date">Preferred date</label>
        <?= $error('date') ?>
        <input type="date" id="date" name="date" value="<?= e($booking['date']) ?>" min="<?= $today->modify('+1 day')->format('Y-m-d') ?>" max="<?= $today->modify('+6 months')->format('Y-m-d') ?>" required<?= $invalid('date', 'date-help') ?>>
        <p class="help" id="date-help">For today or tomorrow, it’s quicker to call us or walk in during opening hours.</p>
        <p class="label" id="time-label">Time of day</p>
        <div role="radiogroup" aria-labelledby="time-label" class="choices"<?= $invalid('time') ?>><?= $error('time') . $options('time', TIMES_OF_DAY) ?></div>
      </fieldset>

      <fieldset>
        <legend>Your details</legend>
        <p class="label" id="visit-label">Who is the visit for?</p>
        <div role="radiogroup" aria-labelledby="visit-label" class="choices"<?= $invalid('visit_for') ?>><?= $error('visit_for') . $options('visit_for', VISIT_FOR) ?></div>
        <div class="patient">
          <label class="label" for="patient">Patient’s name, if it isn’t you</label>
          <?= $error('patient') ?>
          <input id="patient" name="patient" autocomplete="off" maxlength="100" value="<?= e($booking['patient']) ?>"<?= $invalid('patient') ?>>
        </div>
        <label class="label" for="name">Your name</label>
        <?= $error('name') ?>
        <input id="name" name="name" autocomplete="name" maxlength="100" value="<?= e($booking['name']) ?>" required<?= $invalid('name') ?>>
        <label class="label" for="phone">Cellphone number</label>
        <?= $error('phone') ?>
        <input type="tel" id="phone" name="phone" autocomplete="tel" maxlength="25" value="<?= e($booking['phone']) ?>" required<?= $invalid('phone') ?>>
        <label class="label" for="email">Email (optional)</label>
        <?= $error('email') ?>
        <input type="email" id="email" name="email" autocomplete="email" maxlength="150" value="<?= e($booking['email']) ?>"<?= $invalid('email') ?>>
        <p class="label" id="contact-label">How should we contact you?</p>
        <div role="radiogroup" aria-labelledby="contact-label" class="choices"<?= $invalid('contact') ?>><?= $error('contact') . $options('contact', CONTACT_BY) ?></div>
        <label class="label" for="note">Anything we should know? (optional)</label>
        <textarea id="note" name="note" rows="3" maxlength="500" aria-describedby="note-help"><?= e($booking['note']) ?></textarea>
        <p class="help" id="note-help">For example, wheelchair access or a time that doesn’t suit you. Please don’t write medical details here. Tell us at your visit, before we start.</p>
      </fieldset>

      <?= $error('consent') ?>
      <label class="consent"><input type="checkbox" id="consent" name="consent" value="yes"<?= $booking['consent'] ? ' checked' : '' ?> required<?= $invalid('consent') ?>><span>I agree that <?= e(practice('name')) ?> may use these details, including the treatment I chose, to arrange this visit. I’m 18 or older. If the visit is for someone else, they asked me to book it, or I’m their parent or guardian. <a href="privacy.php">Privacy notice</a></span></label>
      <button class="button book" type="submit">Send request</button>
    </form>
    <aside class="box booking-aside" aria-labelledby="aside-title">
      <h2 id="aside-title">Rather call or walk in?</h2>
<?php if (shows(practice('phone'))): ?>
      <p>Call <?= phone_link() ?></p>
<?php endif ?>
<?php if (shows(practice('whatsapp'))): ?>
      <p>WhatsApp <?= whatsapp_link() ?></p>
<?php endif ?>
      <?= hours_table() ?>

    </aside>
<?php endif ?>
  </div>
</div>
<?php endif ?>
<?php require __DIR__ . '/inc/footer.php';
