<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'Privacy at ' . practice('name');
$description = 'What the booking form collects, why, and your rights under POPIA.';
require __DIR__ . '/inc/header.php';
?>
<div class="page-head">
  <div class="wrap">
    <h1>Privacy</h1>
    <p>What happens to the details you send through this website.</p>
  </div>
</div>
<div class="section">
<article class="wrap prose">
<?php if (practice('draft')): ?>
  <p><span class="tbc">The practice should review this notice before the site goes live.</span></p>
<?php endif ?>
  <p><?= e(practice('name')) ?><?= shows(address()) ? ', ' . field(address()) . ',' : '' ?> is responsible for the details you send.</p>
  <h2>What we collect</h2>
  <p>The booking form asks for your name, contact details, the treatment you want, whether the visit is for you or someone else, and when you’d like to come. If you’re booking for someone else, it also asks for the patient’s name. You can add a note. The treatment you choose counts as health information, so we ask for your consent before you send it.</p>
  <p>An adult must send the form, and for a child that adult must be a parent or guardian.</p>
  <h2>Why we collect it</h2>
  <p>Only to arrange your visit. We don’t use it for marketing and we don’t sell it. If you’d rather not send it online, you can contact or visit the practice instead.</p>
  <h2>Where it goes</h2>
  <p>Your request is emailed to the practice. The website itself doesn’t keep a copy of your request. Our hosting and email provider handles the message on our behalf. Our email and WhatsApp providers may store messages on computers outside South Africa. Please leave your medical history out of the form and tell us in person.</p>
<?php if (shows(practice('booking_kept'))): ?>
  <p>How long we keep booking emails: <?= field(practice('booking_kept')) ?>.</p>
<?php endif ?>
  <h2>What the website records</h2>
  <p>To stop spam, the site keeps a coded form of your internet address and the times you sent the form. These are cleared after an hour, the next time anyone opens the booking page. Our hosting provider also keeps standard server logs, which can show the pages you opened, including a treatment you picked to book.</p>
  <h2>Cookies</h2>
  <p>The booking page uses one cookie to protect the form from misuse. It goes when you close your browser. There are no advertising or tracking cookies.</p>
  <h2>Your rights</h2>
  <p>Under the Protection of Personal Information Act you can ask to see, correct or delete what we hold about you, withdraw your consent, or object to how we use it. Some patient records must be kept for a period set by law or professional rules.</p>
<?php
$ways = array_filter([
    shows(practice('phone')) ? 'call ' . phone_link() : '',
    shows(practice('email')) ? 'email ' . email_link() : '',
]);
?>
<?php if ($ways): ?>
  <p>To ask, <?= implode(' or ', $ways) ?>.</p>
<?php endif ?>
<?php if (shows(practice('information_officer'))): ?>
  <p>Our information officer: <?= field(practice('information_officer')) ?>.</p>
<?php endif ?>
  <p>If you’re unhappy with our answer, you can complain to the <a href="https://inforegulator.org.za/">Information Regulator</a>. Call <a href="tel:+27100235200">010 023 5200</a> or email <a href="mailto:enquiries@inforegulator.org.za">enquiries@inforegulator.org.za</a>. POPIA complaints go through its online eServices portal.</p>
</article>
</div>
<?php require __DIR__ . '/inc/footer.php';
